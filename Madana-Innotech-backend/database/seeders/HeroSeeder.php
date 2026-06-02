<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HeroSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('hero')->insert([
            [
                'id' => 1,
                'tagline' => 'Est. 2015 . JAKARTA, INDONESIA',
                'title' => 'Madana Innotech',
                'description' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500.',
                'years_experience' => '10+',
                'projects_done' => '500+',
                'client_satisfaction' => '100%',
            ]
        ]);
    }
}
