<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('about')->insert([
            [
                'id' => 1,
                'title' => 'Driven by Craft, Defined by Results.',
                'description1' => 'We are a full-service digital agency founded on a simple belief: that great work comes from the intersection of strategy, design, and technology.',
                'description2' => 'Our multidisciplinary team partners with ambitious brands to create digital products that don\'t just look good — they perform, convert, and endure.',
                'years_excellence' => '10+',
                'image' => null,
            ]
        ]);
    }
}
