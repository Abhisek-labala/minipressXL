@extends('layouts.app')

@section('title', 'Evonile — Create Availability Poster')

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
                <img src="{{ asset('images/evonil_logo.png') }}" alt="Evonile" class="h-12 w-auto object-contain">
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
                    {{-- Brand Logos Multi-Select Dropdown (Max 3) --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="block text-xs font-bold uppercase tracking-wider text-slate-500">Brand Logos</span>
                            <span id="brand-logo-count" class="text-[11px] font-semibold text-[#EC008C]">1 / 3 selected</span>
                        </div>
                        <div class="relative" id="brand-dropdown-wrapper">
                            <button type="button" id="brand-dropdown-btn"
                                class="w-full flex items-center justify-between gap-2 rounded-xl border border-slate-300 bg-white hover:border-[#EC008C]/60 px-3.5 py-2.5 text-sm text-slate-800 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 focus:outline-none transition cursor-pointer">
                                <span id="brand-dropdown-label" class="truncate text-left font-medium">
                                    {{ optional($brandLogos->firstWhere('id', $defaultBrandId))->name ?? 'Select Brand Logos' }}
                                </span>
                                <svg class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div id="brand-dropdown-menu"
                                class="hidden absolute left-0 right-0 mt-1.5 z-30 rounded-xl border border-slate-200 bg-white shadow-xl py-1.5 max-h-60 overflow-y-auto">
                                @forelse ($brandLogos as $brandLogo)
                                    <label class="flex items-center gap-3 px-3.5 py-2 hover:bg-slate-50 cursor-pointer select-none">
                                        <input type="checkbox"
                                            name="brand_logo_ids[]"
                                            value="{{ $brandLogo->id }}"
                                            data-brand-name="{{ $brandLogo->name }}"
                                            @checked($brandLogo->id === $defaultBrandId)
                                            class="brand-logo-checkbox h-4 w-4 rounded border-slate-300 text-[#EC008C] focus:ring-[#EC008C]">
                                        <img src="{{ $brandLogo->image_url }}" alt="{{ $brandLogo->name }}"
                                            class="h-6 w-12 object-contain shrink-0 bg-white rounded border border-slate-100 p-0.5">
                                        <span class="text-sm font-medium text-slate-800 truncate">{{ $brandLogo->name }}</span>
                                    </label>
                                @empty
                                    <div class="px-3.5 py-2.5 text-xs text-slate-500">No active brand logos configured.</div>
                                @endforelse
                                <div class="px-3.5 pt-1.5 pb-1 border-t border-slate-100 text-[11px] text-slate-400">
                                    Select up to 3 brand logos to display on the poster.
                                </div>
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
                                <label for="doctor_pincode" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                                    Pincode <span class="text-red-500">*</span>
                                </label>
                                <input id="doctor_pincode" name="doctor_pincode" type="text" inputmode="numeric" required maxlength="6" pattern="^[0-9]{6}$" title="Enter a valid 6-digit pincode" placeholder="e.g. 400001"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition">
                            </div>
                        </div>
                    </div>

                    {{-- Nearest Pharmacy Details --}}
                    <div>
                        <div class="flex items-center justify-between gap-2 pb-2.5 mb-4 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-[#EC008C]/10 text-[#EC008C] flex items-center justify-center text-xs font-bold">2</span>
                                <div>
                                    <h2 class="text-base font-bold text-slate-900 leading-tight">Nearest Pharmacies</h2>
                                    <p class="text-[11px] font-medium text-slate-500">Min 4, Max 6 pharmacies</p>
                                </div>
                            </div>
                            <button type="button" id="btn-add-pharmacy"
                                class="inline-flex items-center gap-1 rounded-lg bg-[#fdf2f8] hover:bg-[#fce7f3] text-[#EC008C] border border-[#EC008C]/25 px-3 py-1.5 text-xs font-semibold transition cursor-pointer">
                                + Add Pharmacy
                            </button>
                        </div>

                        <div id="pharmacies-container" class="space-y-4">
                            @for ($i = 0; $i < 4; $i++)
                                <div class="pharmacy-item rounded-xl border border-slate-200 bg-slate-50/70 p-4 space-y-3" data-index="{{ $i }}">
                                    <div class="flex items-center justify-between">
                                        <span class="pharmacy-label text-xs font-bold uppercase tracking-wider text-emerald-700">Pharmacy {{ $i + 1 }}</span>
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

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-slate-600 mb-1">
                                                Pincode <span class="text-red-500">*</span>
                                            </label>
                                            <input name="pharmacy_pincode[]" type="text" inputmode="numeric" required maxlength="6" pattern="^[0-9]{6}$" title="Enter a valid 6-digit pincode" placeholder="e.g. 400001"
                                                class="pharmacy-pincode w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 focus:outline-none transition">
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
                            @endfor
                        </div>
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
                        <p class="text-xs text-slate-500 mt-1">Fill in the details and click <strong>Generate Image</strong>.</p>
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
                                        <img src="{{ route('employee.my-image', $log) }}" alt="{{ $log->formatted_log_id }}" loading="eager" decoding="async" class="h-full w-full object-contain p-2 group-hover:scale-105 transition">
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
                    <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                        <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600">
                            <span>Show</span>
                            <select id="emp-hist-dt-length"
                                class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                <option value="10" selected>10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="-1">All</option>
                            </select>
                            <span>entries</span>
                        </label>
                        <input type="search" id="emp-hist-dt-search" placeholder="Search log ID, doctor, pharmacy..."
                            class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                    </div>

                    <div class="overflow-x-auto">
                        <table id="emp-hist-datatable" class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 select-none">
                                <tr>
                                    <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A] whitespace-nowrap" data-sort="id">
                                        <span class="inline-flex items-center gap-1">Log ID <span class="dt-sort-ind text-slate-400" data-col="id">&#8597;</span></span>
                                    </th>
                                    <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A]" data-sort="doctor">
                                        <span class="inline-flex items-center gap-1">Doctor Details <span class="dt-sort-ind text-slate-400" data-col="doctor">&#8597;</span></span>
                                    </th>
                                    <th class="px-4 py-3">Pharmacy Details</th>
                                    <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A] whitespace-nowrap" data-sort="action">
                                        <span class="inline-flex items-center gap-1">Action Taken <span class="dt-sort-ind text-slate-400" data-col="action">&#8597;</span></span>
                                    </th>
                                    <th class="px-4 py-3 whitespace-nowrap">Poster</th>
                                    <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A] whitespace-nowrap" data-sort="timestamp">
                                        <span class="inline-flex items-center gap-1">Timestamp <span class="dt-sort-ind text-slate-400" data-col="timestamp">&#8597;</span></span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody id="emp-hist-dt-body" class="divide-y divide-slate-100 bg-white">
                                @foreach ($myLogs as $log)
                                    @php
                                        $badge = match ($log->action_taken) {
                                            'Generated' => 'bg-blue-100 text-blue-800',
                                            'Downloaded' => 'bg-emerald-100 text-emerald-800',
                                            'Printed' => 'bg-amber-100 text-amber-800',
                                            default => 'bg-slate-100 text-slate-700',
                                        };
                                        $phSearch = is_array($log->pharmacies_details)
                                            ? collect($log->pharmacies_details)->map(fn ($p) => ($p['name'] ?? '').' '.($p['address'] ?? '').' '.($p['pincode'] ?? '').' '.($p['phone'] ?? ''))->implode(' ')
                                            : ($log->pharmacy_name ?? '');
                                        $rowSearch = strtolower(trim(implode(' ', [
                                            $log->formatted_log_id,
                                            $log->doctor_name,
                                            $log->doctor_qualification,
                                            $log->clinic_name,
                                            $log->clinic_contact,
                                            $log->doctor_pincode,
                                            $phSearch,
                                            $log->action_taken,
                                        ])));
                                    @endphp
                                    <tr class="dt-row hover:bg-slate-50/70 align-top"
                                        data-id="{{ $log->id }}"
                                        data-doctor="{{ strtolower($log->doctor_name ?? '') }}"
                                        data-action="{{ strtolower($log->action_taken ?? '') }}"
                                        data-timestamp="{{ $log->created_at?->timestamp ?? 0 }}"
                                        data-search="{{ $rowSearch }}">
                                        <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700 whitespace-nowrap">{{ $log->formatted_log_id }}</td>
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
                                            @if ($log->doctor_pincode)
                                                <div class="text-xs font-medium text-slate-600">PIN: {{ $log->doctor_pincode }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-slate-800 min-w-[220px]">
                                            @if (is_array($log->pharmacies_details) && count($log->pharmacies_details) > 0)
                                                <div class="space-y-1.5 max-h-40 overflow-y-auto pr-1">
                                                    @foreach ($log->pharmacies_details as $pIdx => $ph)
                                                        <div class="text-xs {{ $pIdx > 0 ? 'pt-1.5 border-t border-slate-100' : '' }}">
                                                            <div class="font-semibold text-slate-900">{{ count($log->pharmacies_details) > 1 ? ($pIdx + 1).'. ' : '' }}{{ $ph['name'] ?? '' }}</div>
                                                            @if (! empty($ph['address']))
                                                                <div class="text-slate-600">{{ $ph['address'] }}</div>
                                                            @endif
                                                            @if (! empty($ph['pincode']))
                                                                <div class="text-slate-500 font-medium">PIN: {{ $ph['pincode'] }}</div>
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
                                        <td class="px-4 py-3 whitespace-nowrap">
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
                                                        <img src="{{ route('employee.my-image', $log) }}" alt="{{ $log->formatted_log_id }}" loading="eager" decoding="async" class="w-full h-full object-cover">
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
                                @endforeach
                                <tr id="emp-hist-dt-empty" class="{{ $myLogs->isEmpty() ? '' : 'hidden' }}">
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">No activity recorded yet.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3 bg-slate-50/70 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                        <p id="emp-hist-dt-info" class="font-medium">Showing 0 of 0 entries</p>
                        <div id="emp-hist-dt-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                    </div>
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
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const TEMPLATES = [
        {
            id: 'evonile-crimson',
            name: 'Evonile Crimson',
            short: 'Crimson',
            swatch: 'from-[#590116] to-[#C40C38]',
            bgTop: '#ffffff',
            bgBottom: '#ffffff',
            wave1: '#9E072A',
            wave2: '#590116',
            primaryDark: '#1E2430',
            evonileNavy: '#1D1B5A',
            evonileMagenta: '#EC008C',
            accent: '#C40C38',
            accentDark: '#590116',
            accentMid: '#8F0626',
            accentSoft: '#fce7f3',
            cardBorder: '#B80C32',
            tabBg: '#590116',
            tabAccent: '#C40C38',
            footerStart: '#590116',
            footerEnd: '#C40C38',
            headerStyle: 'crimson-ribbon',
        },
    ];

    let activeTemplateId = TEMPLATES[0].id;
    let generatedDataUrl = null;
    let lastStoredImagePath = null;
    let lastFormData = null;
    let lastGeneratedMeta = { doctorName: '', doctorQualification: '', doctorPincode: '', pharmacyName: '', primaryPharmacyName: '' };

    const brandLogoCatalog = @json($brandLogoCatalog);
    const defaultBrandLogoId = @json($defaultBrandId);
    const MAX_BRAND_LOGOS = 3;

    function computeLogoCrop(img) {
        try {
            const w = img.naturalWidth || img.width;
            const h = img.naturalHeight || img.height;
            if (!w || !h || w > 2500 || h > 2500) return null;
            const off = document.createElement('canvas');
            off.width = w;
            off.height = h;
            const octx = off.getContext('2d', { willReadFrequently: true });
            if (!octx) return null;
            octx.drawImage(img, 0, 0, w, h);
            const data = octx.getImageData(0, 0, w, h).data;
            let minX = w, minY = h, maxX = -1, maxY = -1;
            for (let y = 0; y < h; y++) {
                const rowOffset = y * w * 4;
                for (let x = 0; x < w; x++) {
                    const i = rowOffset + x * 4;
                    const a = data[i + 3];
                    if (a > 12 && (data[i] < 245 || data[i + 1] < 245 || data[i + 2] < 245)) {
                        if (x < minX) minX = x;
                        if (x > maxX) maxX = x;
                        if (y < minY) minY = y;
                        if (y > maxY) maxY = y;
                    }
                }
            }
            if (maxX <= minX || maxY <= minY) return null;
            return { sx: minX, sy: minY, sw: maxX - minX + 1, sh: maxY - minY + 1 };
        } catch (_) {
            return null;
        }
    }

    const brandLogoAssets = new Map();
    const brandLogoReady = Promise.all(brandLogoCatalog.map((item) => new Promise((resolve) => {
        const img = new Image();
        const entry = { ...item, img, loaded: false, crop: null };
        img.onload = () => {
            entry.loaded = true;
            entry.crop = computeLogoCrop(img);
            resolve(true);
            if (typeof updateLivePreview === 'function') updateLivePreview();
        };
        img.onerror = () => resolve(false);
        img.src = item.image_url;
        brandLogoAssets.set(String(item.id), entry);
    })));

    const brandDropdownWrapper = document.getElementById('brand-dropdown-wrapper');
    const brandDropdownBtn = document.getElementById('brand-dropdown-btn');
    const brandDropdownMenu = document.getElementById('brand-dropdown-menu');
    const brandDropdownLabel = document.getElementById('brand-dropdown-label');
    const brandLogoCount = document.getElementById('brand-logo-count');
    const brandCheckboxes = Array.from(document.querySelectorAll('.brand-logo-checkbox'));

    function getSelectedBrandLogos() {
        return brandCheckboxes
            .filter((cb) => cb.checked)
            .slice(0, MAX_BRAND_LOGOS)
            .map((cb) => brandLogoAssets.get(String(cb.value)))
            .filter(Boolean);
    }

    function syncBrandDropdownUI() {
        const checked = brandCheckboxes.filter((cb) => cb.checked);
        const atLimit = checked.length >= MAX_BRAND_LOGOS;

        brandCheckboxes.forEach((cb) => {
            cb.disabled = atLimit && !cb.checked;
            const row = cb.closest('label');
            if (row) {
                row.classList.toggle('opacity-50', cb.disabled);
                row.classList.toggle('cursor-not-allowed', cb.disabled);
            }
        });

        if (brandLogoCount) {
            brandLogoCount.textContent = `${checked.length} / ${MAX_BRAND_LOGOS} selected`;
        }
        if (brandDropdownLabel) {
            brandDropdownLabel.textContent = checked.length > 0
                ? checked.map((cb) => cb.dataset.brandName).join(', ')
                : 'Select Brand Logos (optional)';
        }
    }

    if (brandDropdownBtn && brandDropdownMenu) {
        brandDropdownBtn.addEventListener('click', () => {
            brandDropdownMenu.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
            if (brandDropdownWrapper && !brandDropdownWrapper.contains(e.target)) {
                brandDropdownMenu.classList.add('hidden');
            }
        });
    }

    brandCheckboxes.forEach((cb) => {
        cb.addEventListener('change', () => {
            const checked = brandCheckboxes.filter((el) => el.checked);
            if (checked.length > MAX_BRAND_LOGOS) {
                cb.checked = false;
            }
            syncBrandDropdownUI();
            if (typeof updateLivePreview === 'function') updateLivePreview();
        });
    });

    syncBrandDropdownUI();

    const evonileLogoImg = new Image();
    let evonileLogoLoaded = false;
    const evonileLogoReady = new Promise((resolve) => {
        evonileLogoImg.onload = () => {
            evonileLogoLoaded = true;
            resolve(true);
            if (typeof updateLivePreview === 'function') updateLivePreview();
        };
        evonileLogoImg.onerror = () => resolve(false);
        evonileLogoImg.src = "{{ asset('images/evonil_logo.png') }}";
    });

    function drawEvonileLogo(c, cx, topY, tpl) {
        if (evonileLogoLoaded && evonileLogoImg.width > 0 && evonileLogoImg.height > 0) {
            c.save();
            const maxW = 240;
            const maxH = 168;
            const scale = Math.min(maxW / evonileLogoImg.width, maxH / evonileLogoImg.height);
            const drawW = evonileLogoImg.width * scale;
            const drawH = evonileLogoImg.height * scale;
            c.drawImage(evonileLogoImg, cx - drawW / 2, topY, drawW, drawH);
            c.restore();
            return;
        }
        const navy = tpl.evonileNavy || '#1D1B5A';
        const magenta = tpl.evonileMagenta || '#EC008C';
        c.save();
        // Tilted 3x3 diamond dot-matrix mark
        const dotCoords = [
            { dx: 0, dy: -2, color: navy },
            { dx: -1, dy: -1, color: navy },
            { dx: 1, dy: -1, color: magenta },
            { dx: -2, dy: 0, color: magenta },
            { dx: 0, dy: 0, color: navy },
            { dx: 2, dy: 0, color: navy },
            { dx: -1, dy: 1, color: navy },
            { dx: 1, dy: 1, color: magenta },
            { dx: 0, dy: 2, color: navy },
            { dx: 0, dy: -3, color: magenta },
            { dx: -1, dy: -2, color: navy },
            { dx: 1, dy: -2, color: navy },
        ];
        const stepX = 13;
        const stepY = 12;
        const markCy = topY + 34;
        dotCoords.forEach((pt) => {
            c.fillStyle = pt.color;
            c.beginPath();
            c.arc(cx + pt.dx * stepX, markCy + pt.dy * stepY, 5.5, 0, Math.PI * 2);
            c.fill();
        });

        c.textAlign = 'center';
        c.textBaseline = 'top';
        c.fillStyle = navy;
        c.font = '800 54px "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif';
        c.fillText('Evonile', cx, topY + 74);

        c.fillStyle = '#334155';
        c.font = '500 18px "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif';
        c.fillText('Where potential peaks', cx, topY + 136);
        c.restore();
    }

    function drawSingleBrandLogo(c, entry, x, y, w, h, tpl) {
        if (entry && entry.loaded && entry.img.width > 0 && entry.img.height > 0) {
            c.save();
            const sx = entry.crop ? entry.crop.sx : 0;
            const sy = entry.crop ? entry.crop.sy : 0;
            const sw = entry.crop ? entry.crop.sw : entry.img.width;
            const sh = entry.crop ? entry.crop.sh : entry.img.height;
            const scale = Math.min(w / sw, h / sh);
            const drawW = sw * scale;
            const drawH = sh * scale;
            c.drawImage(
                entry.img,
                sx,
                sy,
                sw,
                sh,
                x + (w - drawW) / 2,
                y + (h - drawH) / 2,
                drawW,
                drawH
            );
            c.restore();
            return true;
        }
        if (entry && entry.name) {
            c.save();
            c.fillStyle = tpl.primaryDark;
            c.textAlign = 'center';
            c.textBaseline = 'middle';
            c.font = '800 34px "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif';
            c.fillText(entry.name, x + w / 2, y + h / 2, w);
            c.restore();
            return true;
        }
        return false;
    }

    function drawSelectedBrandLogos(c, W, tpl) {
        const selected = getSelectedBrandLogos();
        if (selected.length === 0) return;

        // First logo sits immediately to the right of the vertical crimson divider
        if (selected.length === 1) {
            drawSingleBrandLogo(c, selected[0], 404, 62, 460, 174, tpl);
            return;
        }

        // Primary logo next to divider
        drawSingleBrandLogo(c, selected[0], 400, 64, 420, 168, tpl);

        // Additional logos stacked neatly on the right side
        if (selected.length === 2) {
            drawSingleBrandLogo(c, selected[1], W - 300, 128, 240, 96, tpl);
        } else {
            drawSingleBrandLogo(c, selected[1], W - 300, 88, 240, 86, tpl);
            drawSingleBrandLogo(c, selected[2], W - 300, 196, 240, 86, tpl);
        }
    }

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

    const MIN_PHARMACIES = 4;
    const MAX_PHARMACIES = 6;

    function refreshPharmacyLabels() {
        const items = pharmaciesContainer.querySelectorAll('.pharmacy-item');
        items.forEach((item, idx) => {
            item.dataset.index = String(idx);
            item.querySelector('.pharmacy-label').textContent = `Pharmacy ${idx + 1}`;
            const removeBtn = item.querySelector('.btn-remove-pharmacy');
            removeBtn.classList.toggle('hidden', items.length <= MIN_PHARMACIES);
        });
        const atMax = items.length >= MAX_PHARMACIES;
        btnAddPharmacy.disabled = atMax;
        btnAddPharmacy.classList.toggle('opacity-50', atMax);
        btnAddPharmacy.classList.toggle('cursor-not-allowed', atMax);
        btnAddPharmacy.classList.toggle('cursor-pointer', !atMax);
        btnAddPharmacy.title = atMax ? 'Maximum 6 pharmacies allowed' : '';
    }

    refreshPharmacyLabels();

    btnAddPharmacy.addEventListener('click', () => {
        const items = pharmaciesContainer.querySelectorAll('.pharmacy-item');
        if (items.length >= MAX_PHARMACIES) return;
        const clone = items[0].cloneNode(true);
        clone.querySelectorAll('input, textarea').forEach((el) => {
            el.value = '';
            delete el.dataset.touched;
            setFieldError(el, '');
        });
        pharmaciesContainer.appendChild(clone);
        refreshPharmacyLabels();
        if (typeof updateLivePreview === 'function') updateLivePreview();
    });

    pharmaciesContainer.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.btn-remove-pharmacy');
        if (!removeBtn) return;
        const items = pharmaciesContainer.querySelectorAll('.pharmacy-item');
        if (items.length <= MIN_PHARMACIES) return;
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
                doctor_pincode: lastGeneratedMeta.doctorPincode,
                pharmacy_name: lastGeneratedMeta.pharmacyName,
                pharmacies: lastGeneratedMeta.pharmacies,
                org_name: lastGeneratedMeta.orgName,
                action_taken: actionTaken,
                image_data: lastStoredImagePath ? null : (canvas.toDataURL('image/webp', 0.80) || generatedDataUrl),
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
        await Promise.all([brandLogoReady, evonileLogoReady]);
        if (document.fonts && document.fonts.ready) {
            await document.fonts.ready;
        }

        const tpl = TEMPLATES.find((item) => item.id === activeTemplateId) || TEMPLATES[0];
        return renderPortrait(data, tpl);
    }

    function drawCrimsonNumberCircle(c, cx, cy, num, tpl, fontBase) {
        c.save();
        c.fillStyle = tpl.accent;
        c.beginPath();
        c.arc(cx, cy, 33, 0, Math.PI * 2);
        c.fill();

        c.fillStyle = '#ffffff';
        c.font = `800 33px ${fontBase}`;
        c.textAlign = 'center';
        c.textBaseline = 'middle';
        c.fillText(String(num), cx, cy + 1);
        c.restore();
    }

    function drawCrimsonRibbonBanner(c, W, bannerY, bannerH, selectedBrands, tpl, fontBase) {
        c.save();
        c.beginPath();
        c.rect(0, bannerY, W, bannerH);
        c.clip();

        // Rich deep burgundy-to-crimson base gradient
        const grad = c.createLinearGradient(0, bannerY, W, bannerY + bannerH);
        grad.addColorStop(0, '#520114');
        grad.addColorStop(0.55, '#8F0626');
        grad.addColorStop(1, '#5A0116');
        c.fillStyle = grad;
        c.fillRect(0, bannerY, W, bannerH);

        // Soft glossy highlight sweep
        const glow = c.createRadialGradient(W * 0.72, bannerY + bannerH * 0.25, 20, W * 0.72, bannerY + bannerH * 0.5, 420);
        glow.addColorStop(0, 'rgba(224, 30, 72, 0.38)');
        glow.addColorStop(1, 'rgba(82, 1, 20, 0)');
        c.fillStyle = glow;
        c.fillRect(0, bannerY, W, bannerH);

        // Concentric sweeping arcs on the right side
        const arcCx = W * 0.96;
        const arcCy = bannerY + bannerH + 175;
        const radii = [470, 385, 300, 215];
        radii.forEach((r, idx) => {
            const g = c.createRadialGradient(arcCx - 120, arcCy - 180, r * 0.15, arcCx, arcCy, r);
            g.addColorStop(0, idx % 2 === 0 ? '#78041E' : '#96092B');
            g.addColorStop(1, idx % 2 === 0 ? '#42000E' : '#5E0217');
            c.fillStyle = g;
            c.beginPath();
            c.arc(arcCx, arcCy, r, 0, Math.PI * 2);
            c.fill();

            c.strokeStyle = 'rgba(255, 165, 185, 0.38)';
            c.lineWidth = 2.5;
            c.beginPath();
            c.arc(arcCx, arcCy, r, 0, Math.PI * 2);
            c.stroke();
        });

        // Subtle sweeping curve crossing the right banner with a glowing white node
        const bP0 = { x: W * 0.62, y: bannerY + bannerH + 10 };
        const bP1 = { x: W * 0.72, y: bannerY + 60 };
        const bP2 = { x: W + 10, y: bannerY - 10 };
        c.strokeStyle = 'rgba(255, 195, 210, 0.45)';
        c.lineWidth = 2;
        c.beginPath();
        c.moveTo(bP0.x, bP0.y);
        c.quadraticCurveTo(bP1.x, bP1.y, bP2.x, bP2.y);
        c.stroke();

        // Exact point on the quadratic curve for the glowing white dot node
        const bt = 0.30;
        const bDotX = (1 - bt) * (1 - bt) * bP0.x + 2 * (1 - bt) * bt * bP1.x + bt * bt * bP2.x;
        const bDotY = (1 - bt) * (1 - bt) * bP0.y + 2 * (1 - bt) * bt * bP1.y + bt * bt * bP2.y;
        c.fillStyle = '#ffffff';
        c.beginPath();
        c.arc(bDotX, bDotY, 5.5, 0, Math.PI * 2);
        c.fill();

        c.restore();

        // Banner headline text
        const line1 = selectedBrands.length === 1
            ? `${selectedBrands[0].name} is available at`
            : 'Our brands are available at';
        const line2 = 'these nearby pharmacies';
        const fontSize = line1.length > 29 ? 43 : 49;

        c.save();
        c.fillStyle = '#ffffff';
        c.textAlign = 'left';
        c.textBaseline = 'top';
        c.font = `700 ${fontSize}px ${fontBase}`;
        c.fillText(line1, 70, bannerY + 42, W * 0.68);
        c.fillText(line2, 70, bannerY + 42 + fontSize + 10, W * 0.68);

        // Short white accent underline
        c.fillStyle = '#ffffff';
        c.fillRect(70, bannerY + bannerH - 42, 130, 5);
        c.restore();
    }

    function drawBottomConcentricPin(c, W, H, tpl) {
        const cx = W * 0.618;
        const cy = H - 148; // keeps the entire graphic comfortably below all 6 pharmacies

        const cubicPoint = (p0, p1, p2, p3, t) => {
            const mt = 1 - t;
            return {
                x: mt * mt * mt * p0.x + 3 * mt * mt * t * p1.x + 3 * mt * t * t * p2.x + t * t * t * p3.x,
                y: mt * mt * mt * p0.y + 3 * mt * mt * t * p1.y + 3 * mt * t * t * p2.y + t * t * t * p3.y,
            };
        };

        const drawHollowNode = (nx, ny, radius = 9) => {
            c.save();
            c.fillStyle = '#ffffff';
            c.strokeStyle = '#C41239';
            c.lineWidth = 2.8;
            c.beginPath();
            c.arc(nx, ny, radius, 0, Math.PI * 2);
            c.fill();
            c.stroke();
            c.restore();
        };

        const drawSolidWhiteDot = (nx, ny, radius = 6.5) => {
            c.save();
            c.fillStyle = '#ffffff';
            c.beginPath();
            c.arc(nx, ny, radius, 0, Math.PI * 2);
            c.fill();
            c.restore();
        };

        // Concentric layers (subtle oval compression to fit below 6 pharmacies while keeping round feel)
        const sy = 0.72;
        const outerR = 445;

        const layers = [
            { r: outerR, inner: '#B81136', outer: '#7D051F', stroke: null, lw: 0, shadow: false },
            { r: 325,    inner: '#C2143B', outer: '#850622', stroke: 'rgba(255, 255, 255, 0.85)', lw: 2.0, shadow: true },
            { r: 232,    inner: '#B20E33', outer: '#6E041B', stroke: 'rgba(255, 210, 220, 0.35)', lw: 1.5, shadow: true },
            { r: 162,    inner: '#C6163C', outer: '#8A0724', stroke: 'rgba(255, 255, 255, 0.85)', lw: 2.0, shadow: true },
            { r: 108,    inner: '#D11A42', outer: '#990829', stroke: 'rgba(255, 255, 255, 0.92)', lw: 2.2, shadow: true },
            { r: 62,     inner: '#D91D46', outer: '#A30A2E', stroke: 'rgba(255, 240, 244, 0.95)', lw: 1.8, shadow: true },
        ];

        // Define Curve A (left branch from bullseye ring down-left off canvas)
        const leftCurve = {
            p0: { x: 105, y: H + 8 },
            p1: { x: 255, y: H - 235 },
            p2: { x: 525, y: H - 285 },
            p3: { x: cx - 86, y: cy - 42 },
        };

        // Define Curve B (right branch from top of bullseye ring sweeping up-right off canvas)
        const rightCurve = {
            p0: { x: cx - 6, y: cy - 76 },
            p1: { x: cx + 95, y: H - 415 },
            p2: { x: cx + 315, y: H - 460 },
            p3: { x: W + 24, y: H - 315 },
        };

        const strokeOrbitalCurves = (color, lw) => {
            c.save();
            c.strokeStyle = color;
            c.lineWidth = lw;
            c.lineCap = 'round';
            c.beginPath();
            c.moveTo(leftCurve.p0.x, leftCurve.p0.y);
            c.bezierCurveTo(leftCurve.p1.x, leftCurve.p1.y, leftCurve.p2.x, leftCurve.p2.y, leftCurve.p3.x, leftCurve.p3.y);
            c.stroke();

            c.beginPath();
            c.moveTo(rightCurve.p0.x, rightCurve.p0.y);
            c.bezierCurveTo(rightCurve.p1.x, rightCurve.p1.y, rightCurve.p2.x, rightCurve.p2.y, rightCurve.p3.x, rightCurve.p3.y);
            c.stroke();
            c.restore();
        };

        c.save();

        // 1. Draw orbital curves in CRIMSON across the full white canvas first
        strokeOrbitalCurves('#C41239', 2.4);

        // 2. Draw concentric dome discs
        layers.forEach((layer) => {
            const ry = layer.r * sy;
            c.save();
            if (layer.shadow) {
                c.shadowColor = 'rgba(38, 0, 10, 0.45)';
                c.shadowBlur = 16;
                c.shadowOffsetY = 5;
            }
            const g = c.createRadialGradient(cx - layer.r * 0.16, cy - ry * 0.28, ry * 0.08, cx, cy, layer.r);
            g.addColorStop(0, layer.inner);
            g.addColorStop(1, layer.outer);
            c.fillStyle = g;
            c.beginPath();
            c.ellipse(cx, cy, layer.r, ry, 0, 0, Math.PI * 2);
            c.fill();
            c.restore();

            if (layer.stroke) {
                c.save();
                c.strokeStyle = layer.stroke;
                c.lineWidth = layer.lw;
                c.beginPath();
                c.ellipse(cx, cy, layer.r, ry, 0, 0, Math.PI * 2);
                c.stroke();
                c.restore();
            }
        });

        // 3. Re-draw the exact same orbital curves in WHITE clipped strictly INSIDE the outer red dome
        c.save();
        c.beginPath();
        c.ellipse(cx, cy, outerR, outerR * sy, 0, 0, Math.PI * 2);
        c.clip();
        strokeOrbitalCurves('rgba(255, 255, 255, 0.88)', 2.2);
        c.restore();

        // 4. Re-stamp the innermost bullseye circle + pin ON TOP so curves cleanly originate from its edge
        const core = layers[layers.length - 1];
        const coreRy = core.r * sy;
        c.save();
        c.shadowColor = 'rgba(38, 0, 10, 0.45)';
        c.shadowBlur = 14;
        c.shadowOffsetY = 4;
        const cg = c.createRadialGradient(cx - 10, cy - 12, 4, cx, cy, core.r);
        cg.addColorStop(0, core.inner);
        cg.addColorStop(1, core.outer);
        c.fillStyle = cg;
        c.beginPath();
        c.ellipse(cx, cy, core.r, coreRy, 0, 0, Math.PI * 2);
        c.fill();
        c.restore();

        c.save();
        c.strokeStyle = core.stroke;
        c.lineWidth = core.lw;
        c.beginPath();
        c.ellipse(cx, cy, core.r, coreRy, 0, 0, Math.PI * 2);
        c.stroke();
        c.restore();

        // 5. Place hollow white/crimson nodes and solid white dot EXACTLY on the Bezier curves
        const leftHollow = cubicPoint(leftCurve.p0, leftCurve.p1, leftCurve.p2, leftCurve.p3, 0.14);
        const leftSolid = cubicPoint(leftCurve.p0, leftCurve.p1, leftCurve.p2, leftCurve.p3, 0.56);
        const rightHollow = cubicPoint(rightCurve.p0, rightCurve.p1, rightCurve.p2, rightCurve.p3, 0.67);

        drawHollowNode(leftHollow.x, leftHollow.y, 9.5);
        drawSolidWhiteDot(leftSolid.x, leftSolid.y, 6.5);
        drawHollowNode(rightHollow.x, rightHollow.y, 9.5);

        // 6. Centered white location pin icon inside innermost bullseye disc
        const pinX = cx;
        const pinY = cy - 7;
        c.save();
        c.shadowColor = 'rgba(40, 0, 10, 0.42)';
        c.shadowBlur = 10;
        c.shadowOffsetY = 3;
        c.fillStyle = '#ffffff';
        c.beginPath();
        c.arc(pinX, pinY - 6, 18, Math.PI * 0.82, Math.PI * 0.18, false);
        c.quadraticCurveTo(pinX + 12, pinY + 14, pinX, pinY + 30);
        c.quadraticCurveTo(pinX - 12, pinY + 14, pinX - 18 * Math.cos(Math.PI * 0.18), pinY - 6 + 18 * Math.sin(Math.PI * 0.18));
        c.closePath();
        c.fill();
        c.restore();

        // Inner hole of pin
        c.fillStyle = '#B81136';
        c.beginPath();
        c.arc(pinX, pinY - 6, 7.8, 0, Math.PI * 2);
        c.fill();

        c.restore();
    }

    function renderPortrait(data, tpl) {
        const pharmacies = data.pharmacies || [];
        const W = 1240;
        const H = 1754;
        canvas.width = W;
        canvas.height = H;
        const fontBase = '"Plus Jakarta Sans", "Segoe UI", Arial, sans-serif';

        // 1. Crisp Pure White Background
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 0, W, H);

        // 2. Top Brand Row: Evonile (Left) | Crimson Divider | Brand Logo(s)
        drawEvonileLogo(ctx, 200, 62, tpl);

        ctx.fillStyle = tpl.cardBorder;
        ctx.fillRect(362, 74, 4, 162);

        const selectedBrands = getSelectedBrandLogos();
        drawSelectedBrandLogos(ctx, W, tpl);

        // 3. Doctor Details Section with Thick Crimson Left Bar
        const docBarX = 52;
        const docBarY = 290;
        const docTextX = 96;
        const docMaxW = selectedBrands.length > 1 ? 800 : 1080;

        ctx.textAlign = 'left';
        ctx.textBaseline = 'top';
        let dy = docBarY - 2;

        ctx.fillStyle = tpl.cardBorder;
        ctx.font = `800 54px ${fontBase}`;
        dy = wrapText(ctx, data.doctorName, docTextX, dy, docMaxW, 62, 2);

        if (data.clinicName) {
            ctx.fillStyle = '#1E2430';
            ctx.font = `600 36px ${fontBase}`;
            dy = wrapText(ctx, data.clinicName, docTextX, dy + 4, docMaxW, 44, 1);
        }

        if (data.doctorQualification) {
            ctx.fillStyle = '#334155';
            ctx.font = `600 28px ${fontBase}`;
            dy = wrapText(ctx, data.doctorQualification, docTextX, dy + 4, docMaxW, 36, 1);
        }

        const contactLine = [
            data.clinicContact,
            data.doctorPincode ? `PIN: ${data.doctorPincode}` : '',
        ].filter(Boolean).join(' • ');

        if (contactLine) {
            ctx.fillStyle = '#1E2430';
            ctx.font = `400 26px ${fontBase}`;
            dy = wrapText(ctx, contactLine, docTextX, dy + 8, docMaxW, 34, 2);
        }

        // Draw left crimson accent bar matching height of text block
        const docBarH = Math.max(170, dy - docBarY);
        ctx.fillStyle = tpl.accent;
        ctx.fillRect(docBarX, docBarY, 14, docBarH);

        // 4. Full-Width Crimson Ribbon Banner
        const bannerY = Math.max(524, docBarY + docBarH + 34);
        const bannerH = 204;
        drawCrimsonRibbonBanner(ctx, W, bannerY, bannerH, selectedBrands, tpl, fontBase);

        // 5. Nearest Pharmacies — Clean 2-Column Editorial List (No Cards/Boxes)
        const colX = [84, 646];
        const rowsPerCol = pharmacies.length <= 1 ? 1 : Math.ceil(pharmacies.length / 2);
        const startY = bannerY + bannerH + (rowsPerCol <= 2 ? 78 : 54);
        const rowStep = rowsPerCol <= 2 ? 192 : 162;

        pharmacies.forEach((ph, idx) => {
            const col = pharmacies.length === 1 ? 0 : Math.floor(idx / rowsPerCol);
            const row = pharmacies.length === 1 ? 0 : idx % rowsPerCol;
            const x = colX[col];
            const y = startY + row * rowStep;

            // Crimson Number Circle Badge
            drawCrimsonNumberCircle(ctx, x + 33, y + 36, idx + 1, tpl, fontBase);

            // Vertical Crimson Divider Line
            const divX = x + 90;
            const textX = x + 114;
            const maxTextW = 446;

            ctx.textAlign = 'left';
            ctx.textBaseline = 'top';
            ctx.fillStyle = '#1E2430';
            ctx.font = `800 31px ${fontBase}`;
            let py = wrapText(ctx, ph.name, textX, y, maxTextW, 38, 1);

            const addressWithPin = [
                ph.address,
                ph.pincode ? `PIN: ${ph.pincode}` : '',
            ].filter(Boolean).join(' - ');

            ctx.fillStyle = '#1E2430';
            ctx.font = `400 23px ${fontBase}`;
            py = wrapText(ctx, addressWithPin, textX, py + 4, maxTextW, 30, 2);

            if (ph.phone) {
                ctx.fillStyle = tpl.cardBorder;
                ctx.font = `500 25px ${fontBase}`;
                py = wrapText(ctx, `Call: ${ph.phone}`, textX, py + 6, maxTextW, 30, 1);
            }

            const dividerH = Math.max(106, py - y - 4);
            ctx.fillStyle = tpl.cardBorder;
            ctx.fillRect(divX, y + 2, 3.5, dividerH);
        });

        // 6. Bottom Concentric Burgundy Arcs + White Location Pin
        drawBottomConcentricPin(ctx, W, H, tpl);

        return canvas.toDataURL('image/png');
    }

    function collectFormData(withPlaceholders = false) {
        const rawPharmacies = Array.from(pharmaciesContainer.querySelectorAll('.pharmacy-item')).map((item, idx) => {
            const name = item.querySelector('.pharmacy-name').value.trim();
            const address = item.querySelector('.pharmacy-address').value.trim();
            const pincode = item.querySelector('.pharmacy-pincode').value.trim();
            const phone = item.querySelector('.pharmacy-phone').value.trim();
            return {
                name: name || (withPlaceholders ? `Pharmacy ${idx + 1} Name` : ''),
                address: address || (withPlaceholders ? 'Pharmacy Address / Landmark' : ''),
                pincode: pincode || (withPlaceholders ? '400001' : ''),
                phone,
            };
        });

        const docName = document.getElementById('doctor_name').value.trim();
        const docQual = document.getElementById('doctor_qualification').value.trim();
        const clinicName = document.getElementById('clinic_name').value.trim();
        const clinicContact = document.getElementById('clinic_contact').value.trim();
        const docPincode = document.getElementById('doctor_pincode').value.trim();

        return {
            doctorName: docName || (withPlaceholders ? 'Dr. Doctor Name' : ''),
            doctorQualification: docQual || (withPlaceholders && !docName ? 'Qualification / Specialization' : ''),
            clinicName: clinicName || (withPlaceholders && !docName ? 'Clinic / Hospital Name' : ''),
            clinicContact: clinicContact || (withPlaceholders && !docName ? 'Clinic Address & Phone' : ''),
            doctorPincode: docPincode || (withPlaceholders && !docName ? '400001' : ''),
            orgName: '',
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
        } else if (id === 'doctor_pincode') {
            if (!val) return 'Pincode is required.';
            if (!/^[0-9]{6}$/.test(val)) return 'Enter a valid 6-digit pincode.';
        } else if (el.classList.contains('pharmacy-name')) {
            if (!val) return 'Pharmacy Name is required.';
            if (val.length < 2) return 'Pharmacy Name must be at least 2 characters.';
        } else if (el.classList.contains('pharmacy-address')) {
            if (!val) return 'Pharmacy Address / Landmark is required.';
            if (val.length < 5) return 'Pharmacy Address must be at least 5 characters.';
        } else if (el.classList.contains('pharmacy-pincode')) {
            if (!val) return 'Pincode is required.';
            if (!/^[0-9]{6}$/.test(val)) return 'Enter a valid 6-digit pincode.';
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
                    doctorPincode: strictData.doctorPincode,
                    orgName: strictData.orgName,
                    pharmacies: strictData.pharmacies,
                    pharmacyName: strictData.pharmacies.map((p) => p.name).join(', ').slice(0, 255),
                    primaryPharmacyName: strictData.pharmacies[0].name,
                };
            }
        } catch (err) {
            console.error('Preview render error:', err);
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

        const pharmacyCount = pharmaciesContainer.querySelectorAll('.pharmacy-item').length;
        if (pharmacyCount < MIN_PHARMACIES || pharmacyCount > MAX_PHARMACIES) {
            showBanner(`Please add between ${MIN_PHARMACIES} and ${MAX_PHARMACIES} pharmacies.`, 'error');
            return;
        }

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
                doctorPincode: data.doctorPincode,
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
        brandCheckboxes.forEach((cb) => {
            cb.checked = String(cb.value) === String(defaultBrandLogoId);
        });
        syncBrandDropdownUI();
        form.querySelectorAll('input, textarea').forEach((el) => {
            delete el.dataset.touched;
            setFieldError(el, '');
        });
        const allItems = Array.from(pharmaciesContainer.querySelectorAll('.pharmacy-item'));
        allItems.slice(MIN_PHARMACIES).forEach((el) => el.remove());
        refreshPharmacyLabels();
        lastGeneratedMeta = { doctorName: '', doctorQualification: '', doctorPincode: '', pharmacyName: '', primaryPharmacyName: '' };
        hideBanner();
        updateLivePreview();
    });
})();

@if ($activeTab === 'history')
window.initEvonileDataTable({
    tbodyId: 'emp-hist-dt-body',
    emptyId: 'emp-hist-dt-empty',
    infoId: 'emp-hist-dt-info',
    paginationId: 'emp-hist-dt-pagination',
    searchId: 'emp-hist-dt-search',
    lengthId: 'emp-hist-dt-length',
    numericCols: ['id', 'timestamp'],
    defaultSortCol: 'timestamp',
    defaultSortDir: 'desc',
});
@endif
</script>
@endpush
