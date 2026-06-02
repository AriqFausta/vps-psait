<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactInfoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contact_info')->insert([
            [
                'id' => 1,
                'address' => 'Jl. Palagan No 328',
                'email' => 'relasicaffe@mycompany.id',
                'phone' => '+0821 8902 2202',
            ]
        ]);
    }
}
