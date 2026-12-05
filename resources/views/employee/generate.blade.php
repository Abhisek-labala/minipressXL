@extends('layouts.app')

@section('title', 'Generate Promotional Image — Employee Workspace')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    body {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
    }
    .studio-grid {
        background-color: #f1f5f9;
        background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
        background-size: 18px 18px;
    }
    @media print {
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            height: 100% !important;
            overflow: hidden !important;
            background: #ffffff !important;
        }
        .no-print {
            display: none !important;
        }
        #print-only-root {
            display: flex !important;
            width: 100% !important;
            height: 100vh !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: hidden !important;
            page-break-inside: avoid !important;
        }
        #print-only-img {
            max-width: 100% !important;
            max-height: 100vh !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            display: block !important;
        }
    }
</style>
<style id="print-page-style">@page { size: A5 portrait; margin: 6mm; }</style>
@endpush

@section('content')
<div id="print-only-root" class="hidden">
    <img id="print-only-img" alt="Print Promotional Poster">
</div>
<div class="min-h-screen bg-slate-100 flex no-print">
    {{-- Mobile Sidebar Backdrop --}}
    <div id="emp-sidebar-backdrop" onclick="toggleEmpSidebar(false)" class="hidden fixed inset-0 z-30 bg-slate-900/60 lg:hidden"></div>

    {{-- Left Sidebar Menu --}}
    <aside id="emp-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1D1B5A] text-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-in-out shrink-0">
        <div class="p-4 border-b border-white/10 flex items-center justify-between gap-2">
            <div class="bg-white rounded-xl px-3 py-2 shadow-sm w-full flex items-center justify-center">
                <img src="{{ asset('images/minipress-logo.svg') }}" alt="Minipress XL" class="h-11 w-auto object-contain">
            </div>
            <button type="button" onclick="toggleEmpSidebar(false)" class="lg:hidden text-slate-400 hover:text-white p-1 cursor-pointer shrink-0">&times;</button>
        </div>

        <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
            <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Menu</p>

            <a href="{{ route('employee.generate', ['tab' => 'create']) }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'create' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Create Poster
            </a>

            <a href="{{ route('employee.generate', ['tab' => 'posters']) }}"
                class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'posters' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    My Posters
                </span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'posters' ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-300' }}">{{ $myStats['stored_posters'] }}</span>
            </a>

            <a href="{{ route('employee.generate', ['tab' => 'history']) }}"
                class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'history' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    My Activity
                </span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'history' ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-300' }}">{{ $myStats['total_logs'] }}</span>
            </a>
        </nav>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Bar --}}
        <header class="bg-white/90 backdrop-blur border-b border-slate-200/80 sticky top-0 z-20 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleEmpSidebar(true)" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 cursor-pointer" aria-label="Open Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate tracking-tight">
                    @switch($activeTab)
                        @case('posters') My Generated Posters @break
                        @case('history') My Activity History @break
                        @default Create Promotional Poster
                    @endswitch
                </h1>
            </div>
            <div class="relative" id="emp-menu-wrapper">
                <button type="button" onclick="toggleEmpMenu()"
                    class="inline-flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 text-left transition cursor-pointer">
                    <span class="w-7 h-7 rounded-lg bg-[#1D1B5A] text-white flex items-center justify-center text-xs font-bold">
                        {{ strtoupper(substr($employee->full_name, 0, 2)) }}
                    </span>
                    <span class="text-xs font-bold text-slate-800 hidden sm:inline">{{ $employee->full_name }}</span>
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <div id="emp-menu-dropdown" class="hidden absolute right-0 mt-2 w-52 rounded-xl bg-white border border-slate-200 shadow-xl py-1.5 z-30">
                    <div class="px-4 py-2 border-b border-slate-100">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ $employee->full_name }}</p>
                        <p class="text-[11px] font-mono text-slate-500">{{ $employee->employee_id }}</p>
                    </div>
                    <form method="POST" action="{{ route('employee.logout') }}" class="mt-1">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Main Workspace --}}
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <div id="status-banner" class="hidden mb-6 rounded-xl px-4 py-3 text-sm font-medium"></div>

            @if ($activeTab === 'create')
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            {{-- Left: Data Entry Form --}}
            <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
                <form id="promo-form" class="space-y-6" novalidate>
                    {{-- 10 Designer Templates Selector + Orientation --}}
                    <div class="space-y-4">
                        <div>
                            <div class="flex items-center justify-between mb-2.5">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Choose Poster Template (11)</span>
                                <span id="template-name-label" class="text-xs font-semibold text-[#1D1B5A]">1. Evonile Brand</span>
                            </div>
                            <div id="template-selector" class="grid grid-cols-2 sm:grid-cols-5 lg:grid-cols-2 xl:grid-cols-5 gap-2">
                                {{-- Populated by JS --}}
                            </div>
                        </div>

                        <div>
                            <span class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Poster Orientation</span>
                            <div class="grid grid-cols-2 gap-2.5" id="orientation-selector">
                                <button type="button" data-orientation="portrait"
                                    class="orientation-btn flex items-center justify-center gap-2 rounded-xl border-2 border-[#EC008C] bg-[#fdf2f8] px-3 py-2 text-xs font-semibold text-[#1D1B5A] transition cursor-pointer">
                                    <span class="w-3 h-4 rounded-xs border-2 border-current"></span>
                                    Portrait (A5/A4)
                                </button>
                                <button type="button" data-orientation="landscape"
                                    class="orientation-btn flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition cursor-pointer">
                                    <span class="w-4 h-3 rounded-xs border-2 border-current"></span>
                                    Landscape (Wide)
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Doctor Details --}}
                    <div>
                        <div class="flex items-center gap-2.5 pb-2.5 mb-4 border-b border-slate-100">
                            <span class="w-6 h-6 rounded-lg bg-[#1D1B5A]/10 text-[#1D1B5A] flex items-center justify-center text-xs font-bold">1</span>
                            <h2 class="text-base font-bold text-slate-900">Doctor Details</h2>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="doctor_name" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                                    Doctor Name <span class="text-red-500">*</span>
                                </label>
                                <input id="doctor_name" name="doctor_name" type="text" required minlength="2" maxlength="100" placeholder="e.g. Dr. Rajesh Sharma"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition">
                            </div>

                            <div>
                                <label for="doctor_qualification" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                                    Qualification / Specialization <span class="text-red-500">*</span>
                                </label>
                                <input id="doctor_qualification" name="doctor_qualification" type="text" required minlength="2" maxlength="120" placeholder="e.g. MBBS, MD (General Medicine)"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition">
                            </div>

                            <div>
                                <label for="clinic_name" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                                    Clinic / Hospital Name <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                                </label>
                                <input id="clinic_name" name="clinic_name" type="text" maxlength="120" placeholder="e.g. City Care Clinic"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition">
                            </div>

                            <div>
                                <label for="clinic_contact" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                                    Clinic Address &amp; Phone <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                                </label>
                                <textarea id="clinic_contact" name="clinic_contact" rows="2" maxlength="300" placeholder="e.g. 14 MG Road, Near Central Park • +91 98100 12345"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition"></textarea>
                            </div>

                            <div>
                                <label for="doctor_photo" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                                    Doctor Photo <span class="text-slate-400 font-normal normal-case">(Optional — replaces default avatar)</span>
                                </label>
                                <div class="flex items-center gap-3">
                                    <img id="doctor-photo-thumb" alt="Doctor photo preview" class="hidden w-11 h-11 rounded-full object-cover border border-slate-300 shrink-0">
                                    <input id="doctor_photo" type="file" accept="image/*"
                                        class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                                    <button type="button" id="btn-clear-photo" class="hidden text-xs font-semibold text-red-600 hover:text-red-700 shrink-0 cursor-pointer">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Nearest Pharmacy Details --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 pb-2.5 mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-[#EC008C]/10 text-[#EC008C] flex items-center justify-center text-xs font-bold">2</span>
                                <h2 class="text-base font-bold text-slate-900">Nearest Pharmacies</h2>
                            </div>
                            <button type="button" id="btn-add-pharmacy"
                                class="inline-flex items-center gap-1 rounded-lg bg-[#fdf2f8] hover:bg-[#fce7f3] text-[#EC008C] border border-[#EC008C]/25 px-3 py-1.5 text-xs font-semibold transition cursor-pointer">
                                + Add Pharmacy
                            </button>
                        </div>

                        <div id="pharmacies-container" class="space-y-4">
                            <div class="pharmacy-item rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3" data-index="0">
                                <div class="flex items-center justify-between">
                                    <span class="pharmacy-label text-xs font-bold uppercase tracking-wider text-emerald-700">Pharmacy 1</span>
                                    <button type="button" class="btn-remove-pharmacy hidden text-xs font-semibold text-red-600 hover:text-red-700 cursor-pointer">
                                        Remove
                                    </button>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                                        Pharmacy Name <span class="text-red-500">*</span>
                                    </label>
                                    <input name="pharmacy_name[]" type="text" required minlength="2" maxlength="120" placeholder="e.g. Apollo Care Pharmacy"
                                        class="pharmacy-name w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                                        Pharmacy Address / Landmark <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="pharmacy_address[]" rows="2" required minlength="5" maxlength="300" placeholder="e.g. Shop 4, Ground Floor, Opposite City Hospital"
                                        class="pharmacy-address w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition"></textarea>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1">
                                        Contact Number <span class="text-slate-400 font-normal">(Optional)</span>
                                    </label>
                                    <input name="pharmacy_phone[]" type="tel" inputmode="tel" pattern="^[+]?[0-9\s\-()]{7,18}$" title="Enter a valid 7–18 digit phone number (e.g. +91 98200 54321)" placeholder="e.g. +91 98200 54321"
                                        class="pharmacy-phone w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Organization / Footer Branding --}}
                    <div>
                        <label for="org_name" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                            Powered By / Organization Name <span class="text-slate-400 font-normal normal-case">(Optional)</span>
                        </label>
                        <input id="org_name" name="org_name" type="text" maxlength="120" placeholder="e.g. Healthcare Partner Network"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition">
                    </div>

                    {{-- Primary Actions --}}
                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <button type="submit" id="btn-generate"
                            class="flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-semibold py-3 px-4 text-sm shadow-md shadow-[#1D1B5A]/20 transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                            </svg>
                            Generate Image
                        </button>
                        <button type="button" id="btn-reset"
                            class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-semibold py-3 px-4 text-sm transition cursor-pointer">
                            Reset / New Entry
                        </button>
                    </div>
                </form>
            </section>

            {{-- Right: Live Preview & Output Actions --}}
            <section class="lg:col-span-7 lg:sticky lg:top-24 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Live Poster Preview</h2>
                        <p id="preview-dimensions-label" class="text-xs text-slate-500">High-resolution 1240&times;1754 PNG &bull; Print-ready for A5 / A4</p>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="button" id="btn-download" disabled
                            class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 disabled:bg-none disabled:bg-slate-100 disabled:text-slate-400 text-white font-semibold py-2.5 px-4 text-sm shadow-sm transition cursor-pointer disabled:cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                            </svg>
                            Download PNG
                        </button>
                        <button type="button" id="btn-print" disabled
                            class="inline-flex items-center gap-1.5 rounded-xl bg-[#1D1B5A] hover:bg-[#14123E] disabled:bg-slate-100 disabled:text-slate-400 text-white font-semibold py-2.5 px-4 text-sm shadow-sm transition cursor-pointer disabled:cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z" />
                            </svg>
                            Print
                        </button>
                    </div>
                </div>

                {{-- Canvas & Print Preview --}}
                <div class="studio-grid rounded-2xl border border-slate-200 p-5 sm:p-8 flex items-center justify-center min-h-[460px]">
                    <div id="empty-preview" class="text-center max-w-xs py-12">
                        <div class="w-16 h-16 rounded-2xl bg-white shadow-sm border border-slate-200 mx-auto mb-4 flex items-center justify-center text-teal-600">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 19.5h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-slate-700">Your poster preview will appear here</p>
                        <p class="text-xs text-slate-500 mt-1">Select any of the 10 templates, fill in details, and click <strong>Generate Image</strong>.</p>
                    </div>

                    <div id="print-area" class="hidden w-full flex justify-center">
                        <img id="print-preview-img" alt="Generated Promotional Image" class="max-h-[700px] w-auto rounded-xl shadow-2xl border border-slate-200/80">
                    </div>
                </div>

                <canvas id="promo-canvas" width="1240" height="1754" class="hidden"></canvas>
            </section>
        </div>
            @endif

            @if ($activeTab === 'posters')
                <section class="space-y-5">
                    @if ($myPosters->isEmpty())
                        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
                            You haven't generated any posters yet. Go to <a href="{{ route('employee.generate', ['tab' => 'create']) }}" class="text-teal-600 font-semibold hover:underline">Create Poster</a> to generate your first one.
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                            @foreach ($myPosters as $log)
                                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
                                    <button type="button"
                                        onclick="openEmpImageModal('{{ route('employee.my-image', $log) }}', '{{ $log->formatted_log_id }} — {{ addslashes($log->doctor_name) }}')"
                                        class="bg-slate-100 h-56 overflow-hidden flex items-center justify-center cursor-pointer group">
                                        <img src="{{ route('employee.my-image', $log) }}" alt="{{ $log->formatted_log_id }}" class="h-full w-full object-contain p-2 group-hover:scale-105 transition">
                                    </button>
                                    <div class="p-4 flex-1 flex flex-col justify-between gap-3 border-t border-slate-100">
                                        <div>
                                            <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                                                <span class="font-mono font-semibold text-slate-700">{{ $log->formatted_log_id }}</span>
                                                <span>{{ $log->created_at?->format('d M Y, H:i') }}</span>
                                            </div>
                                            <p class="text-sm font-bold text-slate-900 truncate">{{ $log->doctor_name }}</p>
                                            <p class="text-xs text-slate-600 truncate">{{ $log->pharmacy_name }}</p>
                                        </div>
                                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                                            <button type="button"
                                                onclick="openEmpImageModal('{{ route('employee.my-image', $log) }}', '{{ $log->formatted_log_id }} — {{ addslashes($log->doctor_name) }}')"
                                                class="flex-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold py-1.5 transition cursor-pointer">
                                                View
                                            </button>
                                            <a href="{{ route('employee.my-image', ['activityLog' => $log, 'download' => 1]) }}"
                                                class="flex-1 text-center rounded-lg bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white text-xs font-semibold py-1.5 transition">
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div>{{ $myPosters->links() }}</div>
                    @endif
                </section>
            @endif

            @if ($activeTab === 'history')
                <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                                <tr>
                                    <th class="px-4 py-3">Log ID</th>
                                    <th class="px-4 py-3">Doctor Details</th>
                                    <th class="px-4 py-3">Pharmacy Details</th>
                                    <th class="px-4 py-3">Action Taken</th>
                                    <th class="px-4 py-3">Poster</th>
                                    <th class="px-4 py-3">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($myLogs as $log)
                                    @php
                                        $badge = match ($log->action_taken) {
                                            'Generated' => 'bg-blue-100 text-blue-800',
                                            'Downloaded' => 'bg-emerald-100 text-emerald-800',
                                            'Printed' => 'bg-amber-100 text-amber-800',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 align-top">
                                        <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700">{{ $log->formatted_log_id }}</td>
                                        <td class="px-4 py-3 text-slate-800 min-w-[200px]">
                                            <div class="font-semibold text-slate-900">{{ $log->doctor_name }}</div>
                                            @if ($log->doctor_qualification)
                                                <div class="text-xs font-medium text-blue-700">{{ $log->doctor_qualification }}</div>
                                            @endif
                                            @if ($log->clinic_name)
                                                <div class="text-xs text-slate-700 mt-0.5">{{ $log->clinic_name }}</div>
                                            @endif
                                            @if ($log->clinic_contact)
                                                <div class="text-xs text-slate-500">{{ $log->clinic_contact }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-slate-800 min-w-[220px]">
                                            @if (is_array($log->pharmacies_details) && count($log->pharmacies_details) > 0)
                                                <div class="space-y-1.5">
                                                    @foreach ($log->pharmacies_details as $pIdx => $ph)
                                                        <div class="text-xs {{ $pIdx > 0 ? 'pt-1.5 border-t border-slate-100' : '' }}">
                                                            <div class="font-semibold text-slate-900">{{ count($log->pharmacies_details) > 1 ? ($pIdx + 1).'. ' : '' }}{{ $ph['name'] ?? '' }}</div>
                                                            @if (! empty($ph['address']))
                                                                <div class="text-slate-600">{{ $ph['address'] }}</div>
                                                            @endif
                                                            @if (! empty($ph['phone']))
                                                                <div class="text-emerald-700 font-medium">Ph: {{ $ph['phone'] }}</div>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @else
                                                {{ $log->pharmacy_name }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                                {{ $log->action_taken }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            @if ($log->image_path)
                                                <div class="flex items-center gap-2">
                                                    <button type="button"
                                                        onclick="openEmpImageModal('{{ route('employee.my-image', $log) }}', '{{ $log->formatted_log_id }} — {{ addslashes($log->doctor_name) }}')"
                                                        class="w-9 h-11 rounded border border-slate-200 bg-slate-100 overflow-hidden shrink-0 cursor-pointer">
                                                        <img src="{{ route('employee.my-image', $log) }}" alt="{{ $log->formatted_log_id }}" class="w-full h-full object-cover">
                                                    </button>
                                                    <a href="{{ route('employee.my-image', ['activityLog' => $log, 'download' => 1]) }}"
                                                        class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">
                                                        Download
                                                    </a>
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-400">—</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $log->created_at?->timezone('Asia/Kolkata')->format('Y-m-d H:i:s') }} IST</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No activity recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-slate-100">{{ $myLogs->links() }}</div>
                </section>
            @endif
        </main>
    </div>
</div>

{{-- Poster Lightbox Modal --}}
<div id="emp-image-modal" class="hidden fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4 no-print" onclick="if (event.target === this) closeEmpImageModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
            <h3 id="emp-image-modal-title" class="text-sm font-bold text-slate-900 truncate">Generated Poster</h3>
            <button type="button" onclick="closeEmpImageModal()" class="text-sm font-semibold text-slate-500 hover:text-slate-900 px-2 py-1 rounded-lg hover:bg-slate-100 cursor-pointer">
                Close &times;
            </button>
        </div>
        <div class="p-4 bg-slate-100 flex items-center justify-center overflow-auto">
            <img id="emp-image-modal-img" alt="Generated Poster Preview" class="max-h-[76vh] w-auto rounded-lg shadow-md">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleEmpSidebar(open) {
    const sidebar = document.getElementById('emp-sidebar');
    const backdrop = document.getElementById('emp-sidebar-backdrop');
    if (open) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
    } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    }
}
function openEmpImageModal(url, title) {
    document.getElementById('emp-image-modal-title').textContent = title;
    document.getElementById('emp-image-modal-img').src = url;
    document.getElementById('emp-image-modal').classList.remove('hidden');
}
function closeEmpImageModal() {
    document.getElementById('emp-image-modal').classList.add('hidden');
    document.getElementById('emp-image-modal-img').removeAttribute('src');
}
function toggleEmpMenu() {
    document.getElementById('emp-menu-dropdown').classList.toggle('hidden');
}
document.addEventListener('click', (e) => {
    const wrapper = document.getElementById('emp-menu-wrapper');
    const dropdown = document.getElementById('emp-menu-dropdown');
    if (wrapper && dropdown && !wrapper.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
});

(() => {
    const form = document.getElementById('promo-form');
    if (!form) return;
    const canvas = document.getElementById('promo-canvas');
    const ctx = canvas.getContext('2d');
    const previewImg = document.getElementById('print-preview-img');
    const printOnlyImg = document.getElementById('print-only-img');
    const printArea = document.getElementById('print-area');
    const emptyPreview = document.getElementById('empty-preview');
    const btnDownload = document.getElementById('btn-download');
    const btnPrint = document.getElementById('btn-print');
    const btnReset = document.getElementById('btn-reset');
    const btnAddPharmacy = document.getElementById('btn-add-pharmacy');
    const pharmaciesContainer = document.getElementById('pharmacies-container');
    const statusBanner = document.getElementById('status-banner');
    const templateSelector = document.getElementById('template-selector');
    const templateNameLabel = document.getElementById('template-name-label');
    const orientationButtons = document.querySelectorAll('.orientation-btn');
    const previewDimensionsLabel = document.getElementById('preview-dimensions-label');
    const printPageStyle = document.getElementById('print-page-style');
    const doctorPhotoInput = document.getElementById('doctor_photo');
    const doctorPhotoThumb = document.getElementById('doctor-photo-thumb');
    const btnClearPhoto = document.getElementById('btn-clear-photo');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const TEMPLATES = [
        {
            id: 'evonile-brand',
            name: '1. Evonile Brand',
            short: 'Evonile',
            swatch: 'from-[#1D1B5A] to-[#EC008C]',
            bgTop: '#f5f3ff',
            bgBottom: '#fdf2f8',
            wave1: '#fbcfe8',
            wave2: '#EC008C',
            primaryDark: '#1D1B5A',
            accent: '#EC008C',
            accentSoft: '#fce7f3',
            cardBorder: '#f472b6',
            tabBg: '#1D1B5A',
            tabAccent: '#EC008C',
            footerStart: '#1D1B5A',
            footerEnd: '#EC008C',
            headerStyle: 'teal-banner',
        },
        {
            id: 'teal-clinical',
            name: '2. Teal Clinical',
            short: 'Teal',
            swatch: 'from-teal-600 to-cyan-400',
            bgTop: '#f0fdfa',
            bgBottom: '#ecfeff',
            wave1: '#99f6e4',
            wave2: '#0d9488',
            primaryDark: '#0f2942',
            accent: '#0d9488',
            accentSoft: '#ccfbf1',
            cardBorder: '#5eead4',
            tabBg: '#0f2942',
            tabAccent: '#2dd4bf',
            footerStart: '#0f2942',
            footerEnd: '#0d9488',
            headerStyle: 'teal-banner',
        },
        {
            id: 'sky-doctor',
            name: '2. Sky Blue Care',
            short: 'Sky Blue',
            swatch: 'from-sky-600 to-blue-800',
            bgTop: '#f0f9ff',
            bgBottom: '#e0f2fe',
            wave1: '#bae6fd',
            wave2: '#0284c7',
            primaryDark: '#0c356a',
            accent: '#0284c7',
            accentSoft: '#e0f2fe',
            cardBorder: '#38bdf8',
            tabBg: '#0c356a',
            tabAccent: '#0d9488',
            footerStart: '#0c356a',
            footerEnd: '#0284c7',
            headerStyle: 'sky-sweep',
        },
        {
            id: 'emerald-wellness',
            name: '3. Emerald Wellness',
            short: 'Emerald',
            swatch: 'from-emerald-700 to-teal-400',
            bgTop: '#f0fdf4',
            bgBottom: '#dcfce7',
            wave1: '#a7f3d0',
            wave2: '#059669',
            primaryDark: '#064e3b',
            accent: '#059669',
            accentSoft: '#d1fae5',
            cardBorder: '#34d399',
            tabBg: '#064e3b',
            tabAccent: '#10b981',
            footerStart: '#064e3b',
            footerEnd: '#0f766e',
            headerStyle: 'teal-banner',
        },
        {
            id: 'royal-navy',
            name: '4. Royal Navy',
            short: 'Royal',
            swatch: 'from-slate-900 to-blue-600',
            bgTop: '#f8fafc',
            bgBottom: '#eff6ff',
            wave1: '#bfdbfe',
            wave2: '#1d4ed8',
            primaryDark: '#0f172a',
            accent: '#2563eb',
            accentSoft: '#dbeafe',
            cardBorder: '#60a5fa',
            tabBg: '#0f172a',
            tabAccent: '#3b82f6',
            footerStart: '#0f172a',
            footerEnd: '#1e40af',
            headerStyle: 'sky-sweep',
        },
        {
            id: 'coral-teal',
            name: '5. Coral & Teal',
            short: 'Coral',
            swatch: 'from-rose-500 to-teal-600',
            bgTop: '#fff1f2',
            bgBottom: '#f0fdfa',
            wave1: '#fecdd3',
            wave2: '#0d9488',
            primaryDark: '#1e293b',
            accent: '#e11d48',
            accentSoft: '#ffe4e6',
            cardBorder: '#fda4af',
            tabBg: '#1e293b',
            tabAccent: '#f43f5e',
            footerStart: '#1e293b',
            footerEnd: '#0f766e',
            headerStyle: 'teal-banner',
        },
        {
            id: 'indigo-pulse',
            name: '6. Indigo Pulse',
            short: 'Indigo',
            swatch: 'from-indigo-900 to-violet-500',
            bgTop: '#eef2ff',
            bgBottom: '#f5f3ff',
            wave1: '#c7d2fe',
            wave2: '#4f46e5',
            primaryDark: '#1e1b4b',
            accent: '#4f46e5',
            accentSoft: '#e0e7ff',
            cardBorder: '#818cf8',
            tabBg: '#1e1b4b',
            tabAccent: '#7c3aed',
            footerStart: '#1e1b4b',
            footerEnd: '#4338ca',
            headerStyle: 'sky-sweep',
        },
        {
            id: 'amber-clinic',
            name: '7. Warm Amber',
            short: 'Amber',
            swatch: 'from-amber-600 to-slate-800',
            bgTop: '#fffbeb',
            bgBottom: '#fef3c7',
            wave1: '#fde68a',
            wave2: '#d97706',
            primaryDark: '#1c1917',
            accent: '#d97706',
            accentSoft: '#fef3c7',
            cardBorder: '#fbbf24',
            tabBg: '#1c1917',
            tabAccent: '#f59e0b',
            footerStart: '#1c1917',
            footerEnd: '#b45309',
            headerStyle: 'teal-banner',
        },
        {
            id: 'mint-minimal',
            name: '8. Mint Minimalist',
            short: 'Mint',
            swatch: 'from-teal-500 to-emerald-300',
            bgTop: '#ffffff',
            bgBottom: '#f0fdfa',
            wave1: '#ccfbf1',
            wave2: '#14b8a6',
            primaryDark: '#134e4a',
            accent: '#0d9488',
            accentSoft: '#ccfbf1',
            cardBorder: '#99f6e4',
            tabBg: '#134e4a',
            tabAccent: '#2dd4bf',
            footerStart: '#134e4a',
            footerEnd: '#0d9488',
            headerStyle: 'sky-sweep',
        },
        {
            id: 'crimson-care',
            name: '9. Crimson Care',
            short: 'Crimson',
            swatch: 'from-red-700 to-rose-500',
            bgTop: '#fef2f2',
            bgBottom: '#fff1f2',
            wave1: '#fecaca',
            wave2: '#dc2626',
            primaryDark: '#450a0a',
            accent: '#dc2626',
            accentSoft: '#fee2e2',
            cardBorder: '#f87171',
            tabBg: '#450a0a',
            tabAccent: '#ef4444',
            footerStart: '#450a0a',
            footerEnd: '#b91c1c',
            headerStyle: 'teal-banner',
        },
        {
            id: 'oceanic-grad',
            name: '10. Oceanic Wave',
            short: 'Oceanic',
            swatch: 'from-cyan-500 to-blue-700',
            bgTop: '#ecfeff',
            bgBottom: '#dbeafe',
            wave1: '#a5f3fc',
            wave2: '#0891b2',
            primaryDark: '#083344',
            accent: '#0891b2',
            accentSoft: '#cffafe',
            cardBorder: '#22d3ee',
            tabBg: '#083344',
            tabAccent: '#06b6d4',
            footerStart: '#083344',
            footerEnd: '#0369a1',
            headerStyle: 'sky-sweep',
        },
    ];

    let activeTemplateId = TEMPLATES[0].id;
    let activeOrientation = 'portrait';
    let doctorPhotoImg = null;
    let generatedDataUrl = null;
    let lastStoredImagePath = null;
    let lastFormData = null;
    let lastGeneratedMeta = { doctorName: '', pharmacyName: '', primaryPharmacyName: '' };

    const brandLogoImg = new Image();
    brandLogoImg.src = "{{ asset('images/minipress-logo.svg') }}";
    let brandLogoLoaded = false;
    const brandLogoReady = new Promise((resolve) => {
        brandLogoImg.onload = () => {
            brandLogoLoaded = true;
            resolve(true);
            if (typeof updateLivePreview === 'function') updateLivePreview();
        };
        brandLogoImg.onerror = () => resolve(false);
    });

    function drawBrandLogoBadge(c, x, y, w, h, tpl) {
        if (!brandLogoLoaded) return false;
        c.save();
        c.shadowColor = 'rgba(15, 23, 42, 0.10)';
        c.shadowBlur = 22;
        c.shadowOffsetY = 8;
        roundRectPath(c, x, y, w, h, 24);
        c.fillStyle = '#ffffff';
        c.fill();
        c.restore();

        c.save();
        roundRectPath(c, x, y, w, h, 24);
        c.strokeStyle = tpl.cardBorder;
        c.lineWidth = 2.5;
        c.stroke();

        const padX = 20;
        const padY = 14;
        const availW = w - padX * 2;
        const availH = h - padY * 2;
        const scale = Math.min(availW / brandLogoImg.width, availH / brandLogoImg.height);
        const drawW = brandLogoImg.width * scale;
        const drawH = brandLogoImg.height * scale;
        c.drawImage(
            brandLogoImg,
            x + (w - drawW) / 2,
            y + (h - drawH) / 2,
            drawW,
            drawH
        );
        c.restore();
        return true;
    }

    orientationButtons.forEach((btn) => {
        btn.addEventListener('click', async () => {
            activeOrientation = btn.dataset.orientation;
            orientationButtons.forEach((b) => {
                const selected = b.dataset.orientation === activeOrientation;
                b.className = selected
                    ? 'orientation-btn flex items-center justify-center gap-2 rounded-xl border-2 border-[#EC008C] bg-[#fdf2f8] px-3 py-2 text-xs font-semibold text-[#1D1B5A] transition cursor-pointer'
                    : 'orientation-btn flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition cursor-pointer';
            });
            printPageStyle.textContent = `@page { size: A5 ${activeOrientation}; margin: 6mm; }`;
            previewDimensionsLabel.textContent = activeOrientation === 'landscape'
                ? 'High-resolution 1754×1240 Landscape PNG • Print-ready'
                : 'High-resolution 1240×1754 Portrait PNG • Print-ready for A5 / A4';

            if (lastFormData) {
                generatedDataUrl = await renderCanvas(lastFormData);
                previewImg.src = generatedDataUrl;
            }
            if (typeof updateLivePreview === 'function') updateLivePreview();
        });
    });

    doctorPhotoInput.addEventListener('change', (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;
        const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'];
        if (!allowedTypes.includes(file.type)) {
            doctorPhotoInput.value = '';
            showBanner('Doctor photo must be a PNG, JPEG, or WEBP image.', 'error');
            return;
        }
        if (file.size > 5 * 1024 * 1024) {
            doctorPhotoInput.value = '';
            showBanner('Doctor photo must be 5 MB or smaller.', 'error');
            return;
        }
        hideBanner();
        const reader = new FileReader();
        reader.onload = () => {
            const img = new Image();
            img.onload = async () => {
                doctorPhotoImg = img;
                doctorPhotoThumb.src = reader.result;
                doctorPhotoThumb.classList.remove('hidden');
                btnClearPhoto.classList.remove('hidden');
                if (typeof updateLivePreview === 'function') updateLivePreview();
            };
            img.src = reader.result;
        };
        reader.readAsDataURL(file);
    });

    btnClearPhoto.addEventListener('click', async () => {
        doctorPhotoInput.value = '';
        doctorPhotoImg = null;
        doctorPhotoThumb.removeAttribute('src');
        doctorPhotoThumb.classList.add('hidden');
        btnClearPhoto.classList.add('hidden');
        if (typeof updateLivePreview === 'function') updateLivePreview();
    });

    function renderTemplateButtons() {
        templateSelector.innerHTML = '';
        TEMPLATES.forEach((tpl, idx) => {
            const selected = tpl.id === activeTemplateId;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.dataset.templateId = tpl.id;
            btn.className = selected
                ? 'flex items-center gap-1.5 rounded-xl border-2 border-[#EC008C] bg-[#fdf2f8] px-2.5 py-2 text-left transition cursor-pointer shadow-xs'
                : 'flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-2.5 py-2 text-left transition cursor-pointer';
            btn.innerHTML = `
                <span class="w-4 h-4 rounded-full bg-gradient-to-br ${tpl.swatch} shrink-0 ring-2 ring-white shadow-xs"></span>
                <span class="text-[11px] font-semibold text-slate-800 truncate">${idx + 1}. ${tpl.short}</span>
            `;
            btn.addEventListener('click', async () => {
                activeTemplateId = tpl.id;
                templateNameLabel.textContent = tpl.name;
                renderTemplateButtons();
                if (typeof updateLivePreview === 'function') updateLivePreview();
            });
            templateSelector.appendChild(btn);
        });
    }
    renderTemplateButtons();

    function showBanner(message, type = 'info') {
        const styles = {
            info: 'bg-blue-50 text-blue-800 border border-blue-200',
            success: 'bg-emerald-50 text-emerald-800 border border-emerald-200',
            error: 'bg-red-50 text-red-700 border border-red-200',
        };
        statusBanner.className = `mb-6 rounded-xl px-4 py-3 text-sm font-medium ${styles[type] || styles.info}`;
        statusBanner.textContent = message;
        statusBanner.classList.remove('hidden');
    }

    function hideBanner() {
        statusBanner.classList.add('hidden');
    }

    function refreshPharmacyLabels() {
        const items = pharmaciesContainer.querySelectorAll('.pharmacy-item');
        items.forEach((item, idx) => {
            item.dataset.index = String(idx);
            item.querySelector('.pharmacy-label').textContent = `Pharmacy ${idx + 1}`;
            const removeBtn = item.querySelector('.btn-remove-pharmacy');
            removeBtn.classList.toggle('hidden', items.length === 1);
        });
    }

    btnAddPharmacy.addEventListener('click', () => {
        const items = pharmaciesContainer.querySelectorAll('.pharmacy-item');
        const clone = items[0].cloneNode(true);
        clone.querySelectorAll('input, textarea').forEach((el) => { el.value = ''; });
        pharmaciesContainer.appendChild(clone);
        refreshPharmacyLabels();
        if (typeof updateLivePreview === 'function') updateLivePreview();
    });

    pharmaciesContainer.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.btn-remove-pharmacy');
        if (!removeBtn) return;
        const items = pharmaciesContainer.querySelectorAll('.pharmacy-item');
        if (items.length <= 1) return;
        removeBtn.closest('.pharmacy-item').remove();
        refreshPharmacyLabels();
        if (typeof updateLivePreview === 'function') updateLivePreview();
    });

    function roundRectPath(c, x, y, w, h, r) {
        c.beginPath();
        c.moveTo(x + r, y);
        c.arcTo(x + w, y, x + w, y + h, r);
        c.arcTo(x + w, y + h, x, y + h, r);
        c.arcTo(x, y + h, x, y, r);
        c.arcTo(x, y, x + w, y, r);
        c.closePath();
    }

    function drawMedicalCross(c, cx, cy, size, color) {
        c.save();
        c.fillStyle = color;
        const arm = size * 0.34;
        roundRectPath(c, cx - arm / 2, cy - size / 2, arm, size, 8);
        c.fill();
        roundRectPath(c, cx - size / 2, cy - arm / 2, size, arm, 8);
        c.fill();
        c.restore();
    }

    function drawDoctorIllustration(c, cx, cy, radius, tpl) {
        c.save();
        const grad = c.createRadialGradient(cx, cy - 20, 10, cx, cy, radius);
        grad.addColorStop(0, '#ffffff');
        grad.addColorStop(1, tpl.accentSoft);
        c.beginPath();
        c.arc(cx, cy, radius, 0, Math.PI * 2);
        c.fillStyle = grad;
        c.fill();
        c.lineWidth = 4;
        c.strokeStyle = tpl.cardBorder;
        c.stroke();
        c.clip();

        if (doctorPhotoImg) {
            const diameter = radius * 2;
            const scale = Math.max(diameter / doctorPhotoImg.width, diameter / doctorPhotoImg.height);
            const drawW = doctorPhotoImg.width * scale;
            const drawH = doctorPhotoImg.height * scale;
            c.drawImage(doctorPhotoImg, cx - drawW / 2, cy - drawH / 2, drawW, drawH);
            c.restore();
            return;
        }

        // Shoulders / White Lab Coat
        c.fillStyle = '#ffffff';
        c.beginPath();
        c.ellipse(cx, cy + radius * 0.92, radius * 0.78, radius * 0.65, 0, Math.PI, 0);
        c.fill();
        c.strokeStyle = '#cbd5e1';
        c.lineWidth = 2;
        c.stroke();

        // Shirt & Tie
        c.fillStyle = tpl.accentSoft;
        c.beginPath();
        c.moveTo(cx - 28, cy + 32);
        c.lineTo(cx + 28, cy + 32);
        c.lineTo(cx, cy + 95);
        c.closePath();
        c.fill();

        c.fillStyle = tpl.primaryDark;
        c.beginPath();
        c.moveTo(cx - 9, cy + 38);
        c.lineTo(cx + 9, cy + 38);
        c.lineTo(cx + 12, cy + 88);
        c.lineTo(cx, cy + 102);
        c.lineTo(cx - 12, cy + 88);
        c.closePath();
        c.fill();

        // Neck
        c.fillStyle = '#f3c6a5';
        roundRectPath(c, cx - 18, cy + 12, 36, 30, 10);
        c.fill();

        // Head
        c.fillStyle = '#fad4b8';
        c.beginPath();
        c.ellipse(cx, cy - 26, 40, 48, 0, 0, Math.PI * 2);
        c.fill();

        // Hair
        c.fillStyle = '#1e293b';
        c.beginPath();
        c.arc(cx, cy - 38, 41, Math.PI, 0);
        c.quadraticCurveTo(cx + 20, cy - 55, cx, cy - 50);
        c.quadraticCurveTo(cx - 22, cy - 55, cx - 41, cy - 38);
        c.fill();

        // Stethoscope tube around neck
        c.strokeStyle = tpl.primaryDark;
        c.lineWidth = 6;
        c.beginPath();
        c.arc(cx, cy + 44, 46, 0.15 * Math.PI, 0.85 * Math.PI);
        c.stroke();

        c.fillStyle = '#94a3b8';
        c.beginPath();
        c.arc(cx + 38, cy + 72, 9, 0, Math.PI * 2);
        c.fill();
        c.restore();
    }

    function drawPharmacyIllustration(c, x, y, w, h, tpl) {
        c.save();
        // Ground shadow
        c.fillStyle = 'rgba(15, 23, 42, 0.08)';
        c.beginPath();
        c.ellipse(x + w / 2, y + h - 8, w * 0.45, 10, 0, 0, Math.PI * 2);
        c.fill();

        // Building body
        roundRectPath(c, x + 22, y + 48, w - 44, h - 62, 12);
        c.fillStyle = '#f8fafc';
        c.fill();
        c.strokeStyle = '#cbd5e1';
        c.lineWidth = 2;
        c.stroke();

        // Top Signboard (+ PHARMACY)
        roundRectPath(c, x + 16, y + 12, w - 32, 42, 10);
        c.fillStyle = tpl.primaryDark;
        c.fill();
        drawMedicalCross(c, x + 48, y + 33, 20, tpl.tabAccent);
        c.fillStyle = '#ffffff';
        c.font = '800 20px "Plus Jakarta Sans", Arial, sans-serif';
        c.textBaseline = 'middle';
        c.fillText('PHARMACY', x + 70, y + 34);

        // Striped Awning
        const awningY = y + 54;
        const stripes = 7;
        const stripeW = (w - 36) / stripes;
        for (let i = 0; i < stripes; i++) {
            c.fillStyle = i % 2 === 0 ? tpl.accent : '#ffffff';
            c.fillRect(x + 18 + i * stripeW, awningY, stripeW, 24);
        }
        c.strokeStyle = '#cbd5e1';
        c.strokeRect(x + 18, awningY, w - 36, 24);

        // Glass Windows & Door
        const winY = awningY + 34;
        const winH = h - (winY - y) - 20;
        // Left window
        roundRectPath(c, x + 34, winY, 54, winH - 12, 6);
        c.fillStyle = tpl.accentSoft;
        c.fill();
        // Center door
        roundRectPath(c, x + w / 2 - 24, winY, 48, winH, 6);
        c.fillStyle = '#bae6fd';
        c.fill();
        c.strokeStyle = tpl.accent;
        c.lineWidth = 2;
        c.stroke();
        // Right window
        roundRectPath(c, x + w - 88, winY, 54, winH - 12, 6);
        c.fillStyle = tpl.accentSoft;
        c.fill();

        // Potted plants
        [x + 16, x + w - 16].forEach((px) => {
            c.fillStyle = '#10b981';
            c.beginPath();
            c.arc(px, y + h - 38, 16, 0, Math.PI * 2);
            c.fill();
            c.fillStyle = '#64748b';
            c.fillRect(px - 10, y + h - 24, 20, 14);
        });
        c.restore();
    }

    function drawLocationPin(c, x, y, color, size = 1) {
        c.save();
        c.fillStyle = color;
        c.beginPath();
        c.arc(x, y - 5 * size, 9 * size, Math.PI, 0, false);
        c.lineTo(x, y + 11 * size);
        c.closePath();
        c.fill();
        c.fillStyle = '#ffffff';
        c.beginPath();
        c.arc(x, y - 5 * size, 3.5 * size, 0, Math.PI * 2);
        c.fill();
        c.restore();
    }

    function wrapText(context, text, x, y, maxWidth, lineHeight, maxLines = 4) {
        if (!text) return y;
        const paragraphs = String(text).split(/\r?\n/);
        let currentY = y;
        let linesDrawn = 0;

        for (const paragraph of paragraphs) {
            const words = paragraph.trim().split(/\s+/);
            let line = '';
            for (let i = 0; i < words.length; i++) {
                const testLine = line ? `${line} ${words[i]}` : words[i];
                if (context.measureText(testLine).width > maxWidth && line) {
                    context.fillText(line, x, currentY);
                    currentY += lineHeight;
                    linesDrawn++;
                    line = words[i];
                    if (linesDrawn >= maxLines) return currentY;
                } else {
                    line = testLine;
                }
            }
            if (line && linesDrawn < maxLines) {
                context.fillText(line, x, currentY);
                currentY += lineHeight;
                linesDrawn++;
            }
            if (linesDrawn >= maxLines) break;
        }
        return currentY;
    }

    function sanitizeFilename(value) {
        return value
            .trim()
            .replace(/[^a-zA-Z0-9]+/g, '_')
            .replace(/^_+|_+$/g, '')
            .slice(0, 40) || 'Promo';
    }

    async function logAction(actionTaken) {
        const response = await fetch("{{ route('employee.generate.log') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({
                doctor_name: lastGeneratedMeta.doctorName,
                doctor_qualification: lastGeneratedMeta.doctorQualification,
                clinic_name: lastGeneratedMeta.clinicName,
                clinic_contact: lastGeneratedMeta.clinicContact,
                pharmacy_name: lastGeneratedMeta.pharmacyName,
                pharmacies: lastGeneratedMeta.pharmacies,
                org_name: lastGeneratedMeta.orgName,
                action_taken: actionTaken,
                image_data: lastStoredImagePath ? null : generatedDataUrl,
                image_path: lastStoredImagePath,
            }),
        });

        if (response.status === 403 || response.status === 401) {
            const payload = await response.json().catch(() => ({}));
            showBanner(payload.message || 'Your session is no longer active. Redirecting...', 'error');
            setTimeout(() => { window.location.href = "{{ route('employee.verify') }}"; }, 1200);
            return false;
        }

        if (response.status === 422) {
            const payload = await response.json().catch(() => ({}));
            const firstErr = payload.errors ? Object.values(payload.errors).flat()[0] : payload.message;
            showBanner(firstErr || 'Please check the entered fields and try again.', 'error');
            return false;
        }

        if (response.ok) {
            const payload = await response.json().catch(() => ({}));
            if (payload.image_path) {
                lastStoredImagePath = payload.image_path;
            }
        }

        return response.ok;
    }

    async function renderCanvas(data) {
        await brandLogoReady;
        if (document.fonts && document.fonts.ready) {
            await document.fonts.ready;
        }

        const tpl = TEMPLATES.find((item) => item.id === activeTemplateId) || TEMPLATES[0];
        if (activeOrientation === 'landscape') {
            return renderLandscape(data, tpl);
        }
        return renderPortrait(data, tpl);
    }

    function renderFooter(W, H, footerTopY, data, tpl, fontBase) {
        ctx.save();
        ctx.fillStyle = tpl.wave1;
        ctx.beginPath();
        ctx.moveTo(0, footerTopY);
        ctx.quadraticCurveTo(W * 0.26, footerTopY - 40, W * 0.52, footerTopY);
        ctx.quadraticCurveTo(W * 0.78, footerTopY + 40, W, footerTopY - 15);
        ctx.lineTo(W, H);
        ctx.lineTo(0, H);
        ctx.closePath();
        ctx.fill();

        const ftrGrad = ctx.createLinearGradient(0, footerTopY + 5, W, H);
        ftrGrad.addColorStop(0, tpl.footerStart);
        ftrGrad.addColorStop(1, tpl.footerEnd);
        ctx.fillStyle = ftrGrad;
        ctx.beginPath();
        ctx.moveTo(0, footerTopY + 20);
        ctx.quadraticCurveTo(W * 0.29, footerTopY - 25, W * 0.58, footerTopY + 20);
        ctx.quadraticCurveTo(W * 0.82, footerTopY + 55, W, footerTopY + 10);
        ctx.lineTo(W, H);
        ctx.lineTo(0, H);
        ctx.closePath();
        ctx.fill();
        ctx.restore();

        const careY = footerTopY + 34;
        const centerX = W / 2;
        drawLocationPin(ctx, centerX - 240, careY + 18, '#ffffff', 1.3);
        ctx.fillStyle = '#ffffff';
        ctx.font = `800 34px ${fontBase}`;
        ctx.fillText('CARE CLOSE TO YOU', centerX - 205, careY);

        ctx.strokeStyle = 'rgba(255,255,255,0.45)';
        ctx.lineWidth = 2;
        ctx.beginPath();
        ctx.moveTo(90, careY + 20);
        ctx.lineTo(centerX - 280, careY + 20);
        ctx.moveTo(centerX + 205, careY + 20);
        ctx.lineTo(W - 90, careY + 20);
        ctx.stroke();

        const orgText = `Powered by ${data.orgName || 'Healthcare Partner Network'}`;
        ctx.font = `italic 600 24px ${fontBase}`;
        const orgW = Math.min(ctx.measureText(orgText).width + 90, W - 200);
        const orgX = (W - orgW) / 2;
        roundRectPath(ctx, orgX, footerTopY + 95, orgW, 46, 23);
        ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
        ctx.fill();
        ctx.fillStyle = tpl.primaryDark;
        ctx.textAlign = 'center';
        ctx.fillText(orgText, W / 2, footerTopY + 105, orgW - 36);
        ctx.textAlign = 'left';
    }

    function renderPortrait(data, tpl) {
        const pharmacies = data.pharmacies || [];
        const extraRows = pharmacies.length > 4 ? Math.ceil(pharmacies.length / 2) - 2 : 0;
        const extraH = extraRows * 198;

        const W = 1240;
        const H = 1754 + extraH;
        canvas.width = W;
        canvas.height = H;
        const fontBase = '"Plus Jakarta Sans", "Segoe UI", Arial, sans-serif';

        // 1. Soft Background Gradient
        const bgGrad = ctx.createLinearGradient(0, 0, W, H);
        bgGrad.addColorStop(0, '#ffffff');
        bgGrad.addColorStop(0.45, tpl.bgTop);
        bgGrad.addColorStop(1, tpl.bgBottom);
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        // Decorative background waves & medical crosses
        ctx.save();
        ctx.fillStyle = tpl.wave1;
        ctx.globalAlpha = 0.35;
        ctx.beginPath();
        ctx.arc(W - 60, 140, 290, 0, Math.PI * 2);
        ctx.fill();
        ctx.globalAlpha = 0.22;
        ctx.beginPath();
        ctx.arc(100, 420, 180, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        drawMedicalCross(ctx, W - 120, 110, 66, 'rgba(255,255,255,0.65)');
        drawMedicalCross(ctx, W - 210, 210, 42, 'rgba(255,255,255,0.5)');

        // 2. Top Brand Row (+ YOUR HEALTH, OUR PRIORITY)
        drawMedicalCross(ctx, 116, 104, 62, tpl.accent);
        ctx.strokeStyle = tpl.primaryDark;
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(172, 68);
        ctx.lineTo(172, 140);
        ctx.stroke();

        ctx.textBaseline = 'top';
        ctx.fillStyle = tpl.primaryDark;
        ctx.font = `800 30px ${fontBase}`;
        ctx.fillText('YOUR HEALTH,', 196, 68);
        ctx.fillText('OUR PRIORITY', 196, 106);

        // 3. Hero Title ("CONSULT YOUR DOCTOR" + Tagline Pill)
        if (tpl.headerStyle === 'teal-banner') {
            roundRectPath(ctx, 78, 178, 570, 76, 18);
            ctx.fillStyle = tpl.accent;
            ctx.fill();
            ctx.fillStyle = '#ffffff';
            ctx.font = `800 46px ${fontBase}`;
            ctx.fillText('CONSULT YOUR', 108, 192);

            ctx.fillStyle = tpl.primaryDark;
            ctx.font = `800 112px ${fontBase}`;
            ctx.fillText('DOCTOR', 78, 266);

            ctx.fillStyle = tpl.primaryDark;
            ctx.font = `italic 600 34px ${fontBase}`;
            ctx.fillText('Trusted care. Convenient access.', 84, 396);
        } else {
            ctx.fillStyle = tpl.primaryDark;
            ctx.font = `800 66px ${fontBase}`;
            ctx.fillText('CONSULT YOUR', 78, 176);

            ctx.fillStyle = tpl.accent;
            ctx.font = `800 112px ${fontBase}`;
            ctx.fillText('DOCTOR', 78, 250);

            roundRectPath(ctx, 78, 384, 620, 56, 28);
            ctx.fillStyle = tpl.accent;
            ctx.fill();
            ctx.fillStyle = '#ffffff';
            ctx.font = `600 30px ${fontBase}`;
            ctx.fillText('Trusted care. Convenient access.', 112, 397);
        }

        // Right Header Brand Logo Badge
        if (!drawBrandLogoBadge(ctx, W - 468, 130, 392, 210, tpl)) {
            ctx.save();
            ctx.beginPath();
            ctx.arc(W - 210, 260, 145, 0, Math.PI * 2);
            ctx.fillStyle = tpl.accentSoft;
            ctx.fill();
            ctx.lineWidth = 6;
            ctx.strokeStyle = '#ffffff';
            ctx.stroke();
            drawMedicalCross(ctx, W - 210, 260, 110, tpl.accent);
            ctx.restore();
        }

        // 4. DOCTOR DETAILS CARD (y: 500 .. 950)
        ctx.save();
        ctx.shadowColor = 'rgba(15, 23, 42, 0.10)';
        ctx.shadowBlur = 28;
        ctx.shadowOffsetY = 10;
        roundRectPath(ctx, 76, 500, 1088, 450, 32);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.restore();

        roundRectPath(ctx, 76, 500, 1088, 450, 32);
        ctx.strokeStyle = tpl.cardBorder;
        ctx.lineWidth = 3;
        ctx.stroke();

        // Floating Pill Tab: DOCTOR DETAILS
        roundRectPath(ctx, 130, 466, 440, 68, 34);
        ctx.fillStyle = tpl.tabBg;
        ctx.fill();
        drawMedicalCross(ctx, 176, 500, 28, tpl.tabAccent);
        ctx.fillStyle = '#ffffff';
        ctx.font = `800 30px ${fontBase}`;
        ctx.fillText('DOCTOR DETAILS', 214, 484);

        // Doctor Avatar Illustration on Left
        drawDoctorIllustration(ctx, 250, 735, 132, tpl);

        // Vertical Divider
        ctx.strokeStyle = '#e2e8f0';
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(415, 570);
        ctx.lineTo(415, 900);
        ctx.stroke();

        // Doctor Info on Right
        ctx.fillStyle = tpl.primaryDark;
        ctx.font = `800 50px ${fontBase}`;
        let dy = wrapText(ctx, data.doctorName, 450, 572, 675, 58, 2);

        // Qualification Pill
        ctx.font = `700 26px ${fontBase}`;
        const qualW = Math.min(ctx.measureText(data.doctorQualification).width + 38, 675);
        roundRectPath(ctx, 450, dy + 8, qualW, 46, 12);
        ctx.fillStyle = tpl.accentSoft;
        ctx.fill();
        ctx.fillStyle = tpl.primaryDark;
        ctx.fillText(data.doctorQualification, 469, dy + 17, 640);
        dy += 74;

        if (data.clinicName) {
            ctx.fillStyle = '#1e293b';
            ctx.font = `700 30px ${fontBase}`;
            dy = wrapText(ctx, data.clinicName, 450, dy + 4, 675, 38, 1);
        }

        if (data.clinicContact) {
            drawLocationPin(ctx, 464, dy + 24, tpl.accent, 1.1);
            ctx.fillStyle = '#475569';
            ctx.font = `500 26px ${fontBase}`;
            wrapText(ctx, data.clinicContact, 488, dy + 8, 635, 34, 2);
        }

        // 5. Dotted Connector Line + Location Pin (y: 950 .. 1030)
        ctx.save();
        ctx.strokeStyle = tpl.accent;
        ctx.lineWidth = 4;
        ctx.setLineDash([10, 10]);
        ctx.beginPath();
        ctx.moveTo(300, 995);
        ctx.quadraticCurveTo(620, 955, 940, 995);
        ctx.stroke();
        ctx.restore();
        drawLocationPin(ctx, 620, 982, tpl.accent, 1.5);

        // 6. NEAREST PHARMACY CARD (y: 1054 .. 1530 + extraH)
        const phCardH = 476 + extraH;
        ctx.save();
        ctx.shadowColor = 'rgba(15, 23, 42, 0.10)';
        ctx.shadowBlur = 28;
        ctx.shadowOffsetY = 10;
        roundRectPath(ctx, 76, 1054, 1088, phCardH, 32);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.restore();

        roundRectPath(ctx, 76, 1054, 1088, phCardH, 32);
        ctx.strokeStyle = tpl.cardBorder;
        ctx.lineWidth = 3;
        ctx.stroke();

        // Floating Pill Tab: NEAREST PHARMACY
        roundRectPath(ctx, 130, 1020, 490, 68, 34);
        ctx.fillStyle = tpl.tabBg;
        ctx.fill();
        drawMedicalCross(ctx, 176, 1054, 28, tpl.tabAccent);
        ctx.fillStyle = '#ffffff';
        ctx.font = `800 30px ${fontBase}`;
        ctx.fillText(pharmacies.length > 1 ? 'NEAREST PHARMACIES' : 'NEAREST PHARMACY', 214, 1038);

        if (pharmacies.length === 1) {
            const ph = pharmacies[0];
            drawPharmacyIllustration(ctx, 118, 1150, 260, 290, tpl);

            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(415, 1130);
            ctx.lineTo(415, 1480);
            ctx.stroke();

            ctx.fillStyle = tpl.primaryDark;
            ctx.font = `800 46px ${fontBase}`;
            let py = wrapText(ctx, ph.name, 450, 1146, 675, 56, 2);

            drawLocationPin(ctx, 464, py + 32, tpl.accent, 1.15);
            ctx.fillStyle = '#475569';
            ctx.font = `500 28px ${fontBase}`;
            py = wrapText(ctx, ph.address, 490, py + 16, 635, 38, 3);

            if (ph.phone) {
                roundRectPath(ctx, 450, py + 20, 410, 52, 14);
                ctx.fillStyle = tpl.accentSoft;
                ctx.fill();
                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `700 26px ${fontBase}`;
                ctx.fillText(`Call: ${ph.phone}`, 472, py + 32, 370);
            }
        } else if (pharmacies.length === 2) {
            drawPharmacyIllustration(ctx, 118, 1150, 260, 290, tpl);

            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(415, 1130);
            ctx.lineTo(415, 1480);
            ctx.stroke();

            pharmacies.forEach((ph, idx) => {
                const startY = idx === 0 ? 1126 : 1326;
                if (idx === 1) {
                    ctx.strokeStyle = '#e2e8f0';
                    ctx.lineWidth = 2;
                    ctx.beginPath();
                    ctx.moveTo(450, 1306);
                    ctx.lineTo(1120, 1306);
                    ctx.stroke();
                }

                roundRectPath(ctx, 450, startY + 2, 40, 40, 12);
                ctx.fillStyle = tpl.accentSoft;
                ctx.fill();
                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `800 21px ${fontBase}`;
                ctx.fillText(String(idx + 1), 463, startY + 10);

                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `800 32px ${fontBase}`;
                let py = wrapText(ctx, ph.name, 504, startY + 4, 620, 40, 1);

                drawLocationPin(ctx, 464, py + 24, tpl.accent, 0.95);
                ctx.fillStyle = '#475569';
                ctx.font = `500 23px ${fontBase}`;
                py = wrapText(ctx, ph.address, 486, py + 8, 638, 30, 2);

                if (ph.phone) {
                    ctx.fillStyle = tpl.accent;
                    ctx.font = `700 23px ${fontBase}`;
                    wrapText(ctx, `Call: ${ph.phone}`, 486, py + 6, 638, 28, 1);
                }
            });
        } else {
            drawPharmacyIllustration(ctx, 108, 1165, 220, 250, tpl);

            ctx.strokeStyle = '#e2e8f0';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(356, 1130);
            ctx.lineTo(356, 1480 + extraH);
            ctx.stroke();

            const cardW = 370;
            const cardH = 180;
            const colX = [384, 770];

            pharmacies.forEach((ph, idx) => {
                const col = idx % 2;
                const row = Math.floor(idx / 2);
                const x = colX[col];
                const y = 1118 + row * 198;

                roundRectPath(ctx, x, y, cardW, cardH, 16);
                ctx.fillStyle = '#f8fafc';
                ctx.fill();
                ctx.strokeStyle = '#e2e8f0';
                ctx.lineWidth = 2;
                ctx.stroke();

                roundRectPath(ctx, x + 14, y + 14, 30, 30, 9);
                ctx.fillStyle = tpl.accentSoft;
                ctx.fill();
                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `800 17px ${fontBase}`;
                ctx.fillText(String(idx + 1), x + 24, y + 20);

                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `700 23px ${fontBase}`;
                let py = wrapText(ctx, ph.name, x + 54, y + 16, cardW - 68, 28, 1);

                ctx.fillStyle = '#475569';
                ctx.font = `500 19px ${fontBase}`;
                py = wrapText(ctx, ph.address, x + 14, py + 10, cardW - 28, 24, 2);

                if (ph.phone) {
                    ctx.fillStyle = tpl.accent;
                    ctx.font = `700 19px ${fontBase}`;
                    wrapText(ctx, `Ph: ${ph.phone}`, x + 14, Math.min(py + 6, y + cardH - 32), cardW - 28, 22, 1);
                }
            });
        }

        renderFooter(W, H, 1575 + extraH, data, tpl, fontBase);
        return canvas.toDataURL('image/png');
    }

    function renderLandscape(data, tpl) {
        const pharmacies = data.pharmacies || [];
        const extraRows = pharmacies.length > 4 ? Math.ceil(pharmacies.length / 2) - 2 : 0;
        const extraH = extraRows * 190;

        const W = 1754;
        const H = 1240 + extraH;
        canvas.width = W;
        canvas.height = H;
        const fontBase = '"Plus Jakarta Sans", "Segoe UI", Arial, sans-serif';

        // 1. Background
        const bgGrad = ctx.createLinearGradient(0, 0, W, H);
        bgGrad.addColorStop(0, '#ffffff');
        bgGrad.addColorStop(0.5, tpl.bgTop);
        bgGrad.addColorStop(1, tpl.bgBottom);
        ctx.fillStyle = bgGrad;
        ctx.fillRect(0, 0, W, H);

        ctx.save();
        ctx.fillStyle = tpl.wave1;
        ctx.globalAlpha = 0.35;
        ctx.beginPath();
        ctx.arc(W - 80, 120, 260, 0, Math.PI * 2);
        ctx.fill();
        ctx.restore();

        // 2. Top Compact Header
        drawMedicalCross(ctx, 108, 96, 56, tpl.accent);
        ctx.strokeStyle = tpl.primaryDark;
        ctx.lineWidth = 3;
        ctx.beginPath();
        ctx.moveTo(158, 62);
        ctx.lineTo(158, 130);
        ctx.stroke();

        ctx.textBaseline = 'top';
        ctx.fillStyle = tpl.primaryDark;
        ctx.font = `800 26px ${fontBase}`;
        ctx.fillText('YOUR HEALTH,', 180, 64);
        ctx.fillText('OUR PRIORITY', 180, 96);

        ctx.fillStyle = tpl.primaryDark;
        ctx.font = `800 60px ${fontBase}`;
        ctx.fillText('CONSULT YOUR ', 470, 56);
        const consultW = ctx.measureText('CONSULT YOUR ').width;
        ctx.fillStyle = tpl.accent;
        ctx.fillText('DOCTOR', 470 + consultW, 56);

        roundRectPath(ctx, 470, 132, 540, 44, 22);
        ctx.fillStyle = tpl.accent;
        ctx.fill();
        ctx.fillStyle = '#ffffff';
        ctx.font = `600 24px ${fontBase}`;
        ctx.fillText('Trusted care. Convenient access.', 504, 141);

        if (!drawBrandLogoBadge(ctx, W - 446, 42, 382, 156, tpl)) {
            ctx.save();
            ctx.beginPath();
            ctx.arc(W - 130, 115, 76, 0, Math.PI * 2);
            ctx.fillStyle = tpl.accentSoft;
            ctx.fill();
            ctx.lineWidth = 4;
            ctx.strokeStyle = '#ffffff';
            ctx.stroke();
            drawMedicalCross(ctx, W - 130, 115, 60, tpl.accent);
            ctx.restore();
        }

        // 3. Side-by-Side Cards
        const cardY = 258;
        const cardH = 740 + extraH;

        // Left: Doctor Card (x: 64..824, w: 760)
        ctx.save();
        ctx.shadowColor = 'rgba(15, 23, 42, 0.10)';
        ctx.shadowBlur = 26;
        ctx.shadowOffsetY = 10;
        roundRectPath(ctx, 64, cardY, 760, cardH, 30);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.restore();
        roundRectPath(ctx, 64, cardY, 760, cardH, 30);
        ctx.strokeStyle = tpl.cardBorder;
        ctx.lineWidth = 3;
        ctx.stroke();

        roundRectPath(ctx, 114, cardY - 32, 400, 64, 32);
        ctx.fillStyle = tpl.tabBg;
        ctx.fill();
        drawMedicalCross(ctx, 158, cardY, 26, tpl.tabAccent);
        ctx.fillStyle = '#ffffff';
        ctx.font = `800 28px ${fontBase}`;
        ctx.fillText('DOCTOR DETAILS', 194, cardY - 14);

        drawDoctorIllustration(ctx, 444, cardY + 185, 128, tpl);

        ctx.textAlign = 'center';
        ctx.fillStyle = tpl.primaryDark;
        ctx.font = `800 44px ${fontBase}`;
        let dy = wrapText(ctx, data.doctorName, 444, cardY + 345, 680, 52, 2);

        ctx.font = `700 25px ${fontBase}`;
        const qualW = Math.min(ctx.measureText(data.doctorQualification).width + 40, 660);
        roundRectPath(ctx, 444 - qualW / 2, dy + 10, qualW, 44, 12);
        ctx.fillStyle = tpl.accentSoft;
        ctx.fill();
        ctx.fillStyle = tpl.primaryDark;
        ctx.fillText(data.doctorQualification, 444, dy + 19, 640);
        dy += 74;

        if (data.clinicName) {
            ctx.fillStyle = '#1e293b';
            ctx.font = `700 28px ${fontBase}`;
            dy = wrapText(ctx, data.clinicName, 444, dy + 6, 680, 36, 2);
        }
        if (data.clinicContact) {
            ctx.fillStyle = '#475569';
            ctx.font = `500 24px ${fontBase}`;
            wrapText(ctx, data.clinicContact, 444, dy + 10, 680, 32, 2);
        }
        ctx.textAlign = 'left';

        // Connector between cards
        ctx.save();
        ctx.strokeStyle = tpl.accent;
        ctx.lineWidth = 4;
        ctx.setLineDash([8, 8]);
        ctx.beginPath();
        ctx.moveTo(824, cardY + 320);
        ctx.lineTo(930, cardY + 320);
        ctx.stroke();
        ctx.restore();
        drawLocationPin(ctx, 877, cardY + 318, tpl.accent, 1.35);

        // Right: Pharmacy Card (x: 930..1690, w: 760)
        ctx.save();
        ctx.shadowColor = 'rgba(15, 23, 42, 0.10)';
        ctx.shadowBlur = 26;
        ctx.shadowOffsetY = 10;
        roundRectPath(ctx, 930, cardY, 760, cardH, 30);
        ctx.fillStyle = '#ffffff';
        ctx.fill();
        ctx.restore();
        roundRectPath(ctx, 930, cardY, 760, cardH, 30);
        ctx.strokeStyle = tpl.cardBorder;
        ctx.lineWidth = 3;
        ctx.stroke();

        roundRectPath(ctx, 980, cardY - 32, 460, 64, 32);
        ctx.fillStyle = tpl.tabBg;
        ctx.fill();
        drawMedicalCross(ctx, 1024, cardY, 26, tpl.tabAccent);
        ctx.fillStyle = '#ffffff';
        ctx.font = `800 28px ${fontBase}`;
        ctx.fillText(pharmacies.length > 1 ? 'NEAREST PHARMACIES' : 'NEAREST PHARMACY', 1060, cardY - 14);

        if (pharmacies.length === 1) {
            const ph = pharmacies[0];
            drawPharmacyIllustration(ctx, 1185, cardY + 66, 250, 260, tpl);

            ctx.textAlign = 'center';
            ctx.fillStyle = tpl.primaryDark;
            ctx.font = `800 42px ${fontBase}`;
            let py = wrapText(ctx, ph.name, 1310, cardY + 356, 680, 50, 2);

            ctx.fillStyle = '#475569';
            ctx.font = `500 26px ${fontBase}`;
            py = wrapText(ctx, ph.address, 1310, py + 14, 680, 35, 3);

            if (ph.phone) {
                const phText = `Call: ${ph.phone}`;
                ctx.font = `700 25px ${fontBase}`;
                const pillW = Math.min(ctx.measureText(phText).width + 52, 520);
                roundRectPath(ctx, 1310 - pillW / 2, py + 18, pillW, 48, 14);
                ctx.fillStyle = tpl.accentSoft;
                ctx.fill();
                ctx.fillStyle = tpl.primaryDark;
                ctx.fillText(phText, 1310, py + 28, pillW - 24);
            }
            ctx.textAlign = 'left';
        } else if (pharmacies.length === 2) {
            drawPharmacyIllustration(ctx, 1200, cardY + 56, 220, 220, tpl);

            pharmacies.forEach((ph, idx) => {
                const startY = cardY + 305 + idx * 195;
                if (idx === 1) {
                    ctx.strokeStyle = '#e2e8f0';
                    ctx.lineWidth = 2;
                    ctx.beginPath();
                    ctx.moveTo(974, startY - 16);
                    ctx.lineTo(1646, startY - 16);
                    ctx.stroke();
                }
                roundRectPath(ctx, 974, startY, 36, 36, 10);
                ctx.fillStyle = tpl.accentSoft;
                ctx.fill();
                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `800 20px ${fontBase}`;
                ctx.fillText(String(idx + 1), 986, startY + 7);

                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `800 30px ${fontBase}`;
                let py = wrapText(ctx, ph.name, 1024, startY + 2, 620, 36, 1);

                ctx.fillStyle = '#475569';
                ctx.font = `500 22px ${fontBase}`;
                py = wrapText(ctx, ph.address, 1024, py + 8, 620, 28, 2);

                if (ph.phone) {
                    ctx.fillStyle = tpl.accent;
                    ctx.font = `700 22px ${fontBase}`;
                    wrapText(ctx, `Call: ${ph.phone}`, 1024, py + 6, 620, 26, 1);
                }
            });
        } else {
            drawPharmacyIllustration(ctx, 1215, cardY + 50, 190, 195, tpl);

            const pCardW = 326;
            const pCardH = 172;
            const pColX = [966, 1326];
            pharmacies.forEach((ph, idx) => {
                const col = idx % 2;
                const row = Math.floor(idx / 2);
                const x = pColX[col];
                const y = cardY + 270 + row * 190;

                roundRectPath(ctx, x, y, pCardW, pCardH, 16);
                ctx.fillStyle = '#f8fafc';
                ctx.fill();
                ctx.strokeStyle = '#e2e8f0';
                ctx.lineWidth = 2;
                ctx.stroke();

                roundRectPath(ctx, x + 12, y + 12, 28, 28, 8);
                ctx.fillStyle = tpl.accentSoft;
                ctx.fill();
                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `800 16px ${fontBase}`;
                ctx.fillText(String(idx + 1), x + 21, y + 17);

                ctx.fillStyle = tpl.primaryDark;
                ctx.font = `700 21px ${fontBase}`;
                let py = wrapText(ctx, ph.name, x + 48, y + 14, pCardW - 60, 26, 1);

                ctx.fillStyle = '#475569';
                ctx.font = `500 18px ${fontBase}`;
                py = wrapText(ctx, ph.address, x + 12, py + 8, pCardW - 24, 22, 2);

                if (ph.phone) {
                    ctx.fillStyle = tpl.accent;
                    ctx.font = `700 18px ${fontBase}`;
                    wrapText(ctx, `Ph: ${ph.phone}`, x + 12, Math.min(py + 6, y + pCardH - 30), pCardW - 24, 20, 1);
                }
            });
        }

        renderFooter(W, H, 1055 + extraH, data, tpl, fontBase);
        return canvas.toDataURL('image/png');
    }

    function collectFormData(withPlaceholders = false) {
        const rawPharmacies = Array.from(pharmaciesContainer.querySelectorAll('.pharmacy-item')).map((item, idx) => {
            const name = item.querySelector('.pharmacy-name').value.trim();
            const address = item.querySelector('.pharmacy-address').value.trim();
            const phone = item.querySelector('.pharmacy-phone').value.trim();
            return {
                name: name || (withPlaceholders ? `Pharmacy ${idx + 1} Name` : ''),
                address: address || (withPlaceholders ? 'Pharmacy Address / Landmark' : ''),
                phone,
            };
        });

        const docName = document.getElementById('doctor_name').value.trim();
        const docQual = document.getElementById('doctor_qualification').value.trim();
        const clinicName = document.getElementById('clinic_name').value.trim();
        const clinicContact = document.getElementById('clinic_contact').value.trim();
        const orgName = document.getElementById('org_name').value.trim();

        return {
            doctorName: docName || (withPlaceholders ? 'Dr. Doctor Name' : ''),
            doctorQualification: docQual || (withPlaceholders ? 'Qualification / Specialization' : ''),
            clinicName: clinicName || (withPlaceholders && !docName ? 'Clinic / Hospital Name' : ''),
            clinicContact: clinicContact || (withPlaceholders && !docName ? 'Clinic Address & Phone' : ''),
            orgName,
            pharmacies: rawPharmacies,
        };
    }

    function getFieldError(el) {
        const val = el.value.trim();
        const id = el.id;

        if (id === 'doctor_name') {
            if (!val) return 'Doctor Name is required.';
            if (val.length < 2) return 'Doctor Name must be at least 2 characters.';
            if (!/[a-zA-Z]/.test(val)) return 'Doctor Name must contain letters.';
        } else if (id === 'doctor_qualification') {
            if (!val) return 'Qualification / Specialization is required.';
            if (val.length < 2) return 'Qualification must be at least 2 characters.';
        } else if (id === 'clinic_name') {
            if (val && val.length < 2) return 'Clinic Name must be at least 2 characters.';
        } else if (id === 'clinic_contact') {
            if (val && val.length < 5) return 'Clinic Address & Phone must be at least 5 characters.';
        } else if (el.classList.contains('pharmacy-name')) {
            if (!val) return 'Pharmacy Name is required.';
            if (val.length < 2) return 'Pharmacy Name must be at least 2 characters.';
        } else if (el.classList.contains('pharmacy-address')) {
            if (!val) return 'Pharmacy Address / Landmark is required.';
            if (val.length < 5) return 'Pharmacy Address must be at least 5 characters.';
        } else if (el.classList.contains('pharmacy-phone')) {
            if (val) {
                const digitsOnly = val.replace(/\D/g, '');
                if (!/^[+]?[0-9\s\-()]{7,18}$/.test(val) || digitsOnly.length < 7) {
                    return 'Enter a valid 7–18 digit phone number (e.g. +91 98200 54321).';
                }
            }
        }
        return '';
    }

    function setFieldError(el, message) {
        let errNode = el.parentElement.querySelector('.field-error-msg');
        if (message) {
            el.classList.add('border-red-500', 'focus:border-red-600');
            el.classList.remove('border-slate-300');
            if (!errNode) {
                errNode = document.createElement('p');
                errNode.className = 'field-error-msg mt-1 text-xs font-medium text-red-600';
                el.parentElement.appendChild(errNode);
            }
            errNode.textContent = message;
        } else {
            el.classList.remove('border-red-500', 'focus:border-red-600');
            el.classList.add('border-slate-300');
            if (errNode) errNode.remove();
        }
    }

    function validateAllFields(showErrors = false) {
        const fields = form.querySelectorAll('input[type="text"], input[type="tel"], textarea');
        let allValid = true;
        let firstInvalid = null;

        fields.forEach((el) => {
            const err = getFieldError(el);
            if (err) {
                allValid = false;
                if (!firstInvalid) firstInvalid = el;
            }
            if (showErrors || el.dataset.touched === '1') {
                setFieldError(el, err);
            }
        });

        if (showErrors && firstInvalid) {
            firstInvalid.focus();
        }
        return allValid;
    }

    let liveRenderTimer = null;
    async function updateLivePreview() {
        lastStoredImagePath = null;
        const previewData = collectFormData(true);
        lastFormData = previewData;
        try {
            generatedDataUrl = await renderCanvas(previewData);
            previewImg.src = generatedDataUrl;
            emptyPreview.classList.add('hidden');
            printArea.classList.remove('hidden');

            const isValid = validateAllFields(false);
            btnDownload.disabled = !isValid;
            btnPrint.disabled = !isValid;

            if (isValid) {
                const strictData = collectFormData(false);
                lastGeneratedMeta = {
                    doctorName: strictData.doctorName,
                    doctorQualification: strictData.doctorQualification,
                    clinicName: strictData.clinicName,
                    clinicContact: strictData.clinicContact,
                    orgName: strictData.orgName,
                    pharmacies: strictData.pharmacies,
                    pharmacyName: strictData.pharmacies.map((p) => p.name).join(', ').slice(0, 255),
                    primaryPharmacyName: strictData.pharmacies[0].name,
                };
            }
        } catch (_) {
            // Ignore transient render errors during typing
        }
    }

    form.addEventListener('input', (e) => {
        if (e.target && e.target.matches('input, textarea')) {
            e.target.dataset.touched = '1';
        }
        clearTimeout(liveRenderTimer);
        liveRenderTimer = setTimeout(updateLivePreview, 60);
    });

    // Render live preview immediately on page load
    updateLivePreview();

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        hideBanner();

        if (!validateAllFields(true)) {
            showBanner('Please fix the highlighted fields before generating.', 'error');
            return;
        }

        const data = collectFormData(false);
        const combinedPharmacyNames = data.pharmacies.map((p) => p.name).join(', ').slice(0, 255);

        try {
            generatedDataUrl = await renderCanvas(data);
            lastFormData = data;
            lastGeneratedMeta = {
                doctorName: data.doctorName,
                doctorQualification: data.doctorQualification,
                clinicName: data.clinicName,
                clinicContact: data.clinicContact,
                orgName: data.orgName,
                pharmacies: data.pharmacies,
                pharmacyName: combinedPharmacyNames,
                primaryPharmacyName: data.pharmacies[0].name,
            };

            previewImg.src = generatedDataUrl;
            emptyPreview.classList.add('hidden');
            printArea.classList.remove('hidden');
            btnDownload.disabled = false;
            btnPrint.disabled = false;

            const logged = await logAction('Generated');
            if (logged) {
                showBanner('Promotional poster generated & logged successfully.', 'success');
            }
        } catch (err) {
            showBanner(err.message || 'Unable to generate image.', 'error');
        }
    });

    btnDownload.addEventListener('click', async () => {
        if (!generatedDataUrl || !validateAllFields(true)) return;
        const filename = `${sanitizeFilename(lastGeneratedMeta.doctorName)}_${sanitizeFilename(lastGeneratedMeta.primaryPharmacyName || lastGeneratedMeta.pharmacyName)}.png`;
        const link = document.createElement('a');
        link.href = generatedDataUrl;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        link.remove();

        await logAction('Downloaded');
        showBanner(`Downloaded ${filename}`, 'success');
    });

    btnPrint.addEventListener('click', async () => {
        if (!generatedDataUrl || !validateAllFields(true)) return;
        printOnlyImg.src = generatedDataUrl;
        await logAction('Printed');
        window.print();
    });

    btnReset.addEventListener('click', () => {
        form.reset();
        form.querySelectorAll('input, textarea').forEach((el) => {
            delete el.dataset.touched;
            setFieldError(el, '');
        });
        const extraItems = pharmaciesContainer.querySelectorAll('.pharmacy-item:not(:first-child)');
        extraItems.forEach((el) => el.remove());
        refreshPharmacyLabels();
        doctorPhotoInput.value = '';
        doctorPhotoImg = null;
        doctorPhotoThumb.removeAttribute('src');
        doctorPhotoThumb.classList.add('hidden');
        btnClearPhoto.classList.add('hidden');
        lastGeneratedMeta = { doctorName: '', pharmacyName: '', primaryPharmacyName: '' };
        hideBanner();
        updateLivePreview();
    });
})();
</script>
@endpush
