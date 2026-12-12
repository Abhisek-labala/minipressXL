<?php

namespace App\Http\Controllers\Invitation\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InvitationAdminAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('invitation_admin')->check()) {
            return redirect()->route('invitation.admin.dashboard');
        }

        return view('invitation.admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (! Auth::guard('invitation_admin')->attempt([
            $loginField => $credentials['login'],
            'password' => $credentials['password'],
        ])) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors(['login' => 'Invalid credentials. Please check your email/username and password.']);
        }

        $request->session()->regenerate();
        $request->session()->put('invitation_admin_last_activity', now()->timestamp);

        return redirect()->intended(route('invitation.admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('invitation_admin')->logout();
        $request->session()->forget('invitation_admin_last_activity');
        $request->session()->regenerateToken();

        return redirect()->route('invitation.admin.login');
    }
}
