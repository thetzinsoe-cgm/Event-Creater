<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            [
                'title' => 'Launch Party',
                'start_date' => '2026-01-20 18:00:00',
                'description' => 'Celebrate the launch of our new product.',
            ],
            [
                'title' => 'Team Offsite',
                'start_date' => '2026-02-05 09:00:00',
                'description' => 'Team building and planning sessions.',
            ],
            [
                'title' => 'Webinar: Product Roadmap',
                'start_date' => '2026-03-10 15:00:00',
                'description' => 'Public webinar about our roadmap.',
            ],
        ];

        foreach ($events as $e) {
            Event::updateOrCreate([
                'title' => $e['title'],
                'start_date' => $e['start_date'],
            ], $e);
        }
    }
}
