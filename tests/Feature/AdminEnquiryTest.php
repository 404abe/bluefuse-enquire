<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminEnquiryTest extends TestCase
{
    use RefreshDatabase;

    private function makeEnquiry(array $overrides = []): Enquiry
    {
        return Enquiry::create(array_merge([
            'full_name' => 'Test User',
            'email'     => 'test@example.com',
            'service'   => 'Finance',
            'message'   => 'A test enquiry message.',
            'status'    => 'new',
        ], $overrides));
    }

    public function test_admin_index_loads_and_lists_enquiries(): void
    {
        $this->makeEnquiry(['full_name' => 'Alice Jones']);
        $this->makeEnquiry(['full_name' => 'Bob Patel']);

        $this->get('/admin/enquiries')
            ->assertStatus(200)
            ->assertSee('Alice Jones')
            ->assertSee('Bob Patel');
    }

    public function test_empty_admin_list_shows_placeholder(): void
    {
        $this->get('/admin/enquiries')
            ->assertStatus(200)
            ->assertSee('No enquiries yet.');
    }

    public function test_search_filters_by_name(): void
    {
        $this->makeEnquiry(['full_name' => 'Unique Name Xyz']);
        $this->makeEnquiry(['full_name' => 'Other Person']);

        $this->get('/admin/enquiries?search=Unique')
            ->assertSee('Unique Name Xyz')
            ->assertDontSee('Other Person');
    }

    public function test_search_filters_by_email(): void
    {
        $this->makeEnquiry(['email' => 'findme@example.com', 'full_name' => 'Alpha']);
        $this->makeEnquiry(['email' => 'other@example.com', 'full_name' => 'Beta']);

        $this->get('/admin/enquiries?search=findme')
            ->assertSee('Alpha')
            ->assertDontSee('Beta');
    }

    public function test_filter_by_service(): void
    {
        $this->makeEnquiry(['full_name' => 'Finance Person', 'service' => 'Finance']);
        $this->makeEnquiry(['full_name' => 'HR Person', 'service' => 'HR & People']);

        $this->get('/admin/enquiries?service=Finance')
            ->assertSee('Finance Person')
            ->assertDontSee('HR Person');
    }

    public function test_filter_by_status(): void
    {
        $this->makeEnquiry(['full_name' => 'New Person', 'status' => 'new']);
        $this->makeEnquiry(['full_name' => 'Reviewed Person', 'status' => 'reviewed']);

        $this->get('/admin/enquiries?status=new')
            ->assertSee('New Person')
            ->assertDontSee('Reviewed Person');
    }

    public function test_no_results_message_when_filters_match_nothing(): void
    {
        $this->makeEnquiry();

        $this->get('/admin/enquiries?status=closed')
            ->assertSee('No enquiries match your filters.');
    }

    public function test_admin_detail_shows_full_message(): void
    {
        $enquiry = $this->makeEnquiry(['message' => 'This is the full enquiry message.']);

        $this->get("/admin/enquiries/{$enquiry->id}")
            ->assertStatus(200)
            ->assertSee('This is the full enquiry message.')
            ->assertSee($enquiry->reference);
    }

    public function test_status_update_persists_and_redirects(): void
    {
        $enquiry = $this->makeEnquiry(['status' => 'new']);

        $this->patch("/admin/enquiries/{$enquiry->id}", ['status' => 'reviewed'])
            ->assertRedirect("/admin/enquiries/{$enquiry->id}");

        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'status' => 'reviewed']);
    }

    public function test_all_valid_statuses_are_accepted(): void
    {
        $enquiry = $this->makeEnquiry();

        foreach (Enquiry::STATUSES as $status) {
            $this->patch("/admin/enquiries/{$enquiry->id}", ['status' => $status])
                ->assertRedirect();
        }
    }

    public function test_invalid_status_is_rejected(): void
    {
        $enquiry = $this->makeEnquiry();

        $this->patch("/admin/enquiries/{$enquiry->id}", ['status' => 'not_real'])
            ->assertSessionHasErrors('status');
    }

    public function test_viewing_nonexistent_enquiry_returns_404(): void
    {
        $this->get('/admin/enquiries/99999')->assertStatus(404);
    }
}
