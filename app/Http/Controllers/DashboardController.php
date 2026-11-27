<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_concerts' => 0,
            'total_tickets_sold' => 0,
            'total_revenue' => 0,
            'pending_orders' => 0,
        ];
        $apiOffline = false;

        try {
            $response = Http::timeout(3)->get(config('services.internal_api.base_url').'/api/stats');
            if ($response->successful()) {
                $stats = array_merge($stats, $response->json());
            } else {
                $apiOffline = true;
            }
        } catch (ConnectionException $e) {
            $apiOffline = true;
        }

        $upcomingConcerts = Concert::with('ticketCategories')
            ->where('status', 'upcoming')
            ->orderBy('event_date')
            ->take(3)
            ->get();

        return view('dashboard', compact('stats', 'apiOffline', 'upcomingConcerts'));
    }
}
