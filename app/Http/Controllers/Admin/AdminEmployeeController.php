<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminEmployeeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'string', 'max:64', 'unique:employees,employee_id'],
            'full_name' => ['required', 'string', 'max:150'],
            'email_or_phone' => ['nullable', 'string', 'max:150'],
            'region' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Employee::create([
            'employee_id' => trim($validated['employee_id']),
            'full_name' => trim($validated['full_name']),
            'email_or_phone' => isset($validated['email_or_phone']) ? trim($validated['email_or_phone']) : null,
            'region' => isset($validated['region']) ? trim($validated['region']) : null,
            'is_active' => $request->has('is_active') ? (bool) $request->input('is_active') : true,
        ]);

        return back()->with('employee_success', 'Employee account created successfully.');
    }

    public function toggleStatus(Employee $employee): RedirectResponse
    {
        $employee->is_active = ! $employee->is_active;
        $employee->save();

        $statusLabel = $employee->is_active ? 'activated' : 'deactivated';

        return back()->with(
            'employee_success',
            "Employee {$employee->employee_id} ({$employee->full_name}) has been {$statusLabel}."
        );
    }
}
