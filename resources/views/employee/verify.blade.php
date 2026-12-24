@extends('layouts.app')

@section('title', 'Evonile — Availability Poster Studio')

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
                transform: translate3d(0, -12px, 0);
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

        .packshot-float {
            animation: floatSlow 5.5s ease-in-out infinite;
        }

        .card-3d-stage {
            perspective: 1200px;
        }

        .card-3d {
            transform-style: preserve-3d;
            animation: cardEnter3D 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            transition: transform 0.18s ease-out;
            box-shadow:
                0 32px 70px -15px rgba(29, 27, 90, 0.32),
                0 18px 36px -12px rgba(236, 0, 140, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.95);
        }
    </style>
@endpush

@section('content')
    <div id="emp-login-scene"
        class="relative min-h-screen overflow-hidden flex flex-col bg-gradient-to-br from-[#f5f6fc] via-white to-[#fdf2f8]">
        {{-- Ambient 3D Orbs --}}
        <div class="pointer-events-none absolute -top-24 -right-20 w-80 h-80 rounded-full orb-3d-magenta opacity-20"></div>
        <div class="pointer-events-none absolute top-1/2 -left-24 w-72 h-72 rounded-full orb-3d-navy opacity-15"></div>

        {{-- Top Navigation Bar --}}
        <header class="relative z-20 bg-white/85 backdrop-blur-md border-b border-slate-200/80 sticky top-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-18 py-2.5 flex items-center justify-between gap-4">
                <a href="{{ route('employee.verify') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/evonil_logo.png') }}" alt="Evonile"
                        class="h-14 sm:h-16 w-auto object-contain">
                </a>

                <nav class="flex items-center gap-3 text-sm font-semibold text-slate-600">
                    <a href="{{ route('invitation.verify') }}"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-[#EC008C]/30 bg-[#fdf2f8] hover:bg-[#fce7f3] text-[#EC008C] font-bold px-3.5 py-2 text-xs sm:text-sm transition">
                        Invitation Portal
                    </a>
                    <a href="{{ route('admin.login') }}"
                        class="inline-flex items-center rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-semibold px-4 py-2 text-xs sm:text-sm shadow-sm transition">
                        Admin Login
                    </a>
                </nav>
            </div>
        </header>

        {{-- Hero Split Section --}}
        <main class="relative z-10 flex-1 flex items-center">
            <section
                class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Left: Brand Story + Logo Showcase --}}
                <div class="lg:col-span-7 space-y-6">
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#1D1B5A] tracking-tight leading-[1.12]">
                        Create
                        <span class="bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] bg-clip-text text-transparent">Availability
                            Poster</span>
                        in Seconds.
                    </h1>

                    {{-- Brand Logo Showcase --}}
                    @if ($brandLogos->isNotEmpty())
                        <div
                            class="packshot-float bg-white/90 backdrop-blur rounded-3xl border border-slate-200/80 shadow-xl shadow-[#1D1B5A]/10 p-6 sm:p-8 max-w-xl">
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-6">
                                @foreach ($brandLogos as $brandLogo)
                                    <img src="{{ $brandLogo->image_url }}" alt="{{ $brandLogo->name }}"
                                        class="h-14 sm:h-16 w-auto object-contain">
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Right: 3D Employee Verification Card --}}
                <div id="employee-access" class="lg:col-span-5 card-3d-stage">
                    <div id="emp-tilt-card"
                        class="card-3d bg-white/95 backdrop-blur-xl rounded-3xl border border-white/80 p-6 sm:p-8 max-w-md mx-auto w-full">
                        <div class="text-center mb-6">
                            <h2 class="text-2xl font-extrabold text-[#1D1B5A] tracking-tight">Employee Portal</h2>
                            <p class="text-sm text-slate-500 mt-1">Enter your unique Employee ID to access the studio.</p>
                        </div>

                        @if ($errors->has('employee_id'))
                            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 flex items-start gap-2.5"
                                role="alert">
                                <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor"
                                    stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.65 18.5h16.7a1 1 0 00.86-1.5l-7.5-13a1 1 0 00-1.72 0z" />
                                </svg>
                                <span>{{ $errors->first('employee_id') }}</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('employee.verify.submit') }}" class="space-y-5">
                            @csrf
                            <div>
                                <label for="employee_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Employee ID
                                </label>
                                <input id="employee_id" name="employee_id" type="text" value="{{ old('employee_id') }}"
                                    required autofocus autocomplete="off" placeholder="e.g. EMP-001"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-base text-slate-900 placeholder-slate-400 shadow-xs focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 focus:outline-none transition">
                            </div>

                            <button type="submit"
                                class="w-full rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:-translate-y-0.5 hover:shadow-lg hover:shadow-[#EC008C]/30 active:translate-y-0 text-white font-semibold py-3 px-4 text-base shadow-md shadow-[#1D1B5A]/20 transition duration-200 cursor-pointer">
                                Verify &amp; Continue
                            </button>
                        </form>

                        <div
                            class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>Speaker &amp; Venue Invitations?</span>
                            <a href="{{ route('invitation.verify') }}" class="font-bold text-[#EC008C] hover:underline">
                                Open Invitation Portal &rarr;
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
                        class="font-bold text-white hover:text-[#EC008C]  underline-offset-2 transition"> NL Tech
                        Solutions</a></span>
            </div>
        </footer>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const scene = document.getElementById('emp-login-scene');
            const card = document.getElementById('emp-tilt-card');
            if (!scene || !card) return;

            scene.addEventListener('mousemove', (e) => {
                const rect = card.getBoundingClientRect();
                const cx = rect.left + rect.width / 2;
                const cy = rect.top + rect.height / 2;
                const dx = Math.max(-1, Math.min(1, (e.clientX - cx) / (window.innerWidth / 2)));
                const dy = Math.max(-1, Math.min(1, (e.clientY - cy) / (window.innerHeight / 2)));
                card.style.transform = `rotateY(${dx * 4}deg) rotateX(${-dy * 4}deg)`;
            });

            scene.addEventListener('mouseleave', () => {
                card.style.transform = 'rotateY(0deg) rotateX(0deg)';
            });
        })();
    </script>
@endpush