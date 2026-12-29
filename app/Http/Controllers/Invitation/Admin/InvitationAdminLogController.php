<?php

namespace App\Http\Controllers\Invitation\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Services\SimpleXlsxExporter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class InvitationAdminLogController extends Controller
{
    public static function filteredQuery(Request $request): Builder
    {
        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
            'log_employee_id' => ['nullable', 'string', 'max:64'],
            'action_taken' => ['nullable', 'string', Rule::in(Invitation::ACTIONS)],
            'speaker_search' => ['nullable', 'string', 'max:120'],
        ]);

        $query = Invitation::query();

        if (! empty($validated['date_from'])) {
            $query->where('created_at', '>=', Carbon::parse($validated['date_from'])->startOfDay());
        }

        if (! empty($validated['date_to'])) {
            $query->where('created_at', '<=', Carbon::parse($validated['date_to'])->endOfDay());
        }

        if (! empty($validated['log_employee_id'])) {
            $query->where('employee_id_snapshot', trim($validated['log_employee_id']));
        }

        if (! empty($validated['action_taken'])) {
            $query->where('action_taken', $validated['action_taken']);
        }

        if (! empty($validated['speaker_search'])) {
            $needle = '%'.mb_strtolower(trim($validated['speaker_search'])).'%';
            $query->where(function (Builder $q) use ($needle) {
                $q->whereRaw('LOWER(speaker_name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(venue_name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(event_title) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(meeting_type_name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(chairperson_name) LIKE ?', [$needle]);
            });
        }

        return $query;
    }

    public function export(Request $request, SimpleXlsxExporter $xlsxExporter): BinaryFileResponse
    {
        $logs = self::filteredQuery($request)
            ->orderByDesc('created_at')
            ->get();

        $headers = [
            'Invitation ID',
            'Employee ID',
            'Employee Name',
            'Meeting Type',
            'Event Title',
            'Speaker Name',
            'Speaker Designation',
            'Speaker Topic',
            'Chairperson Name',
            'Chairperson Designation',
            'Venue Name',
            'Venue Address',
            'Event Date',
            'Event Time',
            'Recipient Name',
            'Caption',
            'Action Taken',
            'Created At',
        ];

        $rows = [];
        foreach ($logs as $log) {
            $rows[] = [
                $log->formatted_invitation_id,
                $log->employee_id_snapshot,
                $log->employee_name_snapshot,
                $log->meeting_type_name ?? '-',
                $log->event_title,
                $log->speaker_name,
                $log->speaker_designation ?? '-',
                $log->speaker_topic ?? '-',
                $log->chairperson_name ?? '-',
                $log->chairperson_designation ?? '-',
                $log->venue_name,
                $log->venue_address ?? '-',
                $log->event_date,
                $log->event_time,
                $log->recipient_name ?? '-',
                $log->caption_text,
                $log->action_taken,
                $log->created_at?->format('Y-m-d H:i:s') ?? '',
            ];
        }

        $filename = 'invitation_logs_'.now()->format('Ymd_His').'.xlsx';
        $tmpFile = $xlsxExporter->createTempFile($headers, $rows);

        return response()
            ->download($tmpFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    public function showImage(Invitation $invitation): BinaryFileResponse
    {
        if (! $invitation->image_path || ! Storage::disk('local')->exists($invitation->image_path)) {
            abort(404);
        }

        $ext = strtolower(pathinfo($invitation->image_path, PATHINFO_EXTENSION)) ?: 'png';
        $mime = match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/png',
        };

        return response()->file(Storage::disk('local')->path($invitation->image_path), [
            'Content-Type' => $mime,
        ]);
    }
}
