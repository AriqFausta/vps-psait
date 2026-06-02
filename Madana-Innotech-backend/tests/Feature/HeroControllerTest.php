<?php

namespace Tests\Feature;

use App\Models\Hero;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create a hero record for testing
        Hero::create([
            'title' => 'Full Stack Developer',
            'description' => 'Experienced in Laravel and Vue.js',
            'tagline' => 'Building Amazing Web Applications',
            'years_experience' => '5',
            'projects_done' => '25',
            'client_satisfaction' => '98%',
        ]);
    }

    public function test_get_hero_returns_hero_data(): void
    {
        $response = $this->getJson('/api/home');

        $response->assertStatus(200);

        $this->assertCount(1, $response->json());
        $this->assertEquals('Full Stack Developer', $response->json()[0]['title']);
    }

    public function test_get_hero_empty_returns_empty_array(): void
    {
        Hero::truncate();

        $response = $this->getJson('/api/home');

        $response->assertStatus(200);
        $this->assertCount(0, $response->json());
    }

    public function test_update_hero_with_valid_data(): void
    {
        $hero = Hero::first();
        $updateData = [
            'title' => 'Senior Full Stack Developer',
            'description' => 'Expert in Laravel, Vue.js, and React',
            'years_experience' => '8',
        ];

        $response = $this->putJson("/api/home/{$hero->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'Hero updated successfully',
            ])
            ->assertJsonStructure([
                'message',
                'data' => [
                    'id',
                    'title',
                    'description',
                    'tagline',
                    'years_experience',
                    'projects_done',
                    'client_satisfaction',
                ],
            ]);

        $this->assertDatabaseHas('hero', [
            'id' => $hero->id,
            'title' => 'Senior Full Stack Developer',
            'years_experience' => '8',
        ]);
    }

    public function test_update_hero_with_partial_data(): void
    {
        $hero = Hero::first();
        $updateData = [
            'projects_done' => '50',
        ];

        $response = $this->putJson("/api/home/{$hero->id}", $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('hero', [
            'id' => $hero->id,
            'projects_done' => '50',
            'title' => 'Full Stack Developer', // Should remain unchanged
        ]);
    }

    public function test_update_hero_not_found(): void
    {
        $response = $this->putJson('/api/home/99999', [
            'title' => 'New Title',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_hero_with_nullable_fields(): void
    {
        $hero = Hero::first();
        $updateData = [
            'title' => 'Updated Title',
            'description' => 'Updated description',
        ];

        $response = $this->putJson("/api/home/{$hero->id}", $updateData);

        $response->assertStatus(200);
    }
}
