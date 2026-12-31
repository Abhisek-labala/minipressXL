@extends('layouts.app')

@section('title', 'Evonile — Admin Panel')

@section('content')
<div class="min-h-screen bg-slate-100 flex">
    {{-- Mobile Sidebar Backdrop --}}
    <div id="sidebar-backdrop" onclick="toggleSidebar(false)" class="hidden fixed inset-0 z-30 bg-slate-900/60 lg:hidden"></div>

    {{-- Left Sidebar Menu --}}
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1D1B5A] text-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-in-out shrink-0">
        {{-- Brand Logo Only --}}
        <div class="p-4 border-b border-white/10 flex items-center justify-between gap-2">
            <div class="bg-white rounded-xl px-3 py-2 shadow-sm w-full flex items-center justify-center">
                <img src="{{ asset('images/evonil_logo.png') }}" alt="Evonile" class="h-12 w-auto object-contain">
            </div>
            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden text-slate-400 hover:text-white p-1 cursor-pointer shrink-0">&times;</button>
        </div>

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
            <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Menu</p>

            <a href="{{ route('admin.dashboard', ['tab' => 'overview']) }}"
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'overview' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.dashboard', ['tab' => 'employees']) }}"
                class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'employees' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Employees
                </span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'employees' ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-300' }}">{{ $stats['total_employees'] }}</span>
            </a>

            <a href="{{ route('admin.dashboard', ['tab' => 'logs']) }}"
                class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'logs' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Activity Logs
                </span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'logs' ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-300' }}">{{ $stats['total_logs'] }}</span>
            </a>

            <a href="{{ route('admin.dashboard', ['tab' => 'gallery']) }}"
                class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'gallery' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Generated Posters
                </span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'gallery' ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-300' }}">{{ $stats['stored_images'] }}</span>
            </a>

            <a href="{{ route('admin.dashboard', ['tab' => 'brands']) }}"
                class="flex items-center justify-between gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'brands' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Brand Logos
                </span>
                <span class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'brands' ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-300' }}">{{ $stats['total_brand_logos'] }}</span>
            </a>
        </nav>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Bar --}}
        <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar(true)" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100 cursor-pointer" aria-label="Open Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1 class="text-base sm:text-lg font-bold text-slate-900">
                    @switch($activeTab)
                        @case('employees') Employee Management @break
                        @case('logs') Activity Tracking &amp; Reporting @break
                        @case('gallery') Generated Posters Gallery @break
                        @case('brands') Brand Logos Management @break
                        @default Dashboard Overview
                    @endswitch
                </h1>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-xs text-slate-500 hidden md:inline">{{ now()->format('D, d M Y') }}</span>
                <div class="relative" id="admin-menu-wrapper">
                    <button type="button" onclick="toggleAdminMenu()"
                        class="inline-flex items-center gap-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 px-3 py-1.5 text-left transition cursor-pointer">
                        <span class="w-7 h-7 rounded-lg bg-[#1D1B5A] text-white flex items-center justify-center text-xs font-bold">AD</span>
                        <span class="text-xs font-bold text-slate-800">Admin Portal</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div id="admin-menu-dropdown" class="hidden absolute right-0 mt-2 w-56 rounded-xl bg-white border border-slate-200 shadow-xl py-1.5 z-30">
                        <div class="px-4 py-2 border-b border-slate-100">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('admin.logout') }}" class="border-t border-slate-100 mt-1 pt-1">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
            {{-- TAB: OVERVIEW --}}
            @if ($activeTab === 'overview')
                <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Employees</p>
                        <p class="text-3xl font-bold text-[#1D1B5A] mt-1">{{ $stats['total_employees'] }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Active Employees</p>
                        <p class="text-3xl font-bold text-emerald-700 mt-1">{{ $stats['active_employees'] }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#EC008C]">Total Activity Logs</p>
                        <p class="text-3xl font-bold text-[#1D1B5A] mt-1">{{ $stats['total_logs'] }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                        <p class="text-xs font-semibold uppercase tracking-wider text-[#1D1B5A]">Stored Posters</p>
                        <p class="text-3xl font-bold text-[#EC008C] mt-1">{{ $stats['stored_images'] }}</p>
                    </div>
                </section>

                <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                        <h2 class="text-base font-bold text-slate-900">Recent Activity</h2>
                        <a href="{{ route('admin.dashboard', ['tab' => 'logs']) }}" class="text-xs font-semibold text-[#EC008C] hover:text-[#1D1B5A] transition">
                            View All Logs &rarr;
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600">
                                <tr>
                                    <th class="px-4 py-3">Log ID</th>
                                    <th class="px-4 py-3">Employee</th>
                                    <th class="px-4 py-3">Doctor</th>
                                    <th class="px-4 py-3">Pharmacy</th>
                                    <th class="px-4 py-3">Action</th>
                                    <th class="px-4 py-3">Timestamp</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @forelse ($recentLogs as $log)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700">{{ $log->formatted_log_id }}</td>
                                        <td class="px-4 py-3 text-slate-800">{{ $log->employee_name_snapshot }} <span class="text-xs text-slate-500">({{ $log->employee_id_snapshot }})</span></td>
                                        <td class="px-4 py-3 text-slate-800">{{ $log->doctor_name }}</td>
                                        <td class="px-4 py-3 text-slate-800">{{ $log->pharmacy_name }}</td>
                                        <td class="px-4 py-3 text-xs font-semibold text-slate-700">{{ $log->action_taken }}</td>
                                        <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $log->created_at?->timezone('Asia/Kolkata')->format('Y-m-d H:i:s') }} IST</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No activity recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif

            {{-- TAB: EMPLOYEES --}}
            @if ($activeTab === 'employees')
                <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-6 space-y-6">
                        @if (session('employee_success'))
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                                {{ session('employee_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        {{-- Create Employee Form --}}
                        <form method="POST" action="{{ route('admin.employees.store') }}" class="bg-slate-50 rounded-xl border border-slate-200 p-4">
                            @csrf
                            <h3 class="text-sm font-bold text-slate-800 mb-3">Add New Employee</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                                <div>
                                    <label for="new_employee_id" class="block text-xs font-semibold text-slate-600 mb-1">Employee ID *</label>
                                    <input id="new_employee_id" name="employee_id" type="text" required value="{{ old('employee_id') }}" placeholder="EMP-003"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                </div>
                                <div>
                                    <label for="new_full_name" class="block text-xs font-semibold text-slate-600 mb-1">Full Name *</label>
                                    <input id="new_full_name" name="full_name" type="text" required value="{{ old('full_name') }}" placeholder="Amit Kulkarni"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                </div>
                                <div>
                                    <label for="new_email_or_phone" class="block text-xs font-semibold text-slate-600 mb-1">Email / Phone</label>
                                    <input id="new_email_or_phone" name="email_or_phone" type="text" value="{{ old('email_or_phone') }}" placeholder="Optional"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                </div>
                                <div>
                                    <label for="new_region" class="block text-xs font-semibold text-slate-600 mb-1">Region / Territory</label>
                                    <input id="new_region" name="region" type="text" value="{{ old('region') }}" placeholder="Optional"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                </div>
                                <div class="flex items-center gap-2">
                                    <select name="is_active" aria-label="Initial Status" class="rounded-lg border border-slate-300 bg-white px-2.5 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    <button type="submit" class="flex-1 rounded-lg bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-semibold px-4 py-2 text-sm shadow-xs transition cursor-pointer">
                                        Create
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Search & Filter Employees --}}
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-center gap-3">
                            <input type="hidden" name="tab" value="employees">
                            <input type="text" name="emp_search" value="{{ $filters['emp_search'] }}" placeholder="Search by Employee ID or Name..."
                                class="w-full sm:w-64 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">

                            <select name="emp_status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                <option value="all" @selected($filters['emp_status'] === 'all')>All Statuses</option>
                                <option value="active" @selected($filters['emp_status'] === 'active')>Active Only</option>
                                <option value="inactive" @selected($filters['emp_status'] === 'inactive')>Inactive Only</option>
                            </select>

                            <button type="submit" class="rounded-lg bg-[#1D1B5A] hover:bg-[#14123E] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                                Search
                            </button>
                            @if ($filters['emp_search'] !== '' || $filters['emp_status'] !== 'all')
                                <a href="{{ route('admin.dashboard', ['tab' => 'employees']) }}" class="text-xs font-medium text-slate-500 hover:text-slate-800">Reset</a>
                            @endif
                        </form>

                        {{-- Employees DataTable --}}
                        <div class="rounded-xl border border-slate-200 overflow-hidden">
                            <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600">
                                    <label class="inline-flex items-center gap-2 font-semibold">
                                        <span>Show</span>
                                        <select id="emp-dt-length"
                                            class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                            <option value="10" selected>10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="-1">All</option>
                                        </select>
                                        <span>entries</span>
                                    </label>
                                    <select id="emp-dt-status"
                                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 focus:border-[#EC008C] outline-none">
                                        <option value="all">All Status</option>
                                        <option value="active">Active Only</option>
                                        <option value="inactive">Inactive Only</option>
                                    </select>
                                </div>
                                <div class="relative w-full sm:w-64">
                                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                                        fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
                                    </svg>
                                    <input type="search" id="emp-dt-search" placeholder="Search employees..."
                                        class="w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                </div>
                            </div>

                            <div class="overflow-x-auto">
                                <table id="emp-datatable" class="min-w-full divide-y divide-slate-200 text-sm">
                                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 select-none">
                                        <tr>
                                            <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A]" data-sort="empid">
                                                <span class="inline-flex items-center gap-1">Employee ID <span class="dt-sort-ind text-slate-400" data-col="empid">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A]" data-sort="name">
                                                <span class="inline-flex items-center gap-1">Full Name <span class="dt-sort-ind text-slate-400" data-col="name">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A]" data-sort="contact">
                                                <span class="inline-flex items-center gap-1">Email / Phone <span class="dt-sort-ind text-slate-400" data-col="contact">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A]" data-sort="region">
                                                <span class="inline-flex items-center gap-1">Region <span class="dt-sort-ind text-slate-400" data-col="region">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A]" data-sort="status">
                                                <span class="inline-flex items-center gap-1">Status <span class="dt-sort-ind text-slate-400" data-col="status">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="emp-dt-body" class="divide-y divide-slate-100 bg-white">
                                        @foreach ($employees as $emp)
                                            <tr class="dt-row hover:bg-slate-50/70"
                                                data-empid="{{ strtolower($emp->employee_id) }}"
                                                data-name="{{ strtolower($emp->full_name) }}"
                                                data-contact="{{ strtolower($emp->email_or_phone ?? '') }}"
                                                data-region="{{ strtolower($emp->region ?? '') }}"
                                                data-status="{{ $emp->is_active ? 'active' : 'inactive' }}"
                                                data-search="{{ strtolower(trim($emp->employee_id.' '.$emp->full_name.' '.($emp->email_or_phone ?? '').' '.($emp->region ?? ''))) }}">
                                                <td class="px-4 py-3 font-mono font-semibold text-slate-900">{{ $emp->employee_id }}</td>
                                                <td class="px-4 py-3 font-medium text-slate-800">{{ $emp->full_name }}</td>
                                                <td class="px-4 py-3 text-slate-600">{{ $emp->email_or_phone ?: '—' }}</td>
                                                <td class="px-4 py-3 text-slate-600">{{ $emp->region ?: '—' }}</td>
                                                <td class="px-4 py-3">
                                                    @if ($emp->is_active)
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Active</span>
                                                    @else
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Inactive</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <form method="POST" action="{{ route('admin.employees.toggle-status', $emp) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer {{ $emp->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100 border border-red-200' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200' }}">
                                                            {{ $emp->is_active ? 'Deactivate' : 'Activate' }}
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr id="emp-dt-empty" class="{{ $employees->isEmpty() ? '' : 'hidden' }}">
                                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">No employees found matching your criteria.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-4 py-3 bg-slate-50/70 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                                <p id="emp-dt-info" class="font-medium">Showing 0 of 0 entries</p>
                                <div id="emp-dt-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- TAB: ACTIVITY LOGS --}}
            @if ($activeTab === 'logs')
                <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-xs text-slate-500">Filter activity logs and export to CSV or Excel (.xlsx).</p>
                        @php
                            $exportQuery = array_filter([
                                'date_from' => $filters['date_from'],
                                'date_to' => $filters['date_to'],
                                'log_employee_id' => $filters['log_employee_id'],
                                'action_taken' => $filters['action_taken'],
                            ], fn ($v) => $v !== '');
                        @endphp
                        <div class="flex items-center gap-2.5">
                            <a href="{{ route('admin.logs.export', array_merge($exportQuery, ['format' => 'csv'])) }}"
                                class="inline-flex items-center gap-1.5 rounded-lg border border-[#1D1B5A]/25 bg-white hover:bg-[#1D1B5A]/5 text-[#1D1B5A] font-semibold px-3.5 py-2 text-xs transition">
                                Export CSV
                            </a>
                            <a href="{{ route('admin.logs.export', array_merge($exportQuery, ['format' => 'xlsx'])) }}"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-semibold px-3.5 py-2 text-xs shadow-xs transition">
                                Export Excel (.xlsx)
                            </a>
                        </div>
                    </div>

                    <div class="p-6 space-y-5">
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
                            <input type="hidden" name="tab" value="logs">
                            <div>
                                <label for="date_from" class="block text-xs font-semibold text-slate-600 mb-1">From Date</label>
                                <input id="date_from" type="date" name="date_from" value="{{ $filters['date_from'] }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                            </div>
                            <div>
                                <label for="date_to" class="block text-xs font-semibold text-slate-600 mb-1">To Date</label>
                                <input id="date_to" type="date" name="date_to" value="{{ $filters['date_to'] }}"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                            </div>
                            <div>
                                <label for="log_employee_id" class="block text-xs font-semibold text-slate-600 mb-1">Employee ID</label>
                                <select id="log_employee_id" name="log_employee_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                    <option value="">All Employees</option>
                                    @foreach ($allEmployees as $empOption)
                                        <option value="{{ $empOption->employee_id }}" @selected($filters['log_employee_id'] === $empOption->employee_id)>
                                            {{ $empOption->employee_id }} — {{ $empOption->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="action_taken" class="block text-xs font-semibold text-slate-600 mb-1">Action Type</label>
                                <select id="action_taken" name="action_taken" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                    <option value="">All Actions</option>
                                    @foreach ($actions as $action)
                                        <option value="{{ $action }}" @selected($filters['action_taken'] === $action)>{{ $action }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="flex-1 rounded-lg bg-[#1D1B5A] hover:bg-[#14123E] text-white font-medium px-4 py-2 text-sm transition cursor-pointer">
                                    Apply Filters
                                </button>
                                @if (count($exportQuery) > 0)
                                    <a href="{{ route('admin.dashboard', ['tab' => 'logs']) }}" class="text-xs font-medium text-slate-500 hover:text-slate-800 px-2">Reset</a>
                                @endif
                            </div>
                        </form>

                        {{-- DataTable Controls Toolbar --}}
                        <div class="px-4 py-3 bg-slate-50/70 border border-slate-200 rounded-t-xl flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600">
                                <label class="inline-flex items-center gap-2 font-semibold">
                                    <span>Show</span>
                                    <select id="logs-dt-length"
                                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                        <option value="-1">All</option>
                                    </select>
                                    <span>entries</span>
                                </label>
                            </div>

                            <div class="relative w-full sm:w-72">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                                    fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
                                </svg>
                                <input type="search" id="logs-dt-search" placeholder="Search logs, doctor, pharmacy..."
                                    class="w-full rounded-lg border border-slate-300 bg-white pl-9 pr-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                            </div>
                        </div>

                        <div class="overflow-x-auto border-x border-slate-200 -mt-5">
                            <table id="logs-datatable" class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-600 select-none">
                                    <tr>
                                        <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A] whitespace-nowrap" onclick="sortLogsTable('id')">
                                            <span class="inline-flex items-center gap-1">Log ID <span class="logs-sort-ind text-slate-400" data-col="id">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A] whitespace-nowrap" onclick="sortLogsTable('empid')">
                                            <span class="inline-flex items-center gap-1">Employee ID <span class="logs-sort-ind text-slate-400" data-col="empid">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A] whitespace-nowrap" onclick="sortLogsTable('empname')">
                                            <span class="inline-flex items-center gap-1">Employee Name <span class="logs-sort-ind text-slate-400" data-col="empname">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A]" onclick="sortLogsTable('doctor')">
                                            <span class="inline-flex items-center gap-1">Doctor Details <span class="logs-sort-ind text-slate-400" data-col="doctor">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3">Pharmacy Details</th>
                                        <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A] whitespace-nowrap" onclick="sortLogsTable('action')">
                                            <span class="inline-flex items-center gap-1">Action Taken <span class="logs-sort-ind text-slate-400" data-col="action">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 whitespace-nowrap">Generated Image</th>
                                        <th class="px-4 py-3 cursor-pointer hover:text-[#1D1B5A] whitespace-nowrap" onclick="sortLogsTable('timestamp')">
                                            <span class="inline-flex items-center gap-1">Timestamp <span class="logs-sort-ind text-slate-400" data-col="timestamp">&#8597;</span></span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="logs-dt-body" class="divide-y divide-slate-100 bg-white">
                                    @foreach ($logs as $log)
                                        @php
                                            $badge = match ($log->action_taken) {
                                                'Generated' => 'bg-blue-100 text-blue-800',
                                                'Downloaded' => 'bg-emerald-100 text-emerald-800',
                                                'Printed' => 'bg-amber-100 text-amber-800',
                                                default => 'bg-slate-100 text-slate-700',
                                            };
                                            $pharmacySearch = is_array($log->pharmacies_details)
                                                ? collect($log->pharmacies_details)->map(fn ($p) => ($p['name'] ?? '').' '.($p['address'] ?? '').' '.($p['pincode'] ?? '').' '.($p['phone'] ?? ''))->implode(' ')
                                                : ($log->pharmacy_name ?? '');
                                            $rowSearch = strtolower(trim(implode(' ', [
                                                $log->formatted_log_id,
                                                $log->employee_id_snapshot,
                                                $log->employee_name_snapshot,
                                                $log->doctor_name,
                                                $log->doctor_qualification,
                                                $log->clinic_name,
                                                $log->clinic_contact,
                                                $log->doctor_pincode,
                                                $pharmacySearch,
                                                $log->action_taken,
                                            ])));
                                        @endphp
                                        <tr class="logs-dt-row hover:bg-slate-50/70 align-top"
                                            data-id="{{ $log->id }}"
                                            data-empid="{{ strtolower($log->employee_id_snapshot ?? '') }}"
                                            data-empname="{{ strtolower($log->employee_name_snapshot ?? '') }}"
                                            data-doctor="{{ strtolower($log->doctor_name ?? '') }}"
                                            data-action="{{ strtolower($log->action_taken ?? '') }}"
                                            data-timestamp="{{ $log->created_at?->timestamp ?? 0 }}"
                                            data-search="{{ $rowSearch }}">
                                            <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-700 whitespace-nowrap">{{ $log->formatted_log_id }}</td>
                                            <td class="px-4 py-3 font-mono text-slate-900 whitespace-nowrap">{{ $log->employee_id_snapshot }}</td>
                                            <td class="px-4 py-3 text-slate-800 whitespace-nowrap">{{ $log->employee_name_snapshot }}</td>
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
                                                            onclick="openImageModal('{{ route('admin.logs.image', $log) }}', '{{ $log->formatted_log_id }} — {{ addslashes($log->doctor_name) }}')"
                                                            class="group relative w-10 h-12 rounded-md overflow-hidden border border-slate-200 bg-slate-100 shrink-0 cursor-pointer">
                                                            <img src="{{ route('admin.logs.image', $log) }}" alt="{{ $log->formatted_log_id }}" class="w-full h-full object-cover group-hover:scale-105 transition">
                                                        </button>
                                                        <div class="flex flex-col text-xs">
                                                            <button type="button"
                                                                onclick="openImageModal('{{ route('admin.logs.image', $log) }}', '{{ $log->formatted_log_id }} — {{ addslashes($log->doctor_name) }}')"
                                                                class="text-left font-semibold text-blue-600 hover:text-blue-800 cursor-pointer">
                                                                View
                                                            </button>
                                                            <a href="{{ route('admin.logs.image', ['activityLog' => $log, 'download' => 1]) }}"
                                                                class="font-medium text-emerald-700 hover:text-emerald-900">
                                                                Download
                                                            </a>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-xs text-slate-400">—</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-slate-600 whitespace-nowrap">{{ $log->created_at?->timezone('Asia/Kolkata')->format('Y-m-d H:i:s') }} IST</td>
                                        </tr>
                                    @endforeach
                                    <tr id="logs-dt-empty" class="{{ $logs->isEmpty() ? '' : 'hidden' }}">
                                        <td colspan="8" class="px-4 py-10 text-center text-slate-500">No activity logs found matching your search or filters.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- DataTable Pagination Footer --}}
                        <div class="px-4 py-3 bg-slate-50/70 border border-slate-200 rounded-b-xl -mt-5 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                            <p id="logs-dt-info" class="font-medium">Showing 0 of 0 entries</p>
                            <div id="logs-dt-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                        </div>
                    </div>
                </section>
            @endif

            {{-- TAB: GENERATED POSTERS GALLERY --}}
            @if ($activeTab === 'gallery')
                <section class="space-y-5">
                    @if ($galleryLogs->isEmpty())
                        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500">
                            No generated poster images stored yet. Posters generated from the Employee Portal will appear here.
                        </div>
                    @else
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600">
                                <span>Show</span>
                                <select id="gal-length"
                                    class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                    <option value="12" selected>12</option>
                                    <option value="24">24</option>
                                    <option value="48">48</option>
                                    <option value="-1">All</option>
                                </select>
                                <span>posters</span>
                            </label>
                            <input type="search" id="gal-search" placeholder="Search log ID, employee, doctor..."
                                class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                        </div>

                        <div id="gal-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                            @foreach ($galleryLogs as $log)
                                <div class="gal-item bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden flex flex-col"
                                    data-search="{{ strtolower(trim($log->formatted_log_id.' '.$log->employee_id_snapshot.' '.$log->employee_name_snapshot.' '.$log->doctor_name.' '.$log->action_taken)) }}">
                                    <button type="button"
                                        onclick="openImageModal('{{ route('admin.logs.image', $log) }}', '{{ $log->formatted_log_id }} — {{ addslashes($log->doctor_name) }}')"
                                        class="bg-slate-100 h-56 overflow-hidden flex items-center justify-center cursor-pointer group">
                                        <img src="{{ route('admin.logs.image', $log) }}" alt="{{ $log->formatted_log_id }}" loading="eager" decoding="async" class="h-full w-full object-contain p-2 group-hover:scale-105 transition">
                                    </button>
                                    <div class="p-4 flex-1 flex flex-col justify-between gap-3 border-t border-slate-100">
                                        <div>
                                            <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                                                <span class="font-mono font-semibold text-slate-700">{{ $log->formatted_log_id }}</span>
                                                <span>{{ $log->created_at?->format('d M Y, H:i') }}</span>
                                            </div>
                                            <p class="text-sm font-bold text-slate-900 truncate">{{ $log->doctor_name }}</p>
                                            <p class="text-xs text-slate-600 truncate">{{ $log->pharmacy_name }}</p>
                                            <p class="text-[11px] text-slate-400 mt-1">By {{ $log->employee_name_snapshot }} ({{ $log->employee_id_snapshot }})</p>
                                        </div>
                                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                                            <button type="button"
                                                onclick="openImageModal('{{ route('admin.logs.image', $log) }}', '{{ $log->formatted_log_id }} — {{ addslashes($log->doctor_name) }}')"
                                                class="flex-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold py-1.5 transition cursor-pointer">
                                                View
                                            </button>
                                            <a href="{{ route('admin.logs.image', ['activityLog' => $log, 'download' => 1]) }}"
                                                class="flex-1 text-center rounded-lg bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white text-xs font-semibold py-1.5 transition">
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <div id="gal-empty" class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 hidden">
                                No matching posters found.
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                            <p id="gal-info" class="font-medium">Showing 0 of 0 items</p>
                            <div id="gal-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                        </div>
                    @endif
                </section>
            @endif

            {{-- TAB: BRAND LOGOS --}}
            @if ($activeTab === 'brands')
                <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-6 space-y-6">
                        @if (session('brand_logo_success'))
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                                {{ session('brand_logo_success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        {{-- Upload Brand Logo Form --}}
                        <form method="POST" action="{{ route('admin.brand-logos.store') }}" enctype="multipart/form-data" class="bg-slate-50 rounded-xl border border-slate-200 p-4">
                            @csrf
                            <h3 class="text-sm font-bold text-slate-800 mb-3">Add New Brand Logo</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
                                <div>
                                    <label for="brand_logo_name" class="block text-xs font-semibold text-slate-600 mb-1">Brand Name *</label>
                                    <input id="brand_logo_name" name="name" type="text" required value="{{ old('name') }}" placeholder="e.g. Minipress XL"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                </div>
                                <div>
                                    <label for="brand_logo_file" class="block text-xs font-semibold text-slate-600 mb-1">Logo Image (PNG, JPG, SVG, WebP) *</label>
                                    <input id="brand_logo_file" name="logo" type="file" required accept=".png,.jpg,.jpeg,.svg,.webp"
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#1D1B5A]/10 file:px-2.5 file:py-1 file:text-xs file:font-semibold file:text-[#1D1B5A] focus:border-[#EC008C] focus:outline-none">
                                </div>
                                <div>
                                    <label for="brand_logo_status" class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                                    <select id="brand_logo_status" name="is_active" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-[#EC008C] focus:outline-none">
                                        <option value="1" selected>Active (Visible on Portal)</option>
                                        <option value="0">Inactive (Hidden)</option>
                                    </select>
                                </div>
                                <div>
                                    <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-semibold px-4 py-2 text-sm shadow-xs transition cursor-pointer">
                                        Upload Logo
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- Brand Logos Grid --}}
                        @if ($brandLogos->isEmpty())
                            <div class="rounded-xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">
                                No brand logos added yet. Upload a logo above to display it on the Employee Portal.
                            </div>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                @foreach ($brandLogos as $brandLogo)
                                    <div class="rounded-2xl border border-slate-200 bg-white p-4 flex flex-col justify-between gap-4 shadow-xs">
                                        <div class="h-28 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center p-4">
                                            <img src="{{ $brandLogo->image_url }}" alt="{{ $brandLogo->name }}" class="max-h-20 w-auto object-contain">
                                        </div>
                                        <div class="space-y-3">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="text-sm font-bold text-slate-900 truncate">{{ $brandLogo->name }}</p>
                                                @if ($brandLogo->is_active)
                                                    <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Active</span>
                                                @else
                                                    <span class="inline-flex items-center rounded-full bg-slate-100 border border-slate-200 px-2 py-0.5 text-[11px] font-semibold text-slate-600">Inactive</span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                                                <form method="POST" action="{{ route('admin.brand-logos.toggle-status', $brandLogo) }}" class="flex-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="w-full rounded-lg border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold py-1.5 transition cursor-pointer">
                                                        {{ $brandLogo->is_active ? 'Hide' : 'Show' }}
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.brand-logos.destroy', $brandLogo) }}"
                                                    onsubmit="return confirm('Delete brand logo \'{{ addslashes($brandLogo->name) }}\'?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold px-3 py-1.5 transition cursor-pointer">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            @endif
        </main>
    </div>
</div>

{{-- Poster Lightbox Modal --}}
<div id="image-modal" class="hidden fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4" onclick="if (event.target === this) closeImageModal()">
    <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between">
            <h3 id="image-modal-title" class="text-sm font-bold text-slate-900 truncate">Generated Poster</h3>
            <button type="button" onclick="closeImageModal()" class="text-sm font-semibold text-slate-500 hover:text-slate-900 px-2 py-1 rounded-lg hover:bg-slate-100 cursor-pointer">
                Close &times;
            </button>
        </div>
        <div class="p-4 bg-slate-100 flex items-center justify-center overflow-auto">
            <img id="image-modal-img" alt="Generated Poster Preview" class="max-h-[76vh] w-auto rounded-lg shadow-md">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function toggleSidebar(open) {
    const sidebar = document.getElementById('admin-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (open) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
    } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    }
}
function openImageModal(url, title) {
    document.getElementById('image-modal-title').textContent = title;
    document.getElementById('image-modal-img').src = url;
    document.getElementById('image-modal').classList.remove('hidden');
}
function closeImageModal() {
    document.getElementById('image-modal').classList.add('hidden');
    document.getElementById('image-modal-img').removeAttribute('src');
}
function toggleAdminMenu() {
    document.getElementById('admin-menu-dropdown').classList.toggle('hidden');
}
document.addEventListener('click', (e) => {
    const wrapper = document.getElementById('admin-menu-wrapper');
    const dropdown = document.getElementById('admin-menu-dropdown');
    if (wrapper && dropdown && !wrapper.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
});

@if ($activeTab === 'gallery')
window.initEvonileGallery({
    gridId: 'gal-grid',
    itemSelector: '.gal-item',
    emptyId: 'gal-empty',
    infoId: 'gal-info',
    paginationId: 'gal-pagination',
    searchId: 'gal-search',
    lengthId: 'gal-length',
});
@endif

@if ($activeTab === 'employees')
window.initEvonileDataTable({
    tbodyId: 'emp-dt-body',
    emptyId: 'emp-dt-empty',
    infoId: 'emp-dt-info',
    paginationId: 'emp-dt-pagination',
    searchId: 'emp-dt-search',
    lengthId: 'emp-dt-length',
    statusId: 'emp-dt-status',
    defaultSortCol: 'empid',
    defaultSortDir: 'asc',
});
@endif

@if ($activeTab === 'logs')
const logsState = {
    search: '',
    length: 10,
    page: 1,
    sortCol: 'timestamp',
    sortDir: 'desc',
};

function sortLogsTable(col) {
    if (logsState.sortCol === col) {
        logsState.sortDir = logsState.sortDir === 'asc' ? 'desc' : 'asc';
    } else {
        logsState.sortCol = col;
        logsState.sortDir = (col === 'id' || col === 'timestamp') ? 'desc' : 'asc';
    }
    logsState.page = 1;
    renderLogsDataTable();
}

function renderLogsDataTable() {
    const tbody = document.getElementById('logs-dt-body');
    const emptyRow = document.getElementById('logs-dt-empty');
    const infoEl = document.getElementById('logs-dt-info');
    const pagEl = document.getElementById('logs-dt-pagination');
    if (!tbody) return;

    const allRows = Array.from(tbody.querySelectorAll('tr.logs-dt-row'));
    const q = logsState.search.trim().toLowerCase();

    const filtered = allRows.filter((row) => !q || (row.dataset.search || '').includes(q));

    filtered.sort((a, b) => {
        const av = a.dataset[logsState.sortCol] || '';
        const bv = b.dataset[logsState.sortCol] || '';
        if (logsState.sortCol === 'id' || logsState.sortCol === 'timestamp') {
            const diff = (parseInt(av, 10) || 0) - (parseInt(bv, 10) || 0);
            return logsState.sortDir === 'asc' ? diff : -diff;
        }
        const cmp = av.localeCompare(bv);
        return logsState.sortDir === 'asc' ? cmp : -cmp;
    });

    filtered.forEach((row) => tbody.insertBefore(row, emptyRow));

    document.querySelectorAll('.logs-sort-ind').forEach((ind) => {
        if (ind.dataset.col === logsState.sortCol) {
            ind.innerHTML = logsState.sortDir === 'asc' ? '&#9650;' : '&#9660;';
            ind.classList.remove('text-slate-400');
            ind.classList.add('text-[#EC008C]');
        } else {
            ind.innerHTML = '&#8597;';
            ind.classList.add('text-slate-400');
            ind.classList.remove('text-[#EC008C]');
        }
    });

    const total = filtered.length;
    const perPage = logsState.length === -1 ? Math.max(total, 1) : logsState.length;
    const totalPages = Math.max(1, Math.ceil(total / perPage));
    if (logsState.page > totalPages) logsState.page = totalPages;

    const startIdx = (logsState.page - 1) * perPage;
    const endIdx = Math.min(startIdx + perPage, total);

    allRows.forEach((r) => r.classList.add('hidden'));
    filtered.slice(startIdx, endIdx).forEach((r) => r.classList.remove('hidden'));
    if (emptyRow) emptyRow.classList.toggle('hidden', total > 0);

    if (infoEl) {
        infoEl.textContent = total === 0
            ? 'Showing 0 of 0 entries'
            : `Showing ${startIdx + 1} to ${endIdx} of ${total} entries`;
    }

    if (pagEl) {
        pagEl.innerHTML = '';
        if (total > 0 && totalPages > 1) {
            const addBtn = (label, targetPage, disabled, active) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = label;
                btn.disabled = disabled;
                btn.className = active
                    ? 'px-2.5 py-1 rounded-lg bg-[#1D1B5A] text-white font-bold cursor-pointer'
                    : (disabled
                        ? 'px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed'
                        : 'px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 font-semibold cursor-pointer');
                if (!disabled && !active) {
                    btn.addEventListener('click', () => {
                        logsState.page = targetPage;
                        renderLogsDataTable();
                    });
                }
                pagEl.appendChild(btn);
            };

            addBtn('Prev', logsState.page - 1, logsState.page === 1, false);
            for (let p = 1; p <= totalPages; p++) {
                if (totalPages > 7 && p > 2 && p < totalPages - 1 && Math.abs(p - logsState.page) > 1) {
                    if (p === 3 || p === totalPages - 2) {
                        const dots = document.createElement('span');
                        dots.textContent = '…';
                        dots.className = 'px-1 text-slate-400';
                        pagEl.appendChild(dots);
                    }
                    continue;
                }
                addBtn(String(p), p, false, p === logsState.page);
            }
            addBtn('Next', logsState.page + 1, logsState.page === totalPages, false);
        }
    }
}

document.getElementById('logs-dt-search')?.addEventListener('input', (e) => {
    logsState.search = e.target.value;
    logsState.page = 1;
    renderLogsDataTable();
});
document.getElementById('logs-dt-length')?.addEventListener('change', (e) => {
    logsState.length = parseInt(e.target.value, 10) || 10;
    logsState.page = 1;
    renderLogsDataTable();
});

renderLogsDataTable();
@endif
</script>
@endpush
