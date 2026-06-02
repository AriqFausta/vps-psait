<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicesSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('services')->insert([
            [
                'id' => 1,
                'name' => 'UI/UX Design',
                'description' => 'Intuitive and beautiful interfaces crafted with user-first thinking.',
            ],
            [
                'id' => 2,
                'name' => 'Web Development',
                'description' => 'Fast and scalable web applications.',
            ],
            [
                'id' => 3,
                'name' => 'Digital Strategy',
                'description' => 'Data-driven strategies for business growth.',
            ],
            [
                'id' => 4,
                'name' => 'Brand Identity',
                'description' => 'Visual identities that represent your brand.',
            ],
            [
                'id' => 5,
                'name' => 'Mobile Apps',
                'description' => 'Native and cross-platform mobile applications.',
            ],
            [
                'id' => 6,
                'name' => 'SEO & Analytics',
                'description' => 'Optimization to grow your digital presence.',
            ],
            [
                'id' => 7,
                'name' => 'Quality Assurance',
                'description' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
            ],
            [
                'id' => 8,
                'name' => 'Product Owner',
                'description' => 'Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock',
            ],
        ]);
    }
}
