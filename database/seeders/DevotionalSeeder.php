<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Devotional;

class DevotionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Devotional::create([
            'title' => 'The Lord is My Shepherd',
            'scripture' => 'The Lord is my shepherd, I lack nothing. He makes me lie down in green pastures, he leads me beside quiet waters. - Psalm 23:1-2',
            'message' => 'Even when life is uncertain, God\'s guidance remains steady. He provides rest for our souls and leads us to places of peace and restoration.',
            'reflection' => 'Take a moment today to trust in God\'s provision. He knows what you need and will provide in His perfect timing.',
            'author' => 'Pastor John Smith',
            'devotional_date' => now()->toDateString(),
            'is_featured' => true,
        ]);

        Devotional::create([
            'title' => 'A Light in the Darkness',
            'scripture' => 'Your word is a lamp for my feet, a light on my path. - Psalm 119:105',
            'message' => 'In times of confusion and uncertainty, God\'s word provides clarity and direction. It lights our way forward.',
            'reflection' => 'Are you navigating through darkness today? Open God\'s word and let it guide your steps.',
            'author' => 'Pastor Mary Johnson',
            'devotional_date' => now()->addDay()->toDateString(),
            'is_featured' => false,
        ]);
    }
}
