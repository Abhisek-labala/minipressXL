<?php

namespace Tests\Feature;

use App\Models\Invitation;
use App\Models\InvitationAdmin;
use App\Models\InvitationEmployee;
use App\Models\InvitationMeetingType;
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

    public function test_meeting_types_can_be_configured_by_admin_and_used_by_employee(): void
    {
        Storage::fake('local');

        InvitationAdmin::create([
            'name' => 'Invitation Admin',
            'email' => 'invadmin@doctorretail.local',
            'password' => Hash::make('InvAdmin@12345'),
        ]);

        $employee = InvitationEmployee::create([
            'employee_id' => 'INV-EMP-001',
            'full_name' => 'Amit Sharma',
            'is_active' => true,
        ]);

        // Default seeded meeting types exist
        $this->assertDatabaseHas('invitation_meeting_types', ['name' => 'Departmental Meeting']);
        $this->assertDatabaseHas('invitation_meeting_types', ['name' => 'Round Table Meeting']);
        $this->assertDatabaseHas('invitation_meeting_types', ['name' => 'CME with Speaker']);
        $this->assertDatabaseHas('invitation_meeting_types', ['name' => 'CME with Speaker & Chairperson', 'requires_chairperson' => true]);

        // Admin adds, updates, toggles, and deletes meeting types
        $this->post(route('invitation.admin.login.submit'), [
            'login' => 'invadmin@doctorretail.local',
            'password' => 'InvAdmin@12345',
        ])->assertRedirect(route('invitation.admin.dashboard'));

        $this->get(route('invitation.admin.dashboard', ['tab' => 'meeting_types']))
            ->assertOk()
            ->assertSee('id="mt-datatable"', false)
            ->assertSee('id="meeting-type-modal"', false)
            ->assertSee('Departmental Meeting')
            ->assertSee('Round Table Meeting');

        $this->post(route('invitation.admin.meeting-types.store'), [
            'name' => 'Advisory Board Meet',
            'short_code' => 'ABM',
            'hero_title' => 'ADVISORY BOARD MEET',
            'requires_chairperson' => '1',
            'background_template' => 'midnight_wave',
            'card_size' => 'a4_portrait',
            'is_active' => '1',
        ])->assertRedirect(route('invitation.admin.dashboard', ['tab' => 'meeting_types']));

        $customType = InvitationMeetingType::where('name', 'Advisory Board Meet')->firstOrFail();
        $this->assertTrue($customType->requires_chairperson);
        $this->assertSame('midnight_wave', $customType->background_template);
        $this->assertSame('a4_portrait', $customType->card_size);
        $this->assertSame(1240, $customType->card_width);
        $this->assertSame(1754, $customType->card_height);

        $this->put(route('invitation.admin.meeting-types.update', $customType), [
            'name' => 'Expert Advisory Board',
            'short_code' => 'EAB',
            'hero_title' => 'EXPERT ADVISORY BOARD',
            'requires_chairperson' => '1',
            'background_template' => 'minimal_navy_arc',
            'card_size' => 'custom',
            'card_width' => 1600,
            'card_height' => 900,
        ])->assertRedirect(route('invitation.admin.dashboard', ['tab' => 'meeting_types']));

        $this->assertSame('Expert Advisory Board', $customType->fresh()->name);
        $this->assertSame('minimal_navy_arc', $customType->fresh()->background_template);
        $this->assertSame('custom', $customType->fresh()->card_size);
        $this->assertSame(1600, $customType->fresh()->card_width);
        $this->assertSame(900, $customType->fresh()->card_height);

        // Invalid template rejected
        $this->put(route('invitation.admin.meeting-types.update', $customType), [
            'name' => 'Expert Advisory Board',
            'background_template' => 'non_existent_template',
        ])->assertSessionHasErrors('background_template');

        // Invalid custom size rejected
        $this->put(route('invitation.admin.meeting-types.update', $customType), [
            'name' => 'Expert Advisory Board',
            'card_size' => 'custom',
            'card_width' => 100,
            'card_height' => 9000,
        ])->assertSessionHasErrors(['card_width', 'card_height']);

        // Employee logs in and sees active types in panel, then saves with chairperson
        $this->post(route('invitation.verify.submit'), [
            'employee_id' => 'INV-EMP-001',
        ])->assertRedirect(route('invitation.panel'));

        $this->get(route('invitation.panel'))
            ->assertOk()
            ->assertSee('Departmental Meeting')
            ->assertSee('Round Table Meeting')
            ->assertSee('CME with Speaker')
            ->assertSee('CME with Speaker &amp; Chairperson', false)
            ->assertSee('Expert Advisory Board');

        $this->patch(route('invitation.admin.meeting-types.toggle-status', $customType))
            ->assertRedirect(route('invitation.admin.dashboard', ['tab' => 'meeting_types']));

        $this->get(route('invitation.panel'))
            ->assertOk()
            ->assertDontSee('Expert Advisory Board');

        $chairType = InvitationMeetingType::where('name', 'CME with Speaker & Chairperson')->firstOrFail();

        $this->postJson(route('invitation.panel.store'), [
            'meeting_type_id' => $chairType->id,
            'event_title' => 'CME with Speaker & Chairperson',
            'speaker_name' => 'Dr. Ravikiran',
            'speaker_designation' => 'MD, DM – Nephrology',
            'speaker_topic' => 'Beyond BP Control: Preserving Renal Function',
            'chairperson_name' => 'Dr. Rajesh Khanna',
            'chairperson_designation' => 'Prof. & HOD, Medicine',
            'venue_name' => 'NH Medical College',
            'event_date' => '04 December 2026',
            'event_time' => '01:00 PM',
            'caption_text' => 'Dear Doctor, Join CME with Speaker & Chairperson.',
            'action_taken' => Invitation::ACTION_GENERATED,
        ])->assertCreated();

        $this->assertDatabaseHas('invitations', [
            'employee_ref_id' => $employee->id,
            'meeting_type_id' => $chairType->id,
            'meeting_type_name' => 'CME with Speaker & Chairperson',
            'chairperson_name' => 'Dr. Rajesh Khanna',
        ]);

        $this->delete(route('invitation.admin.meeting-types.destroy', $customType))
            ->assertRedirect(route('invitation.admin.dashboard', ['tab' => 'meeting_types']));
        $this->assertDatabaseMissing('invitation_meeting_types', ['id' => $customType->id]);
    }
}
