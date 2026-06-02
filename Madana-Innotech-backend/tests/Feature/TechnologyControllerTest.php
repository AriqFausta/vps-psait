<?php

namespace Tests\Feature;

use App\Models\Technology;
use App\Models\TechnologyCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TechnologyControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create test categories
        TechnologyCategory::create([
            'name' => 'Backend',
            'description' => 'Backend technologies',
            'order' => 1,
        ]);
        TechnologyCategory::create([
            'name' => 'Frontend',
            'description' => 'Frontend technologies',
            'order' => 2,
        ]);
    }

    public function test_health_check(): void
    {
        $response = $this->getJson('/api/technologies/health');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'message' => 'Technology controller is working',
            ]);
    }

    public function test_get_all_technologies(): void
    {
        $backend = TechnologyCategory::where('name', 'Backend')->first();
        $frontend = TechnologyCategory::where('name', 'Frontend')->first();

        Technology::create([
            'technology_category_id' => $backend->id,
            'name' => 'Laravel',
            'icon' => 'laravel.png',
            'order' => 1,
        ]);
        Technology::create([
            'technology_category_id' => $frontend->id,
            'name' => 'Vue.js',
            'icon' => 'vue.png',
            'order' => 1,
        ]);

        $response = $this->getJson('/api/technologies');

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => [
                    'id',
                    'name',
                    'description',
                    'order',
                    'technologies',
                ],
            ]);
    }

    public function test_get_all_technologies_empty(): void
    {
        TechnologyCategory::truncate();

        $response = $this->getJson('/api/technologies');

        $response->assertStatus(200);
        $this->assertCount(0, $response->json());
    }

    public function test_get_categories(): void
    {
        $response = $this->getJson('/api/technologies/categories');

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'description', 'order'],
            ]);
    }

    public function test_get_technologies_by_category(): void
    {
        $backend = TechnologyCategory::where('name', 'Backend')->first();

        Technology::create([
            'technology_category_id' => $backend->id,
            'name' => 'Laravel',
            'order' => 1,
        ]);
        Technology::create([
            'technology_category_id' => $backend->id,
            'name' => 'Node.js',
            'order' => 2,
        ]);

        $response = $this->getJson("/api/technologies/category/{$backend->id}");

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'technology_category_id'],
            ]);
    }

    public function test_get_technologies_by_invalid_category(): void
    {
        $response = $this->getJson('/api/technologies/category/99999');

        $response->assertStatus(200);
        $this->assertCount(0, $response->json());
    }

    public function test_add_category_with_valid_data(): void
    {
        $categoryData = [
            'name' => 'Database',
            'description' => 'Database technologies',
            'order' => 3,
        ];

        $response = $this->postJson('/api/technologies/categories', $categoryData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Category added']);

        $this->assertDatabaseHas('technology_categories', [
            'name' => 'Database',
        ]);
    }

    public function test_add_category_missing_required_name(): void
    {
        $response = $this->postJson('/api/technologies/categories', [
            'description' => 'Test',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_add_category_duplicate_name(): void
    {
        $this->postJson('/api/technologies/categories', [
            'name' => 'Mobile',
            'description' => 'Mobile technologies',
        ]);

        $response = $this->postJson('/api/technologies/categories', [
            'name' => 'Mobile',
            'description' => 'Duplicate',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_category_with_valid_data(): void
    {
        $category = TechnologyCategory::where('name', 'Backend')->first();

        $updateData = [
            'name' => 'Backend Development',
            'description' => 'Updated backend description',
            'order' => 5,
        ];

        $response = $this->putJson("/api/technologies/categories/{$category->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Category updated']);

        $this->assertDatabaseHas('technology_categories', [
            'id' => $category->id,
            'name' => 'Backend Development',
        ]);
    }

    public function test_update_category_not_found(): void
    {
        $response = $this->putJson('/api/technologies/categories/99999', [
            'name' => 'Test',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_category_to_duplicate_name(): void
    {
        $frontend = TechnologyCategory::where('name', 'Frontend')->first();

        $response = $this->putJson("/api/technologies/categories/{$frontend->id}", [
            'name' => 'Backend', // Already exists
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_delete_category(): void
    {
        $category = TechnologyCategory::where('name', 'Backend')->first();

        $response = $this->deleteJson("/api/technologies/categories/{$category->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Category deleted']);

        $this->assertDatabaseMissing('technology_categories', [
            'id' => $category->id,
        ]);
    }

    public function test_delete_category_not_found(): void
    {
        $response = $this->deleteJson('/api/technologies/categories/99999');

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_add_technology_with_valid_data(): void
    {
        $category = TechnologyCategory::where('name', 'Backend')->first();

        $technologyData = [
            'technology_category_id' => $category->id,
            'name' => 'Laravel',
            'icon' => 'laravel.png',
            'order' => 1,
        ];

        $response = $this->postJson('/api/technologies', $technologyData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Technology added']);

        $this->assertDatabaseHas('technologies', [
            'name' => 'Laravel',
            'technology_category_id' => $category->id,
        ]);
    }

    public function test_add_technology_missing_required_fields(): void
    {
        $response = $this->postJson('/api/technologies', [
            'name' => 'Laravel',
            // Missing technology_category_id
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_add_technology_invalid_category(): void
    {
        $response = $this->postJson('/api/technologies', [
            'technology_category_id' => 99999,
            'name' => 'Laravel',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_technology_with_valid_data(): void
    {
        $category = TechnologyCategory::where('name', 'Backend')->first();
        $technology = Technology::create([
            'technology_category_id' => $category->id,
            'name' => 'Laravel',
            'icon' => 'laravel.png',
            'order' => 1,
        ]);

        $updateData = [
            'technology_category_id' => $category->id,
            'name' => 'Laravel 10',
            'icon' => 'laravel-10.png',
            'order' => 2,
        ];

        $response = $this->putJson("/api/technologies/{$technology->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Technology updated']);

        $this->assertDatabaseHas('technologies', [
            'id' => $technology->id,
            'name' => 'Laravel 10',
            'order' => 2,
        ]);
    }

    public function test_update_technology_not_found(): void
    {
        $category = TechnologyCategory::where('name', 'Backend')->first();

        $response = $this->putJson('/api/technologies/99999', [
            'technology_category_id' => $category->id,
            'name' => 'Laravel',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_technology_invalid_category(): void
    {
        $category = TechnologyCategory::where('name', 'Backend')->first();
        $technology = Technology::create([
            'technology_category_id' => $category->id,
            'name' => 'Laravel',
        ]);

        $response = $this->putJson("/api/technologies/{$technology->id}", [
            'technology_category_id' => 99999,
            'name' => 'Updated',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_delete_technology(): void
    {
        $category = TechnologyCategory::where('name', 'Backend')->first();
        $technology = Technology::create([
            'technology_category_id' => $category->id,
            'name' => 'Laravel',
        ]);

        $response = $this->deleteJson("/api/technologies/{$technology->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Technology deleted']);

        $this->assertDatabaseMissing('technologies', [
            'id' => $technology->id,
        ]);
    }

    public function test_delete_technology_not_found(): void
    {
        $response = $this->deleteJson('/api/technologies/99999');

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_technology_crud_workflow(): void
    {
        // Create category
        $createCategoryResponse = $this->postJson('/api/technologies/categories', [
            'name' => 'Testing',
            'description' => 'Test category',
        ]);
        $createCategoryResponse->assertStatus(200);

        $category = TechnologyCategory::where('name', 'Testing')->first();

        // Create technology
        $createTechResponse = $this->postJson('/api/technologies', [
            'technology_category_id' => $category->id,
            'name' => 'PHPUnit',
            'icon' => 'phpunit.png',
        ]);
        $createTechResponse->assertStatus(200);

        $technology = Technology::where('name', 'PHPUnit')->first();

        // Read technologies by category
        $getResponse = $this->getJson("/api/technologies/category/{$category->id}");
        $getResponse->assertStatus(200)
            ->assertJsonCount(1);

        // Update technology
        $updateResponse = $this->putJson("/api/technologies/{$technology->id}", [
            'technology_category_id' => $category->id,
            'name' => 'PHPUnit 12',
            'icon' => 'phpunit-12.png',
        ]);
        $updateResponse->assertStatus(200);

        // Delete technology
        $deleteTechResponse = $this->deleteJson("/api/technologies/{$technology->id}");
        $deleteTechResponse->assertStatus(200);

        // Delete category
        $deleteCategoryResponse = $this->deleteJson("/api/technologies/categories/{$category->id}");
        $deleteCategoryResponse->assertStatus(200);

        $this->assertDatabaseMissing('technology_categories', [
            'id' => $category->id,
        ]);
    }
}
