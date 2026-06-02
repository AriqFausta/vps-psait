<?php

namespace Tests\Feature;

use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServicesControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_get_all_services(): void
    {
        Service::create([
            'name' => 'Web Development',
            'description' => 'Custom web application development',
        ]);
        Service::create([
            'name' => 'Mobile App Development',
            'description' => 'Native and cross-platform mobile apps',
        ]);

        $response = $this->getJson('/api/services');

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'description'],
            ]);
    }

    public function test_get_services_empty(): void
    {
        $response = $this->getJson('/api/services');

        $response->assertStatus(200);
        $this->assertCount(0, $response->json());
    }

    public function test_add_service_with_valid_data(): void
    {
        $serviceData = [
            'name' => 'UI/UX Design',
            'description' => 'Professional user interface and user experience design',
        ];

        $response = $this->postJson('/api/services', $serviceData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Service added']);

        $this->assertDatabaseHas('services', [
            'name' => 'UI/UX Design',
            'description' => 'Professional user interface and user experience design',
        ]);
    }

    public function test_add_service_missing_required_fields(): void
    {
        $response = $this->postJson('/api/services', [
            'name' => 'Web Development',
            // Missing description
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_add_service_with_empty_strings(): void
    {
        $response = $this->postJson('/api/services', [
            'name' => '',
            'description' => '',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_service_with_valid_data(): void
    {
        $service = Service::create([
            'name' => 'Original Service',
            'description' => 'Original description',
        ]);

        $updateData = [
            'name' => 'Updated Service',
            'description' => 'Updated description with more details',
        ];

        $response = $this->putJson("/api/services/{$service->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Service updated']);

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Updated Service',
            'description' => 'Updated description with more details',
        ]);
    }

    public function test_update_service_not_found(): void
    {
        $response = $this->putJson('/api/services/99999', [
            'name' => 'Updated Service',
            'description' => 'Description',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_service_missing_required_fields(): void
    {
        $service = Service::create([
            'name' => 'Service',
            'description' => 'Description',
        ]);

        $response = $this->putJson("/api/services/{$service->id}", [
            'name' => 'Updated',
            // Missing description
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_delete_service(): void
    {
        $service = Service::create([
            'name' => 'Service to Delete',
            'description' => 'This service will be deleted',
        ]);

        $response = $this->deleteJson("/api/services/{$service->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Service deleted']);

        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }

    public function test_delete_service_not_found(): void
    {
        $response = $this->deleteJson('/api/services/99999');

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_crud_workflow(): void
    {
        // Create
        $createResponse = $this->postJson('/api/services', [
            'name' => 'Test Service',
            'description' => 'Testing workflow',
        ]);
        $createResponse->assertStatus(200);

        $service = Service::where('name', 'Test Service')->first();
        $this->assertNotNull($service);

        // Read
        $getResponse = $this->getJson('/api/services');
        $getResponse->assertStatus(200);
        $this->assertCount(1, $getResponse->json());

        // Update
        $updateResponse = $this->putJson("/api/services/{$service->id}", [
            'name' => 'Updated Test Service',
            'description' => 'Updated workflow',
        ]);
        $updateResponse->assertStatus(200);

        // Verify update
        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Updated Test Service',
        ]);

        // Delete
        $deleteResponse = $this->deleteJson("/api/services/{$service->id}");
        $deleteResponse->assertStatus(200);

        // Verify deletion
        $this->assertDatabaseMissing('services', [
            'id' => $service->id,
        ]);
    }
}
