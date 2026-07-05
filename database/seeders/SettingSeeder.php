<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'key' => 'church_name',
            'value' => 'BCMAC Church',
            'type' => 'text',
        ]);

        Setting::create([
            'key' => 'church_mission',
            'value' => 'To spread the Gospel and make disciples of all nations, starting in our community.',
            'type' => 'textarea',
        ]);

        Setting::create([
            'key' => 'church_vision',
            'value' => 'A church where lives are transformed through faith, love, and service to others.',
            'type' => 'textarea',
        ]);

        Setting::create([
            'key' => 'church_history',
            'value' => 'BCMAC Church was founded with a vision to serve our community and share God\'s love. Through years of faithful service, we have grown into a vibrant family of believers dedicated to making a difference.',
            'type' => 'textarea',
        ]);

        Setting::create([
            'key' => 'verse_of_week',
            'value' => '"For I know the plans I have for you," declares the LORD, "plans to prosper you and not to harm you, plans to give you hope and a future." - Jeremiah 29:11',
            'type' => 'textarea',
        ]);

        Setting::create([
            'key' => 'phone',
            'value' => '+63 912 345 6789',
            'type' => 'text',
        ]);

        Setting::create([
            'key' => 'email',
            'value' => 'info@bcmac.com',
            'type' => 'email',
        ]);

        Setting::create([
            'key' => 'address',
            'value' => '123 Main Street, City, Philippines',
            'type' => 'text',
        ]);
    }
}
