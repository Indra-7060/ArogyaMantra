<?php

namespace Tests\Feature\Admin;

use App\Models\AppointmentEnquiry;
use App\Models\ContactEnquiry;

class EnquiryTest extends AdminTestCase
{
    public function test_update_status_and_internal_notes(): void
    {
        $enquiry = AppointmentEnquiry::create(['patient_name' => 'Meera', 'phone' => '9876543210', 'department' => 'panchakarma', 'status' => 'new']);

        $this->actingAs($this->staff('editor'))->put(route('admin.enquiries.update', ['appointments', $enquiry->id]), [
            'status' => 'scheduled', 'internal_notes' => 'Booked for Monday 11am',
        ])->assertRedirect(route('admin.enquiries.show', ['appointments', $enquiry->id]));

        $enquiry->refresh();
        $this->assertSame('scheduled', $enquiry->status);
        $this->assertSame('Booked for Monday 11am', $enquiry->internal_notes);
    }

    public function test_status_must_belong_to_the_enquiry_type(): void
    {
        $enquiry = ContactEnquiry::create(['name' => 'Sita', 'email' => 'sita@example.com', 'message' => 'Hi', 'status' => 'new']);
        $this->actingAs($this->staff())->put(route('admin.enquiries.update', ['contacts', $enquiry->id]), ['status' => 'scheduled'])->assertSessionHasErrors('status');
        $this->assertSame('new', $enquiry->fresh()->status);
    }

    public function test_list_filters_and_csv_export(): void
    {
        $a = AppointmentEnquiry::create(['patient_name' => 'Meera Kulkarni', 'phone' => '9876543210', 'department' => 'yoga', 'status' => 'new', 'message' => '=HYPERLINK("x")']);
        $b = AppointmentEnquiry::create(['patient_name' => 'Anil Deshmukh', 'phone' => '9123456780', 'department' => 'panchakarma', 'status' => 'contacted']);
        $admin = $this->staff();

        $this->actingAs($admin)->get(route('admin.enquiries.index', ['appointments', 'department' => 'yoga']))
            ->assertOk()->assertSee($a->reference)->assertDontSee($b->reference);

        $response = $this->actingAs($admin)->get(route('admin.enquiries.export', ['appointments', 'status' => 'new']));
        $response->assertOk();
        $csv = $response->streamedContent();
        $this->assertStringContainsString('Meera Kulkarni', $csv);
        $this->assertStringNotContainsString('Anil Deshmukh', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv); // formula injection neutralised
    }

    public function test_unknown_enquiry_returns_404(): void
    {
        $this->actingAs($this->staff())->get(route('admin.enquiries.show', ['wigs', 999]))->assertNotFound();
    }
}
