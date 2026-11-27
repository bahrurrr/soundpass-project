<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Concert;
use App\Models\Order;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'total_concerts' => Concert::count(),
            'total_tickets_sold' => (int) Order::whereIn('status', ['paid', 'checked_in'])->sum('total_tickets'),
            'total_revenue' => (int) Order::whereIn('status', ['paid', 'checked_in'])->sum('total_price'),
            'pending_orders' => Order::where('status', 'pending')->count(),
        ]);
    }
}
