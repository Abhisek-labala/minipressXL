@extends('layouts.app')

@section('title', 'Evonile — Invitation Portal')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        }

        @keyframes floatSlow {

            0%,
            100% {
                transform: translate3d(0, 0, 0);
            }

            50% {
                transform: translate3d(0, -10px, 0);
            }
        }

        @keyframes floatOrb {

            0%,
            100% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            50% {
                transform: translate3d(24px, -20px, 0) scale(1.05);
            }
        }

        @keyframes cardEnter3D {
            0% {
                opacity: 0;
                transform: perspective(1200px) rotateX(8deg) translateY(20px) scale(0.97);
            }

            100% {
                opacity: 1;
                transform: perspective(1200px) rotateX(0deg) translateY(0) scale(1);
            }
        }

        .orb-3d-magenta {
            background: radial-gradient(circle at 30% 30%, #ff6ec7, #EC008C 48%, #7a1257 92%);
            box-shadow: 0 28px 70px rgba(236, 0, 140, 0.30);
            animation: floatOrb 10s ease-in-out infinite;
        }

        .orb-3d-navy {
            background: radial-gradient(circle at 30% 30%, #6366f1, #1D1B5A 55%, #0c0b2e 95%);
            box-shadow: 0 28px 70px rgba(29, 27, 90, 0.35);
            animation: floatOrb 12s ease-in-out infinite reverse;
        }

        .mockup-float {
            animation: floatSlow 5.5s ease-in-out infinite;
        }

        .card-3d-stage {
            perspective: 1200px;
        }

        .card-3d {
            transform-style: preserve-3d;
            animation: cardEnter3D 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            box-shadow:
                0 32px 70px -15px rgba(29, 27, 90, 0.28),
                0 18px 36px -12px rgba(236, 0, 140, 0.16),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }
    </style>
@endpush

@section('content')
    <div
        class="relative min-h-screen overflow-hidden flex flex-col bg-gradient-to-br from-[#f5f6fc] via-white to-[#fdf2f8]">
        {{-- Ambient 3D Orbs --}}
        <div class="pointer-events-none absolute -top-24 -right-20 w-80 h-80 rounded-full orb-3d-magenta opacity-20"></div>
        <div class="pointer-events-none absolute top-1/2 -left-24 w-72 h-72 rounded-full orb-3d-navy opacity-15"></div>

        {{-- Top Navigation Bar --}}
        <header class="relative z-20 bg-white/85 backdrop-blur-md border-b border-slate-200/80 sticky top-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
                <a href="{{ route('invitation.verify') }}" class="flex items-center">
                    <img src="{{ asset('images/evonil_logo.png') }}" alt="Evonile"
                        class="h-14 sm:h-16 w-auto object-contain">
                </a>

                <nav class="flex items-center gap-3">
                    <a href="{{ route('employee.verify') }}"
                        class="rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold px-3.5 py-2 text-xs sm:text-sm transition">
                        Poster Portal
                    </a>
                    <a href="{{ route('invitation.admin.login') }}"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-semibold px-4 py-2 text-xs sm:text-sm shadow-sm transition">
                        Invitation Admin
                    </a>
                </nav>
            </div>
        </header>

        {{-- Hero Split Section --}}
        <main class="relative z-10 flex-1 flex items-center">
            <section
                class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Left: Story & Card Preview --}}
                <div class="lg:col-span-7 space-y-6">
                    <div
                        class="inline-flex items-center gap-2 rounded-full bg-[#fdf2f8] border border-[#EC008C]/25 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-[#EC008C]">
                        <span class="w-2 h-2 rounded-full bg-[#EC008C]"></span>
                        Speaker &amp; Venue Invitation Portal
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#1D1B5A] tracking-tight leading-[1.12]">
                        Design Speaker
                        <span class="bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] bg-clip-text text-transparent">Invitation
                            Cards</span>
                        &amp; Captions Instantly.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 max-w-2xl leading-relaxed">
                        Create branded CME &amp; symposium invitations with speaker spotlight, venue &amp; schedule details,
                        high-resolution PNG card export, and ready-to-paste captions.
                    </p>

                </div>

                {{-- Right: Login Card --}}
                <div class="lg:col-span-5 card-3d-stage">
                    <div
                        class="card-3d bg-white/95 backdrop-blur-xl rounded-3xl border border-white/80 p-6 sm:p-8 max-w-md mx-auto w-full">
                        <div class="mb-6">
                            <div class="flex items-center justify-between gap-3">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#1D1B5A]/10 text-[#1D1B5A]">
                                    Employee Sign In
                                </span>
                                <img src="{{ asset('images/evonil_logo.png') }}" alt="Evonile"
                                    class="h-12 w-auto object-contain">
                            </div>
                            <h2 class="mt-3 text-2xl font-extrabold text-[#1D1B5A] tracking-tight">Enter Invitation Panel
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">Verify your Invitation Employee ID to start creating
                                cards.</p>
                        </div>

                        @if ($errors->any())
                            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('invitation.verify.submit') }}" class="space-y-5">
                            @csrf
                            <div>
                                <label for="employee_id"
                                    class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                    Invitation Employee ID
                                </label>
                                <input type="text" id="employee_id" name="employee_id" value="{{ old('employee_id') }}"
                                    placeholder="e.g. INV-EMP-001" required autofocus
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-900 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#EC008C]/30 active:translate-y-0 text-white font-bold py-3.5 px-4 text-sm shadow-md shadow-[#1D1B5A]/20 transition duration-200 cursor-pointer">
                                Verify &amp; Open Invitation Studio &rarr;
                            </button>
                        </form>

                        <div
                            class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>Administrator access?</span>
                            <a href="{{ route('invitation.admin.login') }}"
                                class="font-bold text-[#EC008C] hover:underline">
                                Invitation Admin Login &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        {{-- Footer --}}
        <footer class="bg-[#1D1B5A] text-slate-300 py-5 text-xs">
            <div
                class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span></span>
                <span>Designed and Developed by <a href="https://nltechsolutions.in/" target="_blank"
                        rel="noopener noreferrer"
                        class="font-bold text-white hover:text-[#EC008C] underline-offset-2 transition">NL Tech
                        Solutions</a></span>
            </div>
        </footer>
    </div>
@endsection