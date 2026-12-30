<?php

namespace App\Http\Controllers\Invitation\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\InvitationEmployee;
use App\Models\InvitationMeetingType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InvitationAdminDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $empSearch = trim((string) $request->query('emp_search', ''));
        $empStatus = (string) $request->query('emp_status', 'all');

        $employeesQuery = InvitationEmployee::query()->orderByDesc('created_at');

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

        $employees = $employeesQuery->get();

        $logs = InvitationAdminLogController::filteredQuery($request)
            ->with(['employee', 'meetingType'])
            ->orderByDesc('created_at')
            ->get();

        $galleryInvitations = Invitation::with(['employee', 'meetingType'])
            ->whereNotNull('image_path')
            ->orderByDesc('created_at')
            ->get();

        $recentInvitations = Invitation::with(['employee', 'meetingType'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();
        $meetingTypes = InvitationMeetingType::orderBy('sort_order')->orderBy('id')->get();

        $activeTab = (string) $request->query('tab', '');
        if (! in_array($activeTab, ['overview', 'employees', 'meeting_types', 'logs', 'gallery'], true)) {
            if ($request->session()->has('meeting_type_success')) {
                $activeTab = 'meeting_types';
            } elseif ($request->session()->has('employee_success') || $request->hasAny(['emp_page', 'emp_search', 'emp_status'])) {
                $activeTab = 'employees';
            } elseif ($request->hasAny(['log_page', 'date_from', 'date_to', 'log_employee_id', 'action_taken', 'speaker_search'])) {
                $activeTab = 'logs';
            } elseif ($request->has('gallery_page')) {
                $activeTab = 'gallery';
            } else {
                $activeTab = 'overview';
            }
        }

        $stats = [
            'total_employees' => InvitationEmployee::count(),
            'active_employees' => InvitationEmployee::where('is_active', true)->count(),
            'total_invitations' => Invitation::count(),
            'stored_images' => Invitation::whereNotNull('image_path')->count(),
            'active_meeting_types' => $meetingTypes->where('is_active', true)->count(),
        ];

        $allEmployees = InvitationEmployee::orderBy('employee_id')->get(['employee_id', 'full_name']);

        return view('invitation.admin.dashboard', [
            'activeTab' => $activeTab,
            'employees' => $employees,
            'allEmployees' => $allEmployees,
            'meetingTypes' => $meetingTypes,
            'backgroundTemplates' => InvitationMeetingType::TEMPLATES,
            'cardSizes' => InvitationMeetingType::CARD_SIZES,
            'logs' => $logs,
            'galleryInvitations' => $galleryInvitations,
            'recentInvitations' => $recentInvitations,
            'stats' => $stats,
            'filters' => [
                'emp_search' => $empSearch,
                'emp_status' => $empStatus,
                'date_from' => (string) $request->query('date_from', ''),
                'date_to' => (string) $request->query('date_to', ''),
                'log_employee_id' => (string) $request->query('log_employee_id', ''),
                'action_taken' => (string) $request->query('action_taken', ''),
                'speaker_search' => (string) $request->query('speaker_search', ''),
            ],
            'actions' => Invitation::ACTIONS,
        ]);
    }
}
