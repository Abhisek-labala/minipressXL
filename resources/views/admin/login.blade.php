@extends('layouts.app')

@section('title', 'Admin Login — Promotional Image Portal')

@push('styles')
<style>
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
    .card-3d-stage {
        perspective: 1200px;
    }
    .card-3d {
        transform-style: preserve-3d;
        animation: cardEnter3D 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        transition: transform 0.18s ease-out, box-shadow 0.25s ease-out;
        box-shadow:
            0 32px 70px -15px rgba(9, 8, 34, 0.65),
            0 18px 36px -12px rgba(236, 0, 140, 0.28),
            inset 0 1px 0 rgba(255, 255, 255, 0.9);
    }
    .card-3d-pop {
        transform: translateZ(24px);
    }
</style>
@endpush

@section('content')
<div id="login-scene" class="relative min-h-screen overflow-hidden flex flex-col justify-center items-center px-4 py-10 bg-gradient-to-br from-[#0e0c2b] via-[#1D1B5A] to-[#2b1055]">
    {{-- Animated 3D Floating Spheres --}}
    <div class="pointer-events-none absolute -top-20 -left-16 w-72 h-72 rounded-full orb-3d-b opacity-80"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-16 w-80 h-80 rounded-full orb-3d-a opacity-75"></div>
    <div class="pointer-events-none absolute top-1/4 right-1/5 w-20 h-20 rounded-full orb-3d-a opacity-50 blur-[1px]"></div>

    <div class="card-3d-stage relative z-10 w-full max-w-md">
        <div id="tilt-card" class="card-3d bg-white/95 backdrop-blur-xl rounded-3xl border border-white/60 p-6 sm:p-8">
            <div class="text-center mb-6 card-3d-pop">
                <div class="inline-block bg-white rounded-2xl px-4 py-2 shadow-md shadow-[#1D1B5A]/10 border border-slate-100 mb-3">
                    <img src="{{ asset('images/minipress-logo.svg') }}" alt="Minipress XL" class="h-14 w-auto mx-auto object-contain">
                </div>
                <h1 class="text-2xl font-extrabold text-[#1D1B5A] tracking-tight">Administrator Login</h1>
                <p class="text-sm text-slate-500 mt-1">Sign in to manage employees and view activity reports.</p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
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
                        placeholder="admin@doctorretail.local"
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
                    Sign In to Dashboard
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100 text-center">
                <a href="{{ route('employee.verify') }}" class="text-xs font-semibold text-slate-500 hover:text-[#EC008C] transition">
                    &larr; Back to Employee Portal
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const scene = document.getElementById('login-scene');
    const card = document.getElementById('tilt-card');
    if (!scene || !card) return;

    scene.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        const dx = Math.max(-1, Math.min(1, (e.clientX - cx) / (window.innerWidth / 2)));
        const dy = Math.max(-1, Math.min(1, (e.clientY - cy) / (window.innerHeight / 2)));
        card.style.transform = `rotateY(${dx * 5}deg) rotateX(${-dy * 5}deg)`;
    });

    scene.addEventListener('mouseleave', () => {
        card.style.transform = 'rotateY(0deg) rotateX(0deg)';
    });
})();
</script>
@endpush
