<?php

namespace App\Http\Controllers\Invitation\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvitationMeetingType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvitationAdminMeetingTypeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'short_code' => ['nullable', 'string', 'max:24'],
            'hero_title' => ['nullable', 'string', 'max:150'],
            'requires_chairperson' => ['nullable', 'boolean'],
            'show_round_table' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $meetingType = InvitationMeetingType::create([
            'name' => trim($validated['name']),
            'short_code' => isset($validated['short_code']) && trim($validated['short_code']) !== ''
                ? strtoupper(trim($validated['short_code']))
                : null,
            'hero_title' => isset($validated['hero_title']) && trim($validated['hero_title']) !== ''
                ? strtoupper(trim($validated['hero_title']))
                : strtoupper(trim($validated['name'])),
            'requires_chairperson' => $request->boolean('requires_chairperson'),
            'show_round_table' => $request->boolean('show_round_table'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : true,
            'sort_order' => isset($validated['sort_order'])
                ? (int) $validated['sort_order']
                : ((int) (InvitationMeetingType::max('sort_order') ?? 0) + 1),
        ]);

        return redirect()
            ->route('invitation.admin.dashboard', ['tab' => 'meeting_types'])
            ->with('meeting_type_success', "Meeting type \"{$meetingType->name}\" added successfully.");
    }

    public function update(Request $request, InvitationMeetingType $meetingType): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'short_code' => ['nullable', 'string', 'max:24'],
            'hero_title' => ['nullable', 'string', 'max:150'],
            'requires_chairperson' => ['nullable', 'boolean'],
            'show_round_table' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $meetingType->update([
            'name' => trim($validated['name']),
            'short_code' => isset($validated['short_code']) && trim($validated['short_code']) !== ''
                ? strtoupper(trim($validated['short_code']))
                : null,
            'hero_title' => isset($validated['hero_title']) && trim($validated['hero_title']) !== ''
                ? strtoupper(trim($validated['hero_title']))
                : strtoupper(trim($validated['name'])),
            'requires_chairperson' => $request->boolean('requires_chairperson'),
            'show_round_table' => $request->boolean('show_round_table'),
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $meetingType->is_active,
            'sort_order' => isset($validated['sort_order']) ? (int) $validated['sort_order'] : $meetingType->sort_order,
        ]);

        return redirect()
            ->route('invitation.admin.dashboard', ['tab' => 'meeting_types'])
            ->with('meeting_type_success', "Meeting type \"{$meetingType->name}\" updated successfully.");
    }

    public function toggleStatus(InvitationMeetingType $meetingType): RedirectResponse
    {
        $meetingType->is_active = ! $meetingType->is_active;
        $meetingType->save();

        $statusLabel = $meetingType->is_active ? 'activated' : 'deactivated';

        return redirect()
            ->route('invitation.admin.dashboard', ['tab' => 'meeting_types'])
            ->with('meeting_type_success', "Meeting type \"{$meetingType->name}\" has been {$statusLabel}.");
    }

    public function destroy(InvitationMeetingType $meetingType): RedirectResponse
    {
        $name = $meetingType->name;
        $meetingType->delete();

        return redirect()
            ->route('invitation.admin.dashboard', ['tab' => 'meeting_types'])
            ->with('meeting_type_success', "Meeting type \"{$name}\" has been deleted.");
    }
}
