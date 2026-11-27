<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\TicketCategory;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with(['user', 'orderItems.ticketCategory.concert', 'payment'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where('booking_code', 'ILIKE', "%{$search}%")
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'ILIKE', "%{$search}%"));
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status'));
            })
            ->latest('order_date')
            ->paginate(10)
            ->appends($request->query());

        return view('orders.index', compact('orders'));
    }

    public function myOrders(Request $request): View
    {
        $orders = Order::with(['orderItems.ticketCategory.concert', 'payment'])
            ->where('user_id', $request->user()->id)
            ->latest('order_date')
            ->paginate(10)
            ->appends($request->query());

        return view('orders.my-orders', compact('orders'));
    }

    public function report(Request $request): View
    {
        $orders = [];
        $meta = null;
        $apiOffline = false;

        try {
            $response = Http::timeout(3)->get(
                config('services.internal_api.base_url').'/api/orders',
                ['page' => $request->query('page', 1)]
            );

            if ($response->successful()) {
                $payload = $response->json();
                $orders = $payload['data'] ?? [];
                $meta = $payload['meta'] ?? null;
            } else {
                $apiOffline = true;
            }
        } catch (ConnectionException $e) {
            $apiOffline = true;
        }

        return view('orders.report', compact('orders', 'meta', 'apiOffline'));
    }

    public function show(Request $request, Order $order): View
    {
        $user = $request->user();
        if (! in_array($user->role, ['admin', 'petugas'], true) && $order->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke E-Tiket ini.');
        }

        $order->load(['user', 'orderItems.ticketCategory.concert', 'payment']);

        return view('orders.show', compact('order'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $quantities = array_filter($validated['quantities'], fn ($qty) => (int) $qty > 0);

        $order = DB::transaction(function () use ($request, $validated, $quantities) {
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
                'user_id' => $request->user()->id,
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

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran.');
    }

    public function confirmPayment(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        if (! in_array($user->role, ['admin', 'petugas'], true) && $order->user_id !== $user->id) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Hanya pesanan berstatus pending yang dapat dikonfirmasi.');
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'paid']);
            $order->payment()->update([
                'status' => 'verified',
                'paid_at' => now(),
            ]);
        });

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi. E-Tiket Anda sudah aktif!');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $user = $request->user();
        if (! in_array($user->role, ['admin', 'petugas'], true) && $order->user_id !== $user->id) {
            abort(403);
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Hanya pesanan berstatus pending yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            $order->load('orderItems');

            foreach ($order->orderItems as $item) {
                TicketCategory::where('id', $item->ticket_category_id)
                    ->lockForUpdate()
                    ->increment('quota', $item->quantity);
            }

            $order->update(['status' => 'cancelled']);
            $order->payment()->update(['status' => 'failed']);
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan dan kuota tiket telah dikembalikan.');
    }

    public function checkIn(Order $order): RedirectResponse
    {
        if ($order->status !== 'paid') {
            return back()->with('error', 'Check-in hanya dapat dilakukan untuk pesanan berstatus paid.');
        }

        $order->update(['status' => 'checked_in']);

        return back()->with('success', "Check-in berhasil untuk kode booking {$order->booking_code}.");
    }
}
