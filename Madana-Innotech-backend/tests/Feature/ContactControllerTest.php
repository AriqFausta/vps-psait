<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\ContactInfo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create contact info for testing
        ContactInfo::create([
            'address' => '123 Main Street, City',
            'email' => 'contact@company.com',
            'phone' => '+1-555-0123',
        ]);
    }

    public function test_get_contact_info(): void
    {
        $response = $this->getJson('/api/contact-info');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'id',
                'address',
                'email',
                'phone',
            ]);

        $this->assertEquals('contact@company.com', $response->json()['email']);
    }

    public function test_get_contact_info_no_record(): void
    {
        ContactInfo::truncate();

        $response = $this->getJson('/api/contact-info');

        $response->assertStatus(200);
    }

    public function test_send_contact_with_valid_data(): void
    {
        $contactData = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'message' => 'I am interested in your services',
        ];

        $response = $this->postJson('/api/contact', $contactData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Message sent successfully',
            ]);

        $this->assertDatabaseHas('contacts', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
    }

    public function test_send_contact_missing_required_fields(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => 'John Doe',
            // Missing email and message
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_send_contact_invalid_email(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => 'John Doe',
            'email' => 'invalid-email',
            'message' => 'Test message',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_send_contact_empty_fields(): void
    {
        $response = $this->postJson('/api/contact', [
            'name' => '',
            'email' => '',
            'message' => '',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_get_messages(): void
    {
        Contact::create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'message' => 'First message',
        ]);
        Contact::create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'message' => 'Second message',
        ]);

        $response = $this->getJson('/api/contact');

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'email', 'message'],
            ]);

        // Should be ordered desc by id (most recent first)
        $this->assertEquals('Bob', $response->json()[0]['name']);
    }

    public function test_get_messages_empty(): void
    {
        $response = $this->getJson('/api/contact');

        $response->assertStatus(200);
        $this->assertCount(0, $response->json());
    }

    public function test_update_contact_info_with_valid_data(): void
    {
        $contactInfo = ContactInfo::first();

        $updateData = [
            'address' => '456 New Avenue, New City',
            'email' => 'newemail@company.com',
            'phone' => '+1-555-9876',
        ];

        $response = $this->putJson("/api/contact-info/{$contactInfo->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson(['message' => 'Contact info updated']);

        $this->assertDatabaseHas('contact_info', [
            'id' => $contactInfo->id,
            'address' => '456 New Avenue, New City',
            'email' => 'newemail@company.com',
        ]);
    }

    public function test_update_contact_info_partial(): void
    {
        $contactInfo = ContactInfo::first();

        $response = $this->putJson("/api/contact-info/{$contactInfo->id}", [
            'email' => 'updated@company.com',
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('contact_info', [
            'id' => $contactInfo->id,
            'email' => 'updated@company.com',
            'address' => '123 Main Street, City', // Should remain unchanged
        ]);
    }

    public function test_update_contact_info_invalid_email(): void
    {
        $contactInfo = ContactInfo::first();

        $response = $this->putJson("/api/contact-info/{$contactInfo->id}", [
            'email' => 'invalid-email',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_update_contact_info_not_found(): void
    {
        $response = $this->putJson('/api/contact-info/99999', [
            'email' => 'newemail@company.com',
        ]);

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_delete_message(): void
    {
        $contact = Contact::create([
            'name' => 'Charlie',
            'email' => 'charlie@example.com',
            'message' => 'Message to delete',
        ]);

        $response = $this->deleteJson("/api/contact/{$contact->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Message deleted']);

        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);
    }

    public function test_delete_message_not_found(): void
    {
        $response = $this->deleteJson('/api/contact/99999');

        $response->assertStatus(500)
            ->assertJsonStructure(['error']);
    }

    public function test_contact_workflow(): void
    {
        // Send contact message
        $sendResponse = $this->postJson('/api/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Test message',
        ]);
        $sendResponse->assertStatus(200);

        // Get messages
        $getResponse = $this->getJson('/api/contact');
        $getResponse->assertStatus(200);
        $this->assertCount(1, $getResponse->json());

        $contact = Contact::first();

        // Delete message
        $deleteResponse = $this->deleteJson("/api/contact/{$contact->id}");
        $deleteResponse->assertStatus(200);

        // Verify deletion
        $this->assertDatabaseMissing('contacts', [
            'id' => $contact->id,
        ]);
    }

    public function test_multiple_contact_messages(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/api/contact', [
                'name' => "User $i",
                'email' => "user$i@example.com",
                'message' => "Message $i",
            ]);
        }

        $response = $this->getJson('/api/contact');

        $response->assertStatus(200)
            ->assertJsonCount(5);
    }
}
