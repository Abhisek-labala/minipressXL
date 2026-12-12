<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationAdmin;
use App\Models\InvitationEmployee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvitationPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_invitation_employee_can_login_and_save_invitation_with_caption_and_image(): void
    {
        Storage::fake('local');

        $employee = InvitationEmployee::create([
            'employee_id' => 'INV-EMP-001',
            'full_name' => 'Amit Sharma',
            'is_active' => true,
        ]);

        $this->get(route('invitation.verify'))->assertOk();

        $this->post(route('invitation.verify.submit'), [
            'employee_id' => 'inv-emp-001',
        ])->assertRedirect(route('invitation.panel'));

        $this->get(route('invitation.panel'))
            ->assertOk()
            ->assertSee('Create Speaker & Venue Invitation');

        $pngBase64 = 'data:image/png;base64,'.base64_encode('fake-png-binary');

        $response = $this->postJson(route('invitation.panel.store'), [
            'event_title' => 'Cardiology CME',
            'speaker_name' => 'Dr. Arvind Mehta',
            'speaker_designation' => 'MD Cardiology',
            'speaker_topic' => 'BP Control',
            'venue_name' => 'Hotel Taj',
            'venue_address' => 'MG Road',
            'event_date' => '20 Dec 2026',
            'event_time' => '7:30 PM',
            'recipient_name' => 'Dr. Iyer',
            'caption_text' => 'Dear Dr. Iyer, Join Dr. Arvind Mehta at Hotel Taj.',
            'action_taken' => Invitation::ACTION_COPIED,
            'image_data' => $pngBase64,
        ]);

        $response->assertCreated()
            ->assertJson([
                'ok' => true,
                'invitation_id' => 'INV-0001',
            ]);

        $this->assertDatabaseHas('invitations', [
            'employee_ref_id' => $employee->id,
            'speaker_name' => 'Dr. Arvind Mehta',
            'venue_name' => 'Hotel Taj',
            'action_taken' => Invitation::ACTION_COPIED,
        ]);
    }

    public function test_invitation_admin_can_login_manage_employees_and_export_logs(): void
    {
        InvitationAdmin::create([
            'name' => 'Invitation Admin',
            'email' => 'invadmin@doctorretail.local',
            'password' => Hash::make('InvAdmin@12345'),
        ]);

        $this->get(route('invitation.admin.dashboard'))
            ->assertRedirect(route('invitation.admin.login'));

        $this->post(route('invitation.admin.login.submit'), [
            'login' => 'invadmin@doctorretail.local',
            'password' => 'InvAdmin@12345',
        ])->assertRedirect(route('invitation.admin.dashboard'));

        $this->get(route('invitation.admin.dashboard'))->assertOk();

        $this->post(route('invitation.admin.employees.store'), [
            'employee_id' => 'INV-EMP-009',
            'full_name' => 'Karan Patel',
            'region' => 'West Zone',
        ])->assertRedirect(route('invitation.admin.dashboard', ['tab' => 'employees']));

        $employee = InvitationEmployee::where('employee_id', 'INV-EMP-009')->firstOrFail();
        $this->assertTrue($employee->is_active);

        $this->patch(route('invitation.admin.employees.toggle-status', $employee))
            ->assertRedirect(route('invitation.admin.dashboard', ['tab' => 'employees']));

        $this->assertFalse($employee->fresh()->is_active);

        $this->get(route('invitation.admin.logs.export'))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }
}
