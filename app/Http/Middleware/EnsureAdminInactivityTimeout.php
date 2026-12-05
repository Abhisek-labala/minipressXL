<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminInactivityTimeout
{
    private const TIMEOUT_SECONDS = 1800; // 30 minutes

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lastActivity = $request->session()->get('admin_last_activity');

            if ($lastActivity !== null && (now()->timestamp - (int) $lastActivity) > self::TIMEOUT_SECONDS) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Session expired due to 30 minutes of inactivity.',
                    ], 401);
                }

                return redirect()
                    ->route('admin.login')
                    ->withErrors([
                        'login' => 'Your session has expired after 30 minutes of inactivity. Please log in again.',
                    ]);
            }

            $request->session()->put('admin_last_activity', now()->timestamp);
        }

        return $next($request);
    }
}
