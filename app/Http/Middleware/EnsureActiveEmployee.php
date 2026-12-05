<?php

namespace App\Http\Middleware;

use App\Models\Employee;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveEmployee
{
    public function handle(Request $request, Closure $next): Response
    {
        $employeeDbId = $request->session()->get('employee_session.id');

        if (! $employeeDbId) {
            return $this->denyAccess(
                $request,
                'Please enter your Employee ID to continue.'
            );
        }

        $employee = Employee::find($employeeDbId);

        if (! $employee) {
            $request->session()->forget('employee_session');

            return $this->denyAccess(
                $request,
                'Invalid Employee ID. Please check and try again.'
            );
        }

        if (! $employee->is_active) {
            $request->session()->forget('employee_session');

            return $this->denyAccess(
                $request,
                'Your account is currently deactivated. Please contact the administrator.'
            );
        }

        $request->attributes->set('employee', $employee);

        return $next($request);
    }

    private function denyAccess(Request $request, string $message): Response
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 403);
        }

        return redirect()
            ->route('employee.verify')
            ->withErrors(['employee_id' => $message]);
    }
}
