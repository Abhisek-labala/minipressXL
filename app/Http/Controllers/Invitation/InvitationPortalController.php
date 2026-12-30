<?php

namespace App\Http\Controllers\Invitation;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationEmployee;
use App\Models\InvitationMeetingType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class InvitationPortalController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('invitation_employee_session.id')) {
            $employee = InvitationEmployee::find($request->session()->get('invitation_employee_session.id'));
            if ($employee && $employee->is_active) {
                return redirect()->route('invitation.panel');
            }
            $request->session()->forget('invitation_employee_session');
        }

        return view('invitation.verify');
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'string', 'max:64'],
        ]);

        $needle = mb_strtolower(trim($validated['employee_id']));
        $employee = InvitationEmployee::whereRaw('LOWER(employee_id) = ?', [$needle])->first();

        if (! $employee) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' => 'Invalid Invitation Employee ID. Please check and try again.',
                ]);
        }

        if (! $employee->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' => 'Your invitation portal account is currently deactivated. Please contact the administrator.',
                ]);
        }

        $request->session()->put('invitation_employee_session', [
            'id' => $employee->id,
            'employee_id' => $employee->employee_id,
            'full_name' => $employee->full_name,
        ]);

        return redirect()->route('invitation.panel');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('invitation_employee_session');

        return redirect()->route('invitation.verify');
    }

    public function panel(Request $request): View
    {
        /** @var InvitationEmployee $employee */
        $employee = $request->attributes->get('invitation_employee');

        $activeTab = (string) $request->query('tab', '');
        if (! in_array($activeTab, ['create', 'cards', 'history'], true)) {
            if ($request->has('cards_page')) {
                $activeTab = 'cards';
            } elseif ($request->has('history_page')) {
                $activeTab = 'history';
            } else {
                $activeTab = 'create';
            }
        }

        $myCards = Invitation::with('meetingType')
            ->where('employee_ref_id', $employee->id)
            ->whereNotNull('image_path')
            ->orderByDesc('created_at')
            ->paginate(12, ['*'], 'cards_page')
            ->withQueryString();

        $myInvitations = Invitation::with('meetingType')
            ->where('employee_ref_id', $employee->id)
            ->orderByDesc('created_at')
            ->get();

        $myStats = [
            'total_invitations' => Invitation::where('employee_ref_id', $employee->id)->count(),
            'stored_cards' => Invitation::where('employee_ref_id', $employee->id)->whereNotNull('image_path')->count(),
        ];

        $meetingTypes = InvitationMeetingType::active()->get();

        return view('invitation.panel', [
            'employee' => $employee,
            'activeTab' => $activeTab,
            'myCards' => $myCards,
            'myInvitations' => $myInvitations,
            'myStats' => $myStats,
            'meetingTypes' => $meetingTypes,
        ]);
    }

    public function showMyImage(Request $request, Invitation $invitation): BinaryFileResponse
    {
        /** @var InvitationEmployee $employee */
        $employee = $request->attributes->get('invitation_employee');

        if ((int) $invitation->employee_ref_id !== (int) $employee->id) {
            abort(403);
        }

        if (! $invitation->image_path || ! Storage::disk('local')->exists($invitation->image_path)) {
            abort(404);
        }

        $fullPath = Storage::disk('local')->path($invitation->image_path);
        $ext = strtolower(pathinfo($invitation->image_path, PATHINFO_EXTENSION)) ?: 'png';
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        if ($request->boolean('download')) {
            return response()->download($fullPath, "{$invitation->formatted_invitation_id}.{$ext}", [
                'Content-Type' => $mime,
            ]);
        }

        return response()->file($fullPath, [
            'Content-Type' => $mime,
        ]);
    }

    public function storeInvitation(Request $request): JsonResponse
    {
        /** @var InvitationEmployee $employee */
        $employee = $request->attributes->get('invitation_employee');

        $validated = $request->validate([
            'meeting_type_id' => ['nullable', 'integer', 'exists:invitation_meeting_types,id'],
            'meeting_type_name' => ['nullable', 'string', 'max:120'],
            'event_title' => ['required', 'string', 'min:2', 'max:150'],
            'speaker_name' => ['required', 'string', 'min:2', 'max:120'],
            'speaker_designation' => ['nullable', 'string', 'max:150'],
            'speaker_topic' => ['nullable', 'string', 'max:200'],
            'chairperson_name' => ['nullable', 'string', 'max:120'],
            'chairperson_designation' => ['nullable', 'string', 'max:150'],
            'venue_name' => ['required', 'string', 'min:2', 'max:150'],
            'venue_address' => ['nullable', 'string', 'max:255'],
            'event_date' => ['required', 'string', 'min:2', 'max:60'],
            'event_time' => ['required', 'string', 'min:2', 'max:60'],
            'recipient_name' => ['nullable', 'string', 'max:120'],
            'caption_text' => ['required', 'string', 'min:5', 'max:3000'],
            'action_taken' => ['required', 'string', Rule::in(Invitation::ACTIONS)],
            'image_data' => ['nullable', 'string', 'max:2097152'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ]);

        $meetingType = ! empty($validated['meeting_type_id'])
            ? InvitationMeetingType::find($validated['meeting_type_id'])
            : null;

        $imagePath = null;
        if (! empty($validated['image_data']) && preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/', $validated['image_data'], $matches)) {
            $binary = base64_decode($matches[2], true);
            if ($binary !== false) {
                $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                $relativePath = 'invitations/'.now()->format('Y-m-d').'/'.Str::uuid().'.'.$ext;
                Storage::disk('local')->put($relativePath, $binary);
                $imagePath = $relativePath;
            }
        } elseif (! empty($validated['image_path']) && str_starts_with($validated['image_path'], 'invitations/') && Storage::disk('local')->exists($validated['image_path'])) {
            $imagePath = $validated['image_path'];
        }

        $invitation = Invitation::create([
            'employee_ref_id' => $employee->id,
            'employee_id_snapshot' => $employee->employee_id,
            'employee_name_snapshot' => $employee->full_name,
            'meeting_type_id' => $meetingType?->id,
            'meeting_type_name' => $meetingType?->name ?? (isset($validated['meeting_type_name']) && trim($validated['meeting_type_name']) !== '' ? trim($validated['meeting_type_name']) : null),
            'background_template' => $meetingType?->background_template ?? InvitationMeetingType::DEFAULT_TEMPLATE,
            'card_size' => $meetingType?->card_size ?? InvitationMeetingType::DEFAULT_CARD_SIZE,
            'card_width' => $meetingType?->card_width ?? 1080,
            'card_height' => $meetingType?->card_height ?? 1080,
            'event_title' => trim($validated['event_title']),
            'speaker_name' => trim($validated['speaker_name']),
            'speaker_designation' => isset($validated['speaker_designation']) && trim($validated['speaker_designation']) !== '' ? trim($validated['speaker_designation']) : null,
            'speaker_topic' => isset($validated['speaker_topic']) && trim($validated['speaker_topic']) !== '' ? trim($validated['speaker_topic']) : null,
            'chairperson_name' => isset($validated['chairperson_name']) && trim($validated['chairperson_name']) !== '' ? trim($validated['chairperson_name']) : null,
            'chairperson_designation' => isset($validated['chairperson_designation']) && trim($validated['chairperson_designation']) !== '' ? trim($validated['chairperson_designation']) : null,
            'venue_name' => trim($validated['venue_name']),
            'venue_address' => isset($validated['venue_address']) && trim($validated['venue_address']) !== '' ? trim($validated['venue_address']) : null,
            'event_date' => trim($validated['event_date']),
            'event_time' => trim($validated['event_time']),
            'recipient_name' => isset($validated['recipient_name']) && trim($validated['recipient_name']) !== '' ? trim($validated['recipient_name']) : null,
            'caption_text' => trim($validated['caption_text']),
            'action_taken' => $validated['action_taken'],
            'image_path' => $imagePath,
            'created_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'invitation_id' => $invitation->formatted_invitation_id,
            'image_path' => $imagePath,
        ], 201);
    }
}
