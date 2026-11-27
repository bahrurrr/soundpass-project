<?php

namespace Database\Seeders;

use App\Models\Concert;
use App\Models\TicketCategory;
use Illuminate\Database\Seeder;

class TicketCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categoriesByConcert = [
            'Senja di Selatan' => [
                ['name' => 'Regular', 'type' => 'standing', 'price' => 250000, 'quota' => 120],
                ['name' => 'VIP', 'type' => 'seating', 'price' => 600000, 'quota' => 35],
                ['name' => 'Platinum', 'type' => 'seating', 'price' => 1000000, 'quota' => 10],
            ],
            'Afterglow Festival' => [
                ['name' => 'Regular', 'type' => 'standing', 'price' => 325000, 'quota' => 150],
                ['name' => 'VIP', 'type' => 'seating', 'price' => 650000, 'quota' => 45],
                ['name' => 'Platinum', 'type' => 'seating', 'price' => 1050000, 'quota' => 15],
            ],
            'Rasi Bintang Tour' => [
                ['name' => 'Regular', 'type' => 'seating', 'price' => 275000, 'quota' => 110],
                ['name' => 'VIP', 'type' => 'seating', 'price' => 600000, 'quota' => 40],
                ['name' => 'Platinum', 'type' => 'seating', 'price' => 1000000, 'quota' => 12],
            ],
            'Neon Sound Festival 2026' => [
                ['name' => 'Festival Standing', 'type' => 'standing', 'price' => 250000, 'quota' => 150],
                ['name' => 'VIP Standing', 'type' => 'standing', 'price' => 450000, 'quota' => 60],
            ],
            'Symphony of Nusantara Tour' => [
                ['name' => 'Tribune CAT 2 Seating', 'type' => 'seating', 'price' => 350000, 'quota' => 100],
                ['name' => 'VIP Seating', 'type' => 'seating', 'price' => 750000, 'quota' => 50],
                ['name' => 'Platinum Front Row Seating', 'type' => 'seating', 'price' => 1250000, 'quota' => 20],
            ],
            'Midnight Rock Arena' => [
                ['name' => 'Festival A Standing', 'type' => 'standing', 'price' => 300000, 'quota' => 200],
                ['name' => 'VIP Barat Seating', 'type' => 'seating', 'price' => 650000, 'quota' => 80],
                ['name' => 'VVIP Royal Box Seating', 'type' => 'seating', 'price' => 1100000, 'quota' => 25],
            ],
            'Indie Sunset Sessions' => [
                ['name' => 'General Admission Standing', 'type' => 'standing', 'price' => 200000, 'quota' => 180],
                ['name' => 'Sunset Deck VIP Seating', 'type' => 'seating', 'price' => 500000, 'quota' => 40],
            ],
            'Electric Wave Electronic Night' => [
                ['name' => 'Dance Floor Standing', 'type' => 'standing', 'price' => 275000, 'quota' => 150],
                ['name' => 'Sofa VIP Seating', 'type' => 'seating', 'price' => 850000, 'quota' => 30],
            ],
            'Intimate Acoustic Night' => [
                ['name' => 'Regular Balcony Seating', 'type' => 'seating', 'price' => 175000, 'quota' => 120],
                ['name' => 'Gold Center Seating', 'type' => 'seating', 'price' => 375000, 'quota' => 50],
            ],
        ];

        foreach ($categoriesByConcert as $concertTitle => $categories) {
            $concert = Concert::where('title', $concertTitle)->first();
            if (! $concert) {
                continue;
            }

            foreach ($categories as $category) {
                TicketCategory::updateOrCreate(
                    [
                        'concert_id' => $concert->id,
                        'name' => $category['name'],
                    ],
                    [
                        'type' => $category['type'],
                        'price' => $category['price'],
                        'quota' => $category['quota'],
                    ]
                );
            }
        }
    }
}
