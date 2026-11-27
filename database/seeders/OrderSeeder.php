<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        if (Order::count() >= 12) {
            return;
        }

        $users = User::where('role', 'user')->get();
        if ($users->isEmpty()) {
            return;
        }

        $categories = TicketCategory::all()->groupBy('concert_id');
        if ($categories->isEmpty()) {
            return;
        }

        $statuses = [
            'paid', 'paid', 'paid', 'checked_in', 'checked_in', 'checked_in',
            'pending', 'pending', 'pending', 'cancelled', 'paid', 'pending',
        ];
        $methods = ['qris', 'bank_transfer', 'ewallet'];

        $concertIds = $categories->keys()->values();

        for ($i = 0; $i < 12; $i++) {
            $user = $users[$i % $users->count()];
            $concertId = $concertIds[$i % $concertIds->count()];
            $concertCategories = $categories[$concertId];

            $status = $statuses[$i];
            $method = $methods[$i % count($methods)];
            $orderDate = now()->subDays(12 - $i);

            // Pick 1 or 2 categories, total 1..5 tickets
            $selected = $concertCategories->take(min(2, $concertCategories->count()));
            $totalTickets = 0;
            $totalPrice = 0;
            $itemsData = [];

            foreach ($selected as $idx => $cat) {
                $qty = ($idx === 0) ? (($i % 3) + 1) : 1;
                if ($totalTickets + $qty > 5) {
                    $qty = 5 - $totalTickets;
                }
                if ($qty <= 0 || $cat->quota < $qty) {
                    continue;
                }

                $subtotal = $cat->price * $qty;
                $totalTickets += $qty;
                $totalPrice += $subtotal;

                $itemsData[] = [
                    'category' => $cat,
                    'quantity' => $qty,
                    'unit_price' => $cat->price,
                    'subtotal' => $subtotal,
                ];
            }

            if (empty($itemsData)) {
                continue;
            }

            $bookingCode = 'TIX-'.$orderDate->format('Ymd').strtoupper(Str::random(4));
            while (Order::where('booking_code', $bookingCode)->exists()) {
                $bookingCode = 'TIX-'.$orderDate->format('Ymd').strtoupper(Str::random(4));
            }

            $order = Order::create([
                'booking_code' => $bookingCode,
                'user_id' => $user->id,
                'order_date' => $orderDate,
                'total_tickets' => $totalTickets,
                'total_price' => $totalPrice,
                'status' => $status,
            ]);

            foreach ($itemsData as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_category_id' => $item['category']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                if ($status !== 'cancelled') {
                    $item['category']->decrement('quota', $item['quantity']);
                }
            }

            $paymentStatus = match ($status) {
                'paid', 'checked_in' => 'verified',
                'cancelled' => 'failed',
                default => 'unpaid',
            };

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $method,
                'amount' => $totalPrice,
                'status' => $paymentStatus,
                'paid_at' => in_array($status, ['paid', 'checked_in']) ? $orderDate->copy()->addMinutes(15) : null,
            ]);
        }
    }
}
