<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutSkillsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('about_skills')->insert([
            ['id' => 1, 'name' => 'Strategy'],
            ['id' => 2, 'name' => 'Design'],
            ['id' => 3, 'name' => 'Development'],
            ['id' => 4, 'name' => 'Marketing'],
            ['id' => 6, 'name' => 'Communication'],
            ['id' => 7, 'name' => 'SEO'],
            ['id' => 8, 'name' => 'Branding'],
        ]);
    }
}
