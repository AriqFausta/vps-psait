<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortofolioControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function getValidPortfolioData(): array
    {
        return [
            'title' => 'E-Commerce Platform Redesign',
            'description' => 'Complete redesign of e-commerce platform',
            'category' => 'E-Commerce',
            'conversion_improvement' => '45%',
            'checkout_time_reduction' => '30%',
            'project_duration_metric' => '3 months',
            'client_name' => 'Tech Company Inc',
            'year' => '2024',
            'scope' => 'Full Stack Development',
            'industry' => 'Technology',
            'duration' => '12 weeks',
            'overview' => 'Complete redesign of platform',
            'deliverables' => ['Frontend', 'Backend', 'Database'],
            'hero_image' => 'https://example.com/image.jpg',
        ];
    }

    public function test_get_all_portfolio(): void
    {
        Portfolio::create($this->getValidPortfolioData());
        Portfolio::create(array_merge($this->getValidPortfolioData(), [
            'title' => 'Mobile App Development',
        ]));

        $response = $this->getJson('/api/portfolio');

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'title', 'description', 'category'],
            ]);
    }

    public function test_get_portfolio_empty(): void
    {
        $response = $this->getJson('/api/portfolio');

        $response->assertStatus(200);
        $this->assertCount(0, $response->json());
    }

    public function test_get_portfolio_by_id(): void
    {
        $portfolio = Portfolio::create($this->getValidPortfolioData());

        $response = $this->getJson("/api/portfolio/{$portfolio->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $portfolio->id,
                'title' => 'E-Commerce Platform Redesign',
                'category' => 'E-Commerce',
            ]);
    }

    public function test_get_portfolio_by_invalid_id(): void
    {
        $response = $this->getJson('/api/portfolio/99999');

        $response->assertStatus(404)
            ->assertJsonStructure(['error']);
    }

    public function test_add_portfolio_with_valid_data(): void
    {
        $portfolioData = $this->getValidPortfolioData();

        $response = $this->postJson('/api/portfolio', $portfolioData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Portfolio added']);

        $this->assertDatabaseHas('portfolio', [
            'title' => 'E-Commerce Platform Redesign',
            'category' => 'E-Commerce',
        ]);
    }

    public function test_add_portfolio_missing_required_fields(): void
    {
        $response = $this->postJson('/api/portfolio', [
            'title' => 'Test',
            // Missing description and category
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_add_portfolio_with_deliverables_array(): void
    {
        $portfolioData = $this->getValidPortfolioData();
        $portfolioData['deliverables'] = ['Frontend', 'Backend', 'DevOps', 'Testing'];

        $response = $this->postJson('/api/portfolio', $portfolioData);

        $response->assertStatus(200);

        $portfolio = Portfolio::where('title', 'E-Commerce Platform Redesign')->first();
        $this->assertEquals(['Frontend', 'Backend', 'DevOps', 'Testing'], $portfolio->deliverables);
    }

    public function test_update_portfolio_with_valid_data(): void
    {
        $portfolio = Portfolio::create($this->getValidPortfolioData());

        $updateData = [
            'title' => 'Updated Platform Redesign',
            'description' => 'Updated description',
            'category' => 'SaaS',
            'conversion_improvement' => '55%',
        ];

        $response = $this->putJson("/api/portfolio/{$portfolio->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Portfolio updated']);

        $this->assertDatabaseHas('portfolio', [
            'id' => $portfolio->id,
            'title' => 'Updated Platform Redesign',
            'category' => 'SaaS',
            'conversion_improvement' => '55%',
        ]);
    }

    public function test_update_portfolio_not_found(): void
    {
        $response = $this->putJson('/api/portfolio/99999', $this->getValidPortfolioData());

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_portfolio_missing_required_fields(): void
    {
        $portfolio = Portfolio::create($this->getValidPortfolioData());

        $response = $this->putJson("/api/portfolio/{$portfolio->id}", [
            'title' => 'Updated Title',
            // Missing description and category (required)
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_delete_portfolio(): void
    {
        $portfolio = Portfolio::create($this->getValidPortfolioData());

        $response = $this->deleteJson("/api/portfolio/{$portfolio->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Portfolio deleted']);

        $this->assertDatabaseMissing('portfolio', [
            'id' => $portfolio->id,
        ]);
    }

    public function test_delete_portfolio_not_found(): void
    {
        $response = $this->deleteJson('/api/portfolio/99999');

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_portfolio_crud_workflow(): void
    {
        // Create
        $createResponse = $this->postJson('/api/portfolio', $this->getValidPortfolioData());
        $createResponse->assertStatus(200);

        $portfolio = Portfolio::where('title', 'E-Commerce Platform Redesign')->first();
        $this->assertNotNull($portfolio);

        // Read all
        $getAllResponse = $this->getJson('/api/portfolio');
        $getAllResponse->assertStatus(200);
        $this->assertCount(1, $getAllResponse->json());

        // Read by ID
        $getByIdResponse = $this->getJson("/api/portfolio/{$portfolio->id}");
        $getByIdResponse->assertStatus(200)
            ->assertJson(['id' => $portfolio->id]);

        // Update
        $updateResponse = $this->putJson("/api/portfolio/{$portfolio->id}", array_merge($this->getValidPortfolioData(), [
            'title' => 'Updated Title',
        ]));
        $updateResponse->assertStatus(200);

        // Verify update
        $this->assertDatabaseHas('portfolio', [
            'id' => $portfolio->id,
            'title' => 'Updated Title',
        ]);

        // Delete
        $deleteResponse = $this->deleteJson("/api/portfolio/{$portfolio->id}");
        $deleteResponse->assertStatus(200);

        // Verify deletion
        $this->assertDatabaseMissing('portfolio', [
            'id' => $portfolio->id,
        ]);
    }

    public function test_portfolio_with_nullable_fields(): void
    {
        $data = [
            'title' => 'Basic Portfolio',
            'description' => 'Basic description',
            'category' => 'Web',
            'conversion_improvement' => null,
            'checkout_time_reduction' => null,
        ];

        $response = $this->postJson('/api/portfolio', $data);

        $response->assertStatus(200);

        $portfolio = Portfolio::where('title', 'Basic Portfolio')->first();
        $this->assertNull($portfolio->conversion_improvement);
    }
}
