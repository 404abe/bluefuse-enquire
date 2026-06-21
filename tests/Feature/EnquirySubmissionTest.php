<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnquirySubmissionTest extends TestCase
{
    use RefreshDatabase;

    private array $validPayload = [
        'full_name' => 'Jane Smith',
        'email'     => 'jane@example.com',
        'phone'     => '07700 900000',
        'service'   => 'Finance',
        'message'   => 'I would like more information about your finance services.',
    ];

    public function test_form_page_loads(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Get in touch');
    }

    public function test_valid_submission_stores_enquiry_and_redirects_to_confirmation(): void
    {
        $response = $this->post('/enquiries', $this->validPayload);

        $enquiry = Enquiry::first();

        $this->assertNotNull($enquiry);
        $response->assertRedirect("/enquiries/{$enquiry->id}/confirmation");

        $this->assertDatabaseHas('enquiries', [
            'full_name' => 'Jane Smith',
            'email'     => 'jane@example.com',
            'service'   => 'Finance',
            'status'    => 'new',
        ]);
    }

    public function test_reference_number_is_auto_generated(): void
    {
        $this->post('/enquiries', $this->validPayload);

        $enquiry = Enquiry::first();
        $this->assertMatchesRegularExpression('/^ENQ-[A-Z0-9]{8}$/', $enquiry->reference);
    }

    public function test_missing_required_fields_returns_validation_errors(): void
    {
        $response = $this->post('/enquiries', []);

        $response->assertSessionHasErrors(['full_name', 'email', 'service', 'message']);
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_invalid_email_is_rejected(): void
    {
        $this->post('/enquiries', array_merge($this->validPayload, ['email' => 'not-an-email']))
            ->assertSessionHasErrors('email');
    }

    public function test_invalid_service_is_rejected(): void
    {
        $this->post('/enquiries', array_merge($this->validPayload, ['service' => 'Astrology']))
            ->assertSessionHasErrors('service');
    }

    public function test_message_shorter_than_10_chars_is_rejected(): void
    {
        $this->post('/enquiries', array_merge($this->validPayload, ['message' => 'Too short']))
            ->assertSessionHasErrors('message');
    }

    public function test_phone_is_optional(): void
    {
        $payload = $this->validPayload;
        unset($payload['phone']);

        $this->post('/enquiries', $payload)->assertRedirect();

        $this->assertDatabaseHas('enquiries', ['email' => 'jane@example.com', 'phone' => null]);
    }

    public function test_form_repopulates_old_values_after_failed_submission(): void
    {
        $response = $this->post('/enquiries', array_merge($this->validPayload, ['email' => 'bad']));

        $response->assertSessionHasErrors('email');

        $followUp = $this->get('/');
        $followUp->assertSee('Jane Smith');
    }

    public function test_confirmation_page_displays_reference_and_details(): void
    {
        $this->post('/enquiries', $this->validPayload);

        $enquiry = Enquiry::first();

        $this->get("/enquiries/{$enquiry->id}/confirmation")
            ->assertStatus(200)
            ->assertSee($enquiry->reference)
            ->assertSee('Jane Smith')
            ->assertSee('Finance');
    }
}
