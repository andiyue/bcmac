<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'title' => 'Christmas Celebration',
            'description' => 'Join us for a special Christmas service with carols, fellowship, and celebration of the birth of Christ.',
            'event_date' => now()->addDays(60),
            'location' => 'Main Sanctuary',
            'is_upcoming' => true,
            'is_featured' => true,
        ]);

        Event::create([
            'title' => 'Youth Conference',
            'description' => 'A dynamic youth conference with worship, teaching, and opportunities to connect with other young believers.',
            'event_date' => now()->addDays(30),
            'location' => 'Youth Center',
            'is_upcoming' => true,
            'is_featured' => false,
        ]);

        Event::create([
            'title' => 'Prayer and Fasting',
            'description' => 'A time of prayer and fasting for the community and church.',
            'event_date' => now()->addDays(7),
            'location' => 'Prayer Room',
            'is_upcoming' => true,
            'is_featured' => false,
        ]);
    }
}
