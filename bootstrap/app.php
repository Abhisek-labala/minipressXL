<?php

use App\Http\Middleware\EnsureActiveEmployee;
use App\Http\Middleware\EnsureActiveInvitationEmployee;
use App\Http\Middleware\EnsureAdminInactivityTimeout;
use App\Http\Middleware\EnsureInvitationAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'active.employee' => EnsureActiveEmployee::class,
            'admin.timeout' => EnsureAdminInactivityTimeout::class,
            'active.invitation.employee' => EnsureActiveInvitationEmployee::class,
            'invitation.admin' => EnsureInvitationAdmin::class,
        ]);

        $middleware->redirectGuestsTo('/admin/login');
        $middleware->redirectUsersTo('/admin');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
