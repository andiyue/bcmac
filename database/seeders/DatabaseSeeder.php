<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@bcmac.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create sample data
        $this->call([
            SermonSeeder::class,
            EventSeeder::class,
            MinistrySeeder::class,
            DevotionalSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
