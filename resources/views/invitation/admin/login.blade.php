@extends('layouts.app')

@section('title', 'Invitation Admin Login — Invitation Studio')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
    }
    @keyframes floatOrbA {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(30px, -28px, 0) scale(1.06); }
    }
    @keyframes floatOrbB {
        0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
        50% { transform: translate3d(-26px, 24px, 0) scale(0.95); }
    }
    @keyframes cardEnter3D {
        0% { opacity: 0; transform: perspective(1200px) rotateX(10deg) translateY(24px) scale(0.96); }
        100% { opacity: 1; transform: perspective(1200px) rotateX(0deg) translateY(0) scale(1); }
    }
    .orb-3d-a {
        background: radial-gradient(circle at 30% 30%, #ff5ec4, #EC008C 45%, #5b0e4b 90%);
        box-shadow: 0 30px 80px rgba(236, 0, 140, 0.45), inset -12px -16px 30px rgba(0, 0, 0, 0.35);
        animation: floatOrbA 9s ease-in-out infinite;
    }
    .orb-3d-b {
        background: radial-gradient(circle at 30% 30%, #6366f1, #1D1B5A 55%, #090822 95%);
        box-shadow: 0 30px 80px rgba(29, 27, 90, 0.65), inset -14px -18px 34px rgba(0, 0, 0, 0.45);
        animation: floatOrbB 11s ease-in-out infinite;
    }
    .card-3d-stage { perspective: 1200px; }
    .card-3d {
        transform-style: preserve-3d;
        animation: cardEnter3D 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        box-shadow:
            0 32px 70px -15px rgba(9, 8, 34, 0.65),
            0 18px 36px -12px rgba(236, 0, 140, 0.28),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }
</style>
@endpush

@section('content')
<div class="relative min-h-screen overflow-hidden flex flex-col justify-center items-center px-4 py-10 bg-gradient-to-br from-[#0e0c2b] via-[#1D1B5A] to-[#2b1055]">
    {{-- Animated 3D Floating Spheres --}}
    <div class="pointer-events-none absolute -top-20 -left-16 w-72 h-72 rounded-full orb-3d-b opacity-80"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-16 w-80 h-80 rounded-full orb-3d-a opacity-75"></div>
    <div class="pointer-events-none absolute top-1/4 right-1/5 w-20 h-20 rounded-full orb-3d-a opacity-50 blur-[1px]"></div>

    <div class="card-3d-stage relative z-10 w-full max-w-md">
        <div class="card-3d bg-white/95 backdrop-blur-xl rounded-3xl border border-white/60 p-6 sm:p-8">
            <div class="text-center mb-6">
                <div class="mx-auto w-14 h-14 rounded-2xl bg-gradient-to-br from-[#1D1B5A] to-[#EC008C] flex items-center justify-center text-white shadow-lg shadow-[#EC008C]/25 mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <span class="inline-flex items-center px-3 py-0.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-pink-50 text-[#EC008C]">
                    Invitation Admin
                </span>
                <h1 class="mt-2 text-2xl font-extrabold text-[#1D1B5A] tracking-tight">Administrator Login</h1>
                <p class="text-sm text-slate-500 mt-1">Manage invitation employees, speaker logs, and card gallery.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('invitation.admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="login" class="block text-sm font-semibold text-slate-700 mb-1.5">Email or Username</label>
                    <input
                        id="login"
                        name="login"
                        type="text"
                        value="{{ old('login') }}"
                        required
                        autofocus
                        placeholder="invadmin@doctorretail.local"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-xs focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 focus:outline-none transition"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Password</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-xs focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 focus:outline-none transition"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#EC008C]/30 active:translate-y-0 text-white font-semibold py-3 px-4 text-sm shadow-md shadow-[#1D1B5A]/25 transition duration-200 cursor-pointer"
                >
                    Sign In to Invitation Admin
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                <a href="{{ route('invitation.verify') }}" class="font-semibold text-[#1D1B5A] hover:text-[#EC008C] transition">
                    &larr; Employee Login
                </a>
                <a href="{{ route('admin.login') }}" class="font-semibold text-slate-400 hover:text-slate-600 transition">
                    Main Admin
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
