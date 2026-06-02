<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSettingsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('site_settings')->insert([
            [
                'id' => 1,
                'site_name' => 'MyCompany',
                'site_title' => 'MyCompany → Excellence in Every Detail',
                'logo_text' => 'MyCo.',
                'footer_text' => '© 2026 MyCompany. All rights reserved.',
            ]
        ]);
    }
}
