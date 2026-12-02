<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\SettingsSchema;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /** Mengisi nilai awal pengaturan tanpa menimpa yang sudah diubah admin. */
    public function run(): void
    {
        foreach (SettingsSchema::defaults() as $key => $default) {
            Setting::firstOrCreate(['key' => $key], ['value' => $default ?? '']);
        }
    }
}
