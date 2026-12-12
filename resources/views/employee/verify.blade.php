@extends('layouts.app')

@section('title', 'Minipress XL — Doctor & Pharmacy Promotional Portal')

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
                    <img src="{{ asset('images/evonile-logo.svg') }}" alt="Evonile"
                        class="h-14 sm:h-16 w-auto object-contain">
                    <span class="h-8 w-px bg-slate-200 hidden sm:block"></span>
                    <img src="{{ asset('images/minipress-logo.svg') }}" alt="Minipress XL"
                        class="h-12 w-auto object-contain hidden sm:block">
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
                {{-- Left: Brand Story + 3D Packshot Showcase --}}
                <div class="lg:col-span-7 space-y-6">
                    <div
                        class="inline-flex items-center gap-2 rounded-full bg-[#fdf2f8] border border-[#EC008C]/25 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-[#EC008C]">
                        <span class="w-2 h-2 rounded-full bg-[#EC008C]"></span>
                        Minipress XL &bull; Field Promotional Studio
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#1D1B5A] tracking-tight leading-[1.12]">
                        Create Doctor &amp; Pharmacy
                        <span class="bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] bg-clip-text text-transparent">Promotional
                            Posters</span>
                        in Seconds.
                    </h1>

                    <p class="text-base sm:text-lg text-slate-600 max-w-2xl leading-relaxed">
                        Empower field representatives to generate high-resolution, print-ready Doctor &amp; Nearest Pharmacy
                        posters with 11 curated templates, live preview, and instant PNG download.
                    </p>

                    {{-- 3D Packshot Showcase (2.5 mg & 5 mg) --}}
                    <div
                        class="packshot-float bg-white/90 backdrop-blur rounded-3xl border border-slate-200/80 shadow-xl shadow-[#1D1B5A]/10 p-5 sm:p-6 max-w-xl">
                        <div class="flex flex-col sm:flex-row items-center gap-6">
                            {{-- Vector 3D Packshot SVG --}}
                            <svg viewBox="0 0 340 165" class="w-64 sm:w-72 h-auto shrink-0 drop-shadow-lg" role="img"
                                aria-label="Minipress XL 5 mg and 2.5 mg Packshots">
                                <!-- 5 mg Box (Left, slightly larger) -->
                                <g transform="translate(8, 12)">
                                    <polygon points="0,18 32,4 32,126 0,140" fill="#94a3b8" />
                                    <polygon points="32,4 148,0 116,14 0,18" fill="#f8fafc" stroke="#e2e8f0" />
                                    <rect x="32" y="4" width="116" height="122" rx="3" fill="#ffffff" stroke="#cbd5e1" />
                                    <rect x="32" y="4" width="26" height="122" fill="#1e3a8a" />
                                    <rect x="136" y="14" width="12" height="34" fill="#db2777" />
                                    <text x="64" y="34" font-family="Arial, sans-serif" font-weight="800" font-size="9"
                                        fill="#0f172a">PRAZOSIN</text>
                                    <text x="64" y="45" font-family="Arial, sans-serif" font-weight="800" font-size="9"
                                        fill="#0f172a">HYDROCHLORIDE</text>
                                    <text x="64" y="56" font-family="Arial, sans-serif" font-weight="800" font-size="9"
                                        fill="#0f172a">GITS TABLETS</text>
                                    <text x="64" y="72" font-family="Arial, sans-serif" font-weight="800" font-size="9"
                                        fill="#1e3a8a">MINIPRESS XL</text>
                                    <text x="64" y="84" font-family="Arial, sans-serif" font-weight="700" font-size="8.5"
                                        fill="#e11d48">GITS Tablets 5 mg</text>
                                    <text x="64" y="116" font-family="Arial, sans-serif" font-size="6.5" fill="#64748b">10
                                        Strips of 30 tablets each</text>
                                </g>
                                <!-- 2.5 mg Box (Right) -->
                                <g transform="translate(174, 28)">
                                    <polygon points="0,14 26,2 26,108 0,120" fill="#cbd5e1" />
                                    <polygon points="26,2 128,0 102,12 0,14" fill="#f8fafc" stroke="#e2e8f0" />
                                    <rect x="26" y="2" width="102" height="106" rx="3" fill="#ffffff" stroke="#cbd5e1" />
                                    <rect x="26" y="2" width="22" height="106" fill="#1e3a8a" />
                                    <rect x="118" y="10" width="10" height="28" fill="#0ea5e9" />
                                    <text x="54" y="28" font-family="Arial, sans-serif" font-weight="800" font-size="8"
                                        fill="#0f172a">PRAZOSIN</text>
                                    <text x="54" y="38" font-family="Arial, sans-serif" font-weight="800" font-size="8"
                                        fill="#0f172a">HYDROCHLORIDE</text>
                                    <text x="54" y="48" font-family="Arial, sans-serif" font-weight="800" font-size="8"
                                        fill="#0f172a">GITS TABLETS</text>
                                    <text x="54" y="63" font-family="Arial, sans-serif" font-weight="800" font-size="8"
                                        fill="#1e3a8a">MINIPRESS XL</text>
                                    <text x="54" y="74" font-family="Arial, sans-serif" font-weight="700" font-size="7.5"
                                        fill="#0284c7">GITS Tablets 2.5 mg</text>
                                    <text x="54" y="99" font-family="Arial, sans-serif" font-size="6" fill="#64748b">10
                                        Strips of 30 tablets each</text>
                                </g>
                            </svg>

                            <div class="space-y-2 text-center sm:text-left">
                                <img src="{{ asset('images/minipress-logo.svg') }}" alt="Minipress XL"
                                    class="h-12 w-auto mx-auto sm:mx-0 object-contain">
                                <p class="text-xs font-semibold text-slate-500">Available in 2.5 mg &amp; 5 mg GITS Tablets
                                </p>
                                <div class="flex flex-wrap justify-center sm:justify-start gap-1.5 pt-1">
                                    <span
                                        class="text-[11px] font-semibold bg-[#1D1B5A]/10 text-[#1D1B5A] px-2.5 py-0.5 rounded-full">11
                                        Templates</span>
                                    <span
                                        class="text-[11px] font-semibold bg-[#fdf2f8] text-[#EC008C] px-2.5 py-0.5 rounded-full">Portrait
                                        &amp; Landscape</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right: 3D Employee Verification Card --}}
                <div id="employee-access" class="lg:col-span-5 card-3d-stage">
                    <div id="emp-tilt-card"
                        class="card-3d bg-white/95 backdrop-blur-xl rounded-3xl border border-white/80 p-6 sm:p-8 max-w-md mx-auto w-full">
                        <div class="text-center mb-6">
                            <div
                                class="inline-block bg-white rounded-2xl px-4 py-2 shadow-md shadow-[#1D1B5A]/10 border border-slate-100 mb-3">
                                <img src="{{ asset('images/minipress-logo.svg') }}" alt="Minipress XL"
                                    class="h-13 w-auto mx-auto object-contain">
                            </div>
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

                        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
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