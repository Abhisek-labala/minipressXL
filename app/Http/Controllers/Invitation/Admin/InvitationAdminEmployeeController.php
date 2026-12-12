<?php

namespace App\Http\Controllers\Invitation\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvitationEmployee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InvitationAdminEmployeeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'string', 'max:64', 'unique:invitation_employees,employee_id'],
            'full_name' => ['required', 'string', 'max:120'],
            'email_or_phone' => ['nullable', 'string', 'max:120'],
            'region' => ['nullable', 'string', 'max:120'],
        ]);

        InvitationEmployee::create([
            'employee_id' => strtoupper(trim($validated['employee_id'])),
            'full_name' => trim($validated['full_name']),
            'email_or_phone' => isset($validated['email_or_phone']) ? trim($validated['email_or_phone']) : null,
            'region' => isset($validated['region']) ? trim($validated['region']) : null,
            'is_active' => true,
        ]);

        return redirect()
            ->route('invitation.admin.dashboard', ['tab' => 'employees'])
            ->with('employee_success', 'Invitation employee added successfully.');
    }

    public function toggleStatus(InvitationEmployee $employee): RedirectResponse
    {
        $employee->update([
            'is_active' => ! $employee->is_active,
        ]);

        $statusLabel = $employee->is_active ? 'activated' : 'deactivated';

        return redirect()
            ->route('invitation.admin.dashboard', ['tab' => 'employees'])
            ->with('employee_success', "Employee {$employee->employee_id} has been {$statusLabel}.");
    }
}
