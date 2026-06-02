<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contacts')->insert([
            [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'deniseaditya@mail.ugm.ac.id',
                'message' => 'Website nya keren !',
                'created_at' => '2026-03-08 22:58:27',
            ],
            [
                'id' => 2,
                'name' => 'DENISE ADITYA',
                'email' => 'deniseaditya@mail.ugm.ac.id',
                'message' => '43tgd',
                'created_at' => '2026-03-10 13:21:17',
            ],
        ]);
    }
}
