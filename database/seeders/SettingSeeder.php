<?php

namespace Database\Seeders;

use App\Laravel\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        if (! Setting::query()->where('key', 'site')->exists()) {
            Setting::set('site', Setting::site_defaults());
        }
    }
}
