<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingSeeder::class,
            DemoContentSeeder::class,
        ]);

        // Akun admin awal. Ganti password-nya setelah login pertama (menu "Akun Saya").
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            ['name' => 'Administrator', 'password' => env('ADMIN_PASSWORD', 'password')],
        );
    }
}
