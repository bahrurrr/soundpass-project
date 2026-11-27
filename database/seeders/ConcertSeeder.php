<?php

namespace Database\Seeders;

use App\Models\Concert;
use Illuminate\Database\Seeder;

class ConcertSeeder extends Seeder
{
    public function run(): void
    {
        $concerts = [
            [
                'title' => 'Senja di Selatan',
                'artist_lineup' => 'Hindia · Nadin Amizah · Kunto Aji',
                'venue' => 'Beach City International Stadium, Jakarta Utara',
                'event_date' => '2026-12-14 16:00:00',
                'description' => 'Satu sore, satu panggung, dan lagu-lagu yang terasa seperti pulang. Rayakan musik Indonesia di tepi laut bersama ribuan suara lainnya.',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Afterglow Festival',
                'artist_lineup' => 'Reality Club · Maliq & D’Essentials · The Adams',
                'venue' => 'JIExpo Kemayoran, Jakarta Pusat',
                'event_date' => '2026-12-21 15:30:00',
                'description' => 'Saat matahari tenggelam, musik mengambil alih. Dua panggung, lineup pilihan, dan malam yang tak ingin cepat selesai.',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Rasi Bintang Tour',
                'artist_lineup' => 'Tulus · Sal Priadi · Feby Putri',
                'venue' => 'The Kasablanka Hall, Jakarta Selatan',
                'event_date' => '2027-01-10 19:00:00',
                'description' => 'Perjalanan musik yang hangat dan intim. Temukan cerita baru dalam setiap nada dari tiga musisi favorit Indonesia.',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Neon Sound Festival 2026',
                'artist_lineup' => 'Hindia, .Feast, Reality Club, Nadin Amizah',
                'venue' => 'Jatim Expo Surabaya',
                'event_date' => now()->addDays(20)->setTime(18, 0),
                'description' => 'Festival musik indie & alternatif terbesar di Jawa Timur dengan tata panggung neon spektakuler.',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Symphony of Nusantara Tour',
                'artist_lineup' => 'Tulus, Raisa, Yura Yunita',
                'venue' => 'Indonesia Arena Jakarta',
                'event_date' => now()->addDays(35)->setTime(19, 30),
                'description' => 'Konser orkestra pop megah yang memadukan aransemen simfoni modern dan nuansa Nusantara.',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Midnight Rock Arena',
                'artist_lineup' => 'Dewa 19 feat. Virzha, Sheila On 7',
                'venue' => 'Stadion Gelora Bung Tomo Surabaya',
                'event_date' => now()->addDays(48)->setTime(19, 0),
                'description' => 'Malam reuni rock legendaris Indonesia di stadion megah dengan produksi audio kelas dunia.',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Indie Sunset Sessions',
                'artist_lineup' => 'Fourtwnty, Pamungkas, Sal Priadi, Dere',
                'venue' => 'GWK Cultural Park Bali',
                'event_date' => now()->addDays(60)->setTime(16, 30),
                'description' => 'Nikmati senja Bali bersama alunan musik folk dan indie pop di amfiteater terbuka GWK.',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Electric Wave Electronic Night',
                'artist_lineup' => 'Weird Genius, Dipha Barus, Whisnu Santika',
                'venue' => 'ICE BSD Hall 5 Tangerang',
                'event_date' => now()->addDays(75)->setTime(20, 0),
                'description' => 'Pesta musik elektronik dengan laser show imersif dan deretan DJ papan atas tanah air.',
                'status' => 'upcoming',
            ],
            [
                'title' => 'Intimate Acoustic Night',
                'artist_lineup' => 'Fiersa Besari, Juicy Luicy, Mahalini',
                'venue' => 'Graha Cakrawala Malang',
                'event_date' => now()->addDays(90)->setTime(19, 0),
                'description' => 'Pertunjukan akustik hangat dan intim bersama musisi penulis lagu favorit generasi muda.',
                'status' => 'upcoming',
            ],
        ];

        foreach ($concerts as $concert) {
            Concert::updateOrCreate(
                ['title' => $concert['title']],
                $concert
            );
        }
    }
}
