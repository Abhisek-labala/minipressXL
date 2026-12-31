<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BrandLogo;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class EmployeePortalController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('employee_session.id')) {
            $employee = Employee::find($request->session()->get('employee_session.id'));
            if ($employee && $employee->is_active) {
                return redirect()->route('employee.generate');
            }
            $request->session()->forget('employee_session');
        }

        $brandLogos = BrandLogo::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('employee.verify', [
            'brandLogos' => $brandLogos,
        ]);
    }

    public function showBrandLogo(BrandLogo $brandLogo): BinaryFileResponse
    {
        if (! str_starts_with($brandLogo->image_path, 'brand_logos/') || ! Storage::disk('local')->exists($brandLogo->image_path)) {
            abort(404);
        }

        $fullPath = Storage::disk('local')->path($brandLogo->image_path);
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $mimeType = $ext === 'svg'
            ? 'image/svg+xml'
            : (Storage::disk('local')->mimeType($brandLogo->image_path) ?: 'application/octet-stream');

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'string', 'max:64'],
        ]);

        $needle = mb_strtolower(trim($validated['employee_id']));
        $employee = Employee::whereRaw('LOWER(employee_id) = ?', [$needle])->first();

        if (! $employee) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' => 'Invalid Employee ID. Please check and try again.',
                ]);
        }

        if (! $employee->is_active) {
            return back()
                ->withInput()
                ->withErrors([
                    'employee_id' => 'Your account is currently deactivated. Please contact the administrator.',
                ]);
        }

        $request->session()->put('employee_session', [
            'id' => $employee->id,
            'employee_id' => $employee->employee_id,
            'full_name' => $employee->full_name,
        ]);

        return redirect()->route('employee.generate');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('employee_session');

        return redirect()->route('employee.verify');
    }

    public function generate(Request $request): View
    {
        /** @var Employee $employee */
        $employee = $request->attributes->get('employee');

        $activeTab = (string) $request->query('tab', '');
        if (! in_array($activeTab, ['create', 'posters', 'history'], true)) {
            if ($request->has('posters_page')) {
                $activeTab = 'posters';
            } elseif ($request->has('history_page')) {
                $activeTab = 'history';
            } else {
                $activeTab = 'create';
            }
        }

        $myPosters = ActivityLog::where('employee_ref_id', $employee->id)
            ->whereNotNull('image_path')
            ->orderByDesc('created_at')
            ->paginate(12, ['*'], 'posters_page')
            ->withQueryString();

        $myLogs = ActivityLog::where('employee_ref_id', $employee->id)
            ->orderByDesc('created_at')
            ->get();

        $myStats = [
            'total_logs' => ActivityLog::where('employee_ref_id', $employee->id)->count(),
            'stored_posters' => ActivityLog::where('employee_ref_id', $employee->id)->whereNotNull('image_path')->count(),
        ];

        $brandLogos = BrandLogo::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $defaultBrandLogo = $brandLogos->first(fn (BrandLogo $b) => str_contains(mb_strtolower($b->name), 'minipress'))
            ?? $brandLogos->first();

        $brandLogoCatalog = $brandLogos->map(fn (BrandLogo $b) => [
            'id' => $b->id,
            'name' => $b->name,
            'image_url' => $b->image_url,
        ])->values();

        return view('employee.generate', [
            'employee' => $employee,
            'activeTab' => $activeTab,
            'myPosters' => $myPosters,
            'myLogs' => $myLogs,
            'myStats' => $myStats,
            'brandLogos' => $brandLogos,
            'defaultBrandId' => $defaultBrandLogo?->id,
            'brandLogoCatalog' => $brandLogoCatalog,
        ]);
    }

    public function showMyImage(Request $request, ActivityLog $activityLog): BinaryFileResponse
    {
        /** @var Employee $employee */
        $employee = $request->attributes->get('employee');

        if ((int) $activityLog->employee_ref_id !== (int) $employee->id) {
            abort(403);
        }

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

    public function logActivity(Request $request): JsonResponse
    {
        /** @var Employee $employee */
        $employee = $request->attributes->get('employee');

        $validated = $request->validate([
            'doctor_name' => ['required', 'string', 'min:2', 'max:100', 'regex:/[a-zA-Z]/'],
            'doctor_qualification' => ['required', 'string', 'min:2', 'max:120'],
            'clinic_name' => ['nullable', 'string', 'min:2', 'max:120'],
            'clinic_contact' => ['nullable', 'string', 'min:5', 'max:300'],
            'doctor_pincode' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
            'pharmacy_name' => ['required', 'string', 'min:2', 'max:255'],
            'pharmacies' => ['required', 'array', 'min:4', 'max:6'],
            'pharmacies.*.name' => ['required', 'string', 'min:2', 'max:120'],
            'pharmacies.*.address' => ['required', 'string', 'min:5', 'max:300'],
            'pharmacies.*.pincode' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
            'pharmacies.*.phone' => ['nullable', 'string', 'regex:/^[+]?[0-9\s\-()]{7,18}$/'],
            'org_name' => ['nullable', 'string', 'max:120'],
            'action_taken' => ['required', 'string', Rule::in(ActivityLog::ACTIONS)],
            'image_data' => ['nullable', 'string', 'max:10485760'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ], [
            'doctor_name.regex' => 'Doctor Name must contain letters.',
            'doctor_qualification.required' => 'Qualification / Specialization is required.',
            'doctor_pincode.required' => 'Doctor Pincode is required.',
            'doctor_pincode.regex' => 'Doctor Pincode must be a valid 6-digit pincode.',
            'pharmacies.required' => 'Please add between 4 and 6 pharmacies.',
            'pharmacies.min' => 'At least 4 pharmacies are required.',
            'pharmacies.max' => 'A maximum of 6 pharmacies are allowed.',
            'pharmacies.*.pincode.required' => 'Pharmacy Pincode is required.',
            'pharmacies.*.pincode.regex' => 'Pharmacy Pincode must be a valid 6-digit pincode.',
            'pharmacies.*.phone.regex' => 'Pharmacy Contact Number must be a valid 7–18 digit phone number.',
        ]);

        $imagePath = null;
        if (! empty($validated['image_data']) && preg_match('/^data:image\/(png|webp|jpeg);base64,(.+)$/', $validated['image_data'], $matches)) {
            $binary = base64_decode($matches[2], true);
            if ($binary !== false) {
                $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
                $storedBinary = $binary;

                if (function_exists('imagecreatefromstring')) {
                    $gdImage = @imagecreatefromstring($binary);
                    if ($gdImage !== false) {
                        ob_start();
                        if (function_exists('imagewebp') && imagewebp($gdImage, null, 80)) {
                            $compressed = ob_get_clean();
                            if ($compressed !== false && $compressed !== '') {
                                $storedBinary = $compressed;
                                $ext = 'webp';
                            }
                        } elseif (function_exists('imagejpeg') && imagejpeg($gdImage, null, 82)) {
                            $compressed = ob_get_clean();
                            if ($compressed !== false && $compressed !== '') {
                                $storedBinary = $compressed;
                                $ext = 'jpg';
                            }
                        } else {
                            ob_end_clean();
                        }
                        imagedestroy($gdImage);
                    }
                }

                $relativePath = 'generated_posters/'.now()->format('Y-m-d').'/'.Str::uuid().'.'.$ext;
                Storage::disk('local')->put($relativePath, $storedBinary);
                $imagePath = $relativePath;
            }
        } elseif (! empty($validated['image_path']) && str_starts_with($validated['image_path'], 'generated_posters/') && Storage::disk('local')->exists($validated['image_path'])) {
            $imagePath = $validated['image_path'];
        }

        $log = ActivityLog::create([
            'employee_ref_id' => $employee->id,
            'employee_id_snapshot' => $employee->employee_id,
            'employee_name_snapshot' => $employee->full_name,
            'doctor_name' => trim($validated['doctor_name']),
            'doctor_qualification' => trim($validated['doctor_qualification']),
            'clinic_name' => isset($validated['clinic_name']) ? trim($validated['clinic_name']) : null,
            'clinic_contact' => isset($validated['clinic_contact']) ? trim($validated['clinic_contact']) : null,
            'doctor_pincode' => trim($validated['doctor_pincode']),
            'pharmacy_name' => trim($validated['pharmacy_name']),
            'pharmacies_details' => $validated['pharmacies'] ?? null,
            'org_name' => isset($validated['org_name']) ? trim($validated['org_name']) : null,
            'action_taken' => $validated['action_taken'],
            'image_path' => $imagePath,
            'created_at' => now(),
        ]);

        return response()->json([
            'ok' => true,
            'log_id' => $log->formatted_log_id,
            'image_path' => $imagePath,
        ], 201);
    }
}
