<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'nama_sekolah', 'value' => 'SMK '],
            ['key' => 'alamat_sekolah', 'value' => '-'],
            ['key' => 'website', 'value' => 'http://smk.sch.id'],
            ['key' => 'email', 'value' => ''],
            ['key' => 'logo', 'value' => ''],
            ['key' => 'header', 'value' => ''],
        ];

        foreach ($settings as $setting) {
        \App\Models\Setting::create($setting);
    }
    }
}
