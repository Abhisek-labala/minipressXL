<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\SimpleXlsxExporter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminActivityLogController extends Controller
{
    public static function filteredQuery(Request $request): Builder
    {
        $query = ActivityLog::query();

        $dateFrom = trim((string) $request->query('date_from', ''));
        $dateTo = trim((string) $request->query('date_to', ''));
        $employeeId = trim((string) $request->query('log_employee_id', ''));
        $actionTaken = trim((string) $request->query('action_taken', ''));

        if ($dateFrom !== '') {
            $query->where('created_at', '>=', Carbon::parse($dateFrom)->startOfDay());
        }

        if ($dateTo !== '') {
            $query->where('created_at', '<=', Carbon::parse($dateTo)->endOfDay());
        }

        if ($employeeId !== '') {
            $needle = '%'.mb_strtolower($employeeId).'%';
            $query->whereRaw('LOWER(employee_id_snapshot) LIKE ?', [$needle]);
        }

        if ($actionTaken !== '' && in_array($actionTaken, ActivityLog::ACTIONS, true)) {
            $query->where('action_taken', $actionTaken);
        }

        return $query;
    }

    public function export(Request $request, SimpleXlsxExporter $xlsxExporter): StreamedResponse|BinaryFileResponse
    {
        $format = strtolower((string) $request->query('format', 'csv'));
        $logs = self::filteredQuery($request)->orderByDesc('created_at')->get();

        $headers = [
            'Log ID',
            'Employee ID',
            'Employee Name',
            'Doctor Name',
            'Qualification',
            'Clinic Name',
            'Clinic Address & Phone',
            'Doctor Pincode',
            'Pharmacy Details',
            'Organization',
            'Action Taken',
            'Timestamp',
        ];

        $rows = $logs->map(function (ActivityLog $log): array {
            $pharmacyText = $log->pharmacy_name;
            if (is_array($log->pharmacies_details) && count($log->pharmacies_details) > 0) {
                $pharmacyText = collect($log->pharmacies_details)->map(function ($ph, $idx) {
                    $parts = array_filter([
                        ($idx + 1).'. '.($ph['name'] ?? ''),
                        $ph['address'] ?? '',
                        ! empty($ph['pincode']) ? 'PIN: '.$ph['pincode'] : '',
                        ! empty($ph['phone']) ? 'Ph: '.$ph['phone'] : '',
                    ]);

                    return implode(' | ', $parts);
                })->implode(' ; ');
            }

            return [
                $log->formatted_log_id,
                $log->employee_id_snapshot,
                $log->employee_name_snapshot,
                $log->doctor_name,
                $log->doctor_qualification ?? '',
                $log->clinic_name ?? '',
                $log->clinic_contact ?? '',
                $log->doctor_pincode ?? '',
                $pharmacyText,
                $log->org_name ?? '',
                $log->action_taken,
                $log->created_at?->timezone('Asia/Kolkata')->format('Y-m-d H:i:s').' IST',
            ];
        })->all();

        $timestamp = now()->format('Ymd_His');

        if ($format === 'xlsx') {
            $tmpFile = $xlsxExporter->createTempFile($headers, $rows);

            return response()
                ->download($tmpFile, "activity_report_{$timestamp}.xlsx", [
                    'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                ])
                ->deleteFileAfterSend(true);
        }

        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, "activity_report_{$timestamp}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function showImage(Request $request, ActivityLog $activityLog): BinaryFileResponse
    {
        if (! $activityLog->image_path || ! Storage::disk('local')->exists($activityLog->image_path)) {
            abort(404);
        }

        $fullPath = Storage::disk('local')->path($activityLog->image_path);
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) ?: 'png';
        $mimeType = match ($ext) {
            'webp' => 'image/webp',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'image/png',
        };

        if ($request->boolean('download')) {
            return response()->download($fullPath, "{$activityLog->formatted_log_id}.{$ext}", [
                'Content-Type' => $mimeType,
            ]);
        }

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
        ]);
    }
}
