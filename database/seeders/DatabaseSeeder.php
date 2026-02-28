<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Settings
        \App\Models\Setting::insert([
            ['key_name' => 'whatsapp_number', 'value' => '01700000000', 'description' => 'WhatsApp number for contact'],
            ['key_name' => 'site_title', 'value' => 'আঙ্গুর বাগান - প্রিমিয়াম কোয়ালিটি', 'description' => 'Main site title'],
            ['key_name' => 'delivery_charge', 'value' => '0', 'description' => 'Default delivery charge'],
            ['key_name' => 'app_name', 'value' => 'Admin Panel', 'description' => 'Admin panel display name'],
            ['key_name' => 'maintenance_mode', 'value' => 'off', 'description' => 'Enable or disable maintenance mode'],
            ['key_name' => 'allow_admin_registration', 'value' => 'off', 'description' => 'Allow new admins to register'],
        ]);
    }
}
