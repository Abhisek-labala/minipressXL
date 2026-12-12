<?php

namespace App\Http\Middleware;

use App\Models\InvitationEmployee;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveInvitationEmployee
{
    public function handle(Request $request, Closure $next): Response
    {
        $employeeDbId = $request->session()->get('invitation_employee_session.id');

        if (! $employeeDbId) {
            return $this->denyAccess(
                $request,
                'Please enter your Invitation Employee ID to continue.'
            );
        }

        $employee = InvitationEmployee::find($employeeDbId);

        if (! $employee) {
            $request->session()->forget('invitation_employee_session');

            return $this->denyAccess(
                $request,
                'Invalid Employee ID. Please check and try again.'
            );
        }

        if (! $employee->is_active) {
            $request->session()->forget('invitation_employee_session');

            return $this->denyAccess(
                $request,
                'Your invitation portal account is currently deactivated. Please contact the administrator.'
            );
        }

        $request->attributes->set('invitation_employee', $employee);

        return $next($request);
    }

    private function denyAccess(Request $request, string $message): Response
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 403);
        }

        return redirect()
            ->route('invitation.verify')
            ->withErrors(['employee_id' => $message]);
    }
}
