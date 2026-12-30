<?php

namespace App\Http\Controllers\Invitation\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvitationMeetingType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvitationAdminMeetingTypeController extends Controller
{
    private function resolveDimensions(Request $request, array $validated): array
    {
        $cardSize = $validated['card_size'] ?? InvitationMeetingType::DEFAULT_CARD_SIZE;
        $preset = InvitationMeetingType::CARD_SIZES[$cardSize] ?? InvitationMeetingType::CARD_SIZES[InvitationMeetingType::DEFAULT_CARD_SIZE];

        if ($cardSize === 'custom') {
            return [
                'card_size' => 'custom',
                'card_width' => (int) $request->input('card_width', 1080),
                'card_height' => (int) $request->input('card_height', 1080),
            ];
        }

        return [
            'card_size' => $cardSize,
            'card_width' => (int) $preset['width'],
            'card_height' => (int) $preset['height'],
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'short_code' => ['nullable', 'string', 'max:24'],
            'hero_title' => ['nullable', 'string', 'max:150'],
            'requires_chairperson' => ['nullable', 'boolean'],
            'background_template' => ['nullable', 'string', Rule::in(array_keys(InvitationMeetingType::TEMPLATES))],
            'card_size' => ['nullable', 'string', Rule::in(array_keys(InvitationMeetingType::CARD_SIZES))],
            'card_width' => ['required_if:card_size,custom', 'nullable', 'integer', 'min:400', 'max:5000'],
            'card_height' => ['required_if:card_size,custom', 'nullable', 'integer', 'min:400', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $dimensions = $this->resolveDimensions($request, $validated);

        $meetingType = InvitationMeetingType::create([
            'name' => trim($validated['name']),
            'short_code' => isset($validated['short_code']) && trim($validated['short_code']) !== ''
                ? strtoupper(trim($validated['short_code']))
                : null,
            'hero_title' => isset($validated['hero_title']) && trim($validated['hero_title']) !== ''
                ? strtoupper(trim($validated['hero_title']))
                : strtoupper(trim($validated['name'])),
            'requires_chairperson' => $request->boolean('requires_chairperson'),
            'background_template' => $validated['background_template'] ?? InvitationMeetingType::DEFAULT_TEMPLATE,
            'card_size' => $dimensions['card_size'],
            'card_width' => $dimensions['card_width'],
            'card_height' => $dimensions['card_height'],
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
            'background_template' => ['nullable', 'string', Rule::in(array_keys(InvitationMeetingType::TEMPLATES))],
            'card_size' => ['nullable', 'string', Rule::in(array_keys(InvitationMeetingType::CARD_SIZES))],
            'card_width' => ['required_if:card_size,custom', 'nullable', 'integer', 'min:400', 'max:5000'],
            'card_height' => ['required_if:card_size,custom', 'nullable', 'integer', 'min:400', 'max:5000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $dimensions = $request->filled('card_size')
            ? $this->resolveDimensions($request, $validated)
            : [
                'card_size' => $meetingType->card_size ?: InvitationMeetingType::DEFAULT_CARD_SIZE,
                'card_width' => (int) ($meetingType->card_width ?: 1080),
                'card_height' => (int) ($meetingType->card_height ?: 1080),
            ];

        $meetingType->update([
            'name' => trim($validated['name']),
            'short_code' => isset($validated['short_code']) && trim($validated['short_code']) !== ''
                ? strtoupper(trim($validated['short_code']))
                : null,
            'hero_title' => isset($validated['hero_title']) && trim($validated['hero_title']) !== ''
                ? strtoupper(trim($validated['hero_title']))
                : strtoupper(trim($validated['name'])),
            'requires_chairperson' => $request->boolean('requires_chairperson'),
            'background_template' => $validated['background_template'] ?? $meetingType->background_template ?? InvitationMeetingType::DEFAULT_TEMPLATE,
            'card_size' => $dimensions['card_size'],
            'card_width' => $dimensions['card_width'],
            'card_height' => $dimensions['card_height'],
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
