<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ministry;

class MinistrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Ministry::create([
            'name' => 'Children\'s Ministry',
            'description' => 'Nurturing young hearts through Bible stories, crafts, and age-appropriate activities.',
            'ministry_head' => 'Sister Anna Garcia',
            'schedule' => 'Every Sunday 9:00 AM - 10:30 AM',
            'is_active' => true,
            'order' => 1,
        ]);

        Ministry::create([
            'name' => 'Music Ministry',
            'description' => 'Leading the congregation in worship through music and song.',
            'ministry_head' => 'Brother Michael Torres',
            'schedule' => 'Every Sunday 8:00 AM (Practice), Weekly Thursday 7:00 PM (Rehearsal)',
            'is_active' => true,
            'order' => 2,
        ]);

        Ministry::create([
            'name' => 'Dance Ministry',
            'description' => 'Expressing worship and praise through dance and movement.',
            'ministry_head' => 'Sister Sarah Martinez',
            'schedule' => 'Every Sunday 9:00 AM, Weekly Saturday 2:00 PM (Practice)',
            'is_active' => true,
            'order' => 3,
        ]);

        Ministry::create([
            'name' => 'Sports Ministry',
            'description' => 'Building community through sports and physical activities.',
            'ministry_head' => 'Brother James Wilson',
            'schedule' => 'Every Saturday 3:00 PM (Basketball), Weekly Tuesday 6:00 PM (Volleyball)',
            'is_active' => true,
            'order' => 4,
        ]);
    }
}
