<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Seed event dummy.
     */
    public function run(): void
    {
        Event::create([
            'name' => 'Music Festival 2026',
            'description' => 'Festival musik tahunan dengan beberapa stage dan artis internasional.',
            'location' => 'Jakarta Convention Center',
            'event_date' => '2026-12-10',
            'price' => 250000,
            'quota' => 500,
        ]);

        Event::create([
            'name' => 'Tech Conference 2026',
            'description' => 'Konferensi teknologi tentang AI, cloud, dan pengembangan perangkat lunak.',
            'location' => 'Surabaya Expo',
            'event_date' => '2026-11-20',
            'price' => 450000,
            'quota' => 200,
        ]);

        Event::create([
            'name' => 'Night Run 10K',
            'description' => 'Ajakan berlari malam untuk hiburan dan kebugaran.',
            'location' => 'Taman Literasi, Bandung',
            'event_date' => '2026-10-25',
            'price' => 150000,
            'quota' => 1000,
        ]);

        Event::create([
            'name' => 'Stand-Up Comedy Night',
            'description' => 'Pertunjukan komedi malam dengan beberapa komika papan atas.',
            'location' => 'Studio Laugh, Yogyakarta',
            'event_date' => '2026-11-05',
            'price' => 180000,
            'quota' => 150,
        ]);

        Event::create([
            'name' => 'Food Festival',
            'description' => 'Festival kuliner dengan vendor dari berbagai kota.',
            'location' => 'Alun-Alun Kota, Semarang',
            'event_date' => '2026-12-01',
            'price' => 100000,
            'quota' => 1000,
        ]);
    }
}
