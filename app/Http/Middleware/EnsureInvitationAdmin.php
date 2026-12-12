<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureInvitationAdmin
{
    private const TIMEOUT_SECONDS = 1800; // 30 minutes

    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('invitation_admin');

        if (! $guard->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('invitation.admin.login');
        }

        $lastActivity = $request->session()->get('invitation_admin_last_activity');

        if ($lastActivity !== null && (now()->timestamp - (int) $lastActivity) > self::TIMEOUT_SECONDS) {
            $guard->logout();
            $request->session()->forget('invitation_admin_last_activity');
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Session expired due to 30 minutes of inactivity.',
                ], 401);
            }

            return redirect()
                ->route('invitation.admin.login')
                ->withErrors([
                    'login' => 'Your session has expired after 30 minutes of inactivity. Please log in again.',
                ]);
        }

        $request->session()->put('invitation_admin_last_activity', now()->timestamp);

        return $next($request);
    }
}
