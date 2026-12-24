<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\BrandLogo;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $empSearch = trim((string) $request->query('emp_search', ''));
        $empStatus = (string) $request->query('emp_status', 'all');

        $employeesQuery = Employee::query()->orderByDesc('created_at');

        if ($empSearch !== '') {
            $needle = '%'.mb_strtolower($empSearch).'%';
            $employeesQuery->where(function (Builder $q) use ($needle) {
                $q->whereRaw('LOWER(employee_id) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(full_name) LIKE ?', [$needle]);
            });
        }

        if ($empStatus === 'active') {
            $employeesQuery->where('is_active', true);
        } elseif ($empStatus === 'inactive') {
            $employeesQuery->where('is_active', false);
        }

        $employees = $employeesQuery->paginate(10, ['*'], 'emp_page')->withQueryString();

        $logs = AdminActivityLogController::filteredQuery($request)
            ->orderByDesc('created_at')
            ->paginate(15, ['*'], 'log_page')
            ->withQueryString();

        $galleryLogs = ActivityLog::whereNotNull('image_path')
            ->orderByDesc('created_at')
            ->paginate(12, ['*'], 'gallery_page')
            ->withQueryString();

        $recentLogs = ActivityLog::orderByDesc('created_at')->limit(5)->get();

        $activeTab = (string) $request->query('tab', '');
        if (! in_array($activeTab, ['overview', 'employees', 'logs', 'gallery', 'brands'], true)) {
            if ($request->session()->has('employee_success') || $request->hasAny(['emp_page', 'emp_search', 'emp_status'])) {
                $activeTab = 'employees';
            } elseif ($request->session()->has('brand_logo_success')) {
                $activeTab = 'brands';
            } elseif ($request->hasAny(['log_page', 'date_from', 'date_to', 'log_employee_id', 'action_taken'])) {
                $activeTab = 'logs';
            } elseif ($request->has('gallery_page')) {
                $activeTab = 'gallery';
            } else {
                $activeTab = 'overview';
            }
        }

        $stats = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('is_active', true)->count(),
            'total_logs' => ActivityLog::count(),
            'stored_images' => ActivityLog::whereNotNull('image_path')->count(),
            'total_brand_logos' => BrandLogo::count(),
        ];

        $allEmployees = Employee::orderBy('employee_id')->get(['employee_id', 'full_name']);
        $brandLogos = BrandLogo::orderBy('sort_order')->orderByDesc('created_at')->get();

        return view('admin.dashboard', [
            'activeTab' => $activeTab,
            'employees' => $employees,
            'allEmployees' => $allEmployees,
            'brandLogos' => $brandLogos,
            'logs' => $logs,
            'galleryLogs' => $galleryLogs,
            'recentLogs' => $recentLogs,
            'stats' => $stats,
            'filters' => [
                'emp_search' => $empSearch,
                'emp_status' => $empStatus,
                'date_from' => (string) $request->query('date_from', ''),
                'date_to' => (string) $request->query('date_to', ''),
                'log_employee_id' => (string) $request->query('log_employee_id', ''),
                'action_taken' => (string) $request->query('action_taken', ''),
            ],
            'actions' => ActivityLog::ACTIONS,
        ]);
    }
}
