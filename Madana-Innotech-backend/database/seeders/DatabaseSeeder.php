<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
        ]);

        // Create test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Call all seeders
        $this->call([
            HeroSeeder::class,
            AboutSeeder::class,
            AboutSkillsSeeder::class,
            PortofolioSeeder::class,
            ServicesSeeder::class,
            ContactInfoSeeder::class,
            SiteSettingsSeeder::class,
            ContactsSeeder::class,
        ]);
    }
}
