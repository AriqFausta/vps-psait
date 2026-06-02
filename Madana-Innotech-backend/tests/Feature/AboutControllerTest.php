<?php

namespace Tests\Feature;

use App\Models\About;
use App\Models\AboutSkill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create an about record for testing
        About::create([
            'title' => 'About Me',
            'description1' => 'First description',
            'description2' => 'Second description',
            'years_excellence' => '5+',
            'badge_label' => 'Expert Developer',
        ]);
    }

    public function test_get_about(): void
    {
        $response = $this->getJson('/api/about');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonStructure([
                '*' => ['id', 'title', 'description1', 'description2', 'years_excellence', 'badge_label'],
            ]);

        $this->assertEquals('About Me', $response->json()[0]['title']);
    }

    public function test_get_about_empty(): void
    {
        About::truncate();

        $response = $this->getJson('/api/about');

        $response->assertStatus(200);
        $this->assertCount(0, $response->json());
    }

    public function test_update_about_with_valid_data(): void
    {
        $about = About::first();
        $updateData = [
            'title' => 'Updated About',
            'description1' => 'Updated first description',
            'years_excellence' => '8+',
        ];

        $response = $this->putJson("/api/about/{$about->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'About updated successfully']);

        $this->assertDatabaseHas('about', [
            'id' => $about->id,
            'title' => 'Updated About',
            'years_excellence' => '8+',
        ]);
    }

    public function test_update_about_with_partial_data(): void
    {
        $about = About::first();
        $updateData = [
            'badge_label' => 'Senior Expert',
        ];

        $response = $this->putJson("/api/about/{$about->id}", $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('about', [
            'id' => $about->id,
            'badge_label' => 'Senior Expert',
            'title' => 'About Me', // Should remain unchanged
        ]);
    }

    public function test_update_about_not_found(): void
    {
        $response = $this->putJson('/api/about/99999', [
            'title' => 'New Title',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_get_skills_empty(): void
    {
        $response = $this->getJson('/api/about/skills');

        $response->assertStatus(200);
        $this->assertCount(0, $response->json());
    }

    public function test_get_skills(): void
    {
        AboutSkill::create(['name' => 'Laravel']);
        AboutSkill::create(['name' => 'Vue.js']);
        AboutSkill::create(['name' => 'JavaScript']);

        $response = $this->getJson('/api/about/skills');

        $response->assertStatus(200)
            ->assertJsonCount(3)
            ->assertJsonStructure([
                '*' => ['id', 'name'],
            ]);
    }

    public function test_add_skill_with_valid_data(): void
    {
        $skillData = [
            'skill_name' => 'React',
        ];

        $response = $this->postJson('/api/about/skills', $skillData);

        $response->assertStatus(200)
            ->assertJsonStructure(['id', 'name', 'message'])
            ->assertJson(['message' => 'Skill added']);

        $this->assertDatabaseHas('about_skills', [
            'name' => 'React',
        ]);
    }

    public function test_add_skill_missing_required_field(): void
    {
        $response = $this->postJson('/api/about/skills', []);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_add_skill_with_empty_string(): void
    {
        $response = $this->postJson('/api/about/skills', [
            'skill_name' => '',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_add_multiple_skills(): void
    {
        $skills = ['Laravel', 'Vue.js', 'PHP', 'JavaScript', 'MySQL'];

        foreach ($skills as $skill) {
            $response = $this->postJson('/api/about/skills', [
                'skill_name' => $skill,
            ]);
            $response->assertStatus(200);
        }

        $response = $this->getJson('/api/about/skills');
        $response->assertJsonCount(5);
    }

    public function test_update_skill_with_valid_data(): void
    {
        $skill = AboutSkill::create(['name' => 'Old Skill']);

        $response = $this->putJson("/api/about/skills/{$skill->id}", [
            'skill_name' => 'New Skill',
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Skill updated successfully']);

        $this->assertDatabaseHas('about_skills', [
            'id' => $skill->id,
            'name' => 'New Skill',
        ]);
    }

    public function test_update_skill_not_found(): void
    {
        $response = $this->putJson('/api/about/skills/99999', [
            'skill_name' => 'Updated Skill',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_skill_missing_required_field(): void
    {
        $skill = AboutSkill::create(['name' => 'Skill']);

        $response = $this->putJson("/api/about/skills/{$skill->id}", []);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_delete_skill(): void
    {
        $skill = AboutSkill::create(['name' => 'Skill to Delete']);

        $response = $this->deleteJson("/api/about/skills/{$skill->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Skill deleted']);

        $this->assertDatabaseMissing('about_skills', [
            'id' => $skill->id,
        ]);
    }

    public function test_delete_skill_not_found(): void
    {
        $response = $this->deleteJson('/api/about/skills/99999');

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_skills_crud_workflow(): void
    {
        // Create
        $createResponse = $this->postJson('/api/about/skills', [
            'skill_name' => 'Test Skill',
        ]);
        $createResponse->assertStatus(200)
            ->assertJsonStructure(['id', 'name']);

        $skillId = $createResponse->json()['id'];

        // Read all
        $getAllResponse = $this->getJson('/api/about/skills');
        $getAllResponse->assertStatus(200)
            ->assertJsonCount(1);

        // Update
        $updateResponse = $this->putJson("/api/about/skills/{$skillId}", [
            'skill_name' => 'Updated Skill',
        ]);
        $updateResponse->assertStatus(200);

        // Verify update
        $this->assertDatabaseHas('about_skills', [
            'id' => $skillId,
            'name' => 'Updated Skill',
        ]);

        // Delete
        $deleteResponse = $this->deleteJson("/api/about/skills/{$skillId}");
        $deleteResponse->assertStatus(200);

        // Verify deletion
        $this->assertDatabaseMissing('about_skills', [
            'id' => $skillId,
        ]);
    }

    public function test_about_information_complete_workflow(): void
    {
        // Update about info
        $about = About::first();
        $updateResponse = $this->putJson("/api/about/{$about->id}", [
            'title' => 'Full Stack Developer',
            'description1' => 'I build robust web applications',
            'description2' => 'Specializing in Laravel and Vue.js',
            'years_excellence' => '6+',
            'badge_label' => 'Expert Developer',
        ]);
        $updateResponse->assertStatus(200);

        // Add skills
        for ($i = 1; $i <= 3; $i++) {
            $this->postJson('/api/about/skills', [
                'skill_name' => "Skill $i",
            ]);
        }

        // Get all data
        $aboutResponse = $this->getJson('/api/about');
        $skillsResponse = $this->getJson('/api/about/skills');

        $aboutResponse->assertStatus(200);
        $skillsResponse->assertJsonCount(3);

        // Verify about data was updated
        $this->assertEquals('Full Stack Developer', $aboutResponse->json()[0]['title']);
    }
}
