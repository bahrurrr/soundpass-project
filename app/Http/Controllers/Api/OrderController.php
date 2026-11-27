<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $orders = Order::with(['user', 'orderItems.ticketCategory.concert', 'payment'])
            ->latest('order_date')
            ->paginate(10);

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $quantities = array_filter($validated['quantities'], fn ($qty) => (int) $qty > 0);

        $userId = $request->user()?->id
            ?? $request->input('user_id')
            ?? User::where('role', 'user')->value('id');

        if (! $userId) {
            throw ValidationException::withMessages([
                'user_id' => 'User pembeli tidak ditemukan.',
            ]);
        }

        $order = DB::transaction(function () use ($validated, $quantities, $userId) {
            $totalTickets = 0;
            $totalPrice = 0;
            $itemsToInsert = [];

            foreach ($quantities as $categoryId => $qty) {
                $qty = (int) $qty;
                $category = TicketCategory::where('id', $categoryId)
                    ->where('concert_id', $validated['concert_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $category) {
                    throw ValidationException::withMessages([
                        'quantities' => 'Kategori tiket tidak valid untuk konser ini.',
                    ]);
                }

                if ($category->quota < $qty) {
                    throw ValidationException::withMessages([
                        'quantities' => "Kuota tiket {$category->name} tidak mencukupi (tersisa {$category->quota}).",
                    ]);
                }

                $subtotal = $category->price * $qty;
                $totalTickets += $qty;
                $totalPrice += $subtotal;

                $itemsToInsert[] = [
                    'category' => $category,
                    'quantity' => $qty,
                    'unit_price' => $category->price,
                    'subtotal' => $subtotal,
                ];
            }

            $bookingCode = 'TIX-'.now()->format('Ymd').strtoupper(Str::random(4));
            while (Order::where('booking_code', $bookingCode)->exists()) {
                $bookingCode = 'TIX-'.now()->format('Ymd').strtoupper(Str::random(4));
            }

            $order = Order::create([
                'booking_code' => $bookingCode,
                'user_id' => $userId,
                'order_date' => now(),
                'total_tickets' => $totalTickets,
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            foreach ($itemsToInsert as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_category_id' => $item['category']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['category']->decrement('quota', $item['quantity']);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $validated['payment_method'],
                'amount' => $totalPrice,
                'status' => 'unpaid',
            ]);

            return $order;
        });

        $order->refresh()->load(['user', 'orderItems.ticketCategory.concert', 'payment']);

        return (new OrderResource($order))
            ->response()
            ->setStatusCode(201);
    }

    public function verify(int $id): OrderResource|JsonResponse
    {
        $order = Order::with(['user', 'orderItems.ticketCategory.concert', 'payment'])->findOrFail($id);

        if ($order->status !== 'pending') {
            return response()->json([
                'message' => 'Hanya pesanan berstatus pending yang dapat diverifikasi.',
            ], 422);
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'paid']);
            $order->payment()->update([
                'status' => 'verified',
                'paid_at' => now(),
            ]);
        });

        $order->refresh()->load(['user', 'orderItems.ticketCategory.concert', 'payment']);

        return new OrderResource($order);
    }
}
