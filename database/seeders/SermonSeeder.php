<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Sermon;

class SermonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Sermon::create([
            'title' => 'The Power of Faith',
            'preacher' => 'Pastor John Smith',
            'sermon_date' => now()->subDays(7),
            'description' => 'A powerful message about trusting in God\'s plan and having faith in difficult times.',
            'video_link' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'category' => 'Sunday Service',
            'is_featured' => true,
        ]);

        Sermon::create([
            'title' => 'Walking in Love',
            'preacher' => 'Pastor Mary Johnson',
            'sermon_date' => now()->subDays(14),
            'description' => 'Learning to love one another as Christ loved us.',
            'video_link' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'category' => 'Sunday Service',
            'is_featured' => false,
        ]);

        Sermon::create([
            'title' => 'Spiritual Growth',
            'preacher' => 'Pastor David Lee',
            'sermon_date' => now()->subDays(21),
            'description' => 'Growing in wisdom and understanding through God\'s word.',
            'video_link' => 'https://www.youtube.com/embed/dQw4w9WgXcQ',
            'category' => 'Wednesday Prayer',
            'is_featured' => false,
        ]);
    }
}
