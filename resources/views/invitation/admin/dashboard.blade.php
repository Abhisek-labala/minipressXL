@extends('layouts.app')

@section('title', 'Evonile — Invitation Admin Panel')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        }
    </style>
@endpush

@section('content')
    <div class="min-h-screen bg-slate-100 flex">
        <div id="inv-admin-backdrop" onclick="toggleInvAdminSidebar(false)"
            class="hidden fixed inset-0 z-30 bg-slate-900/60 lg:hidden"></div>
        <aside id="inv-admin-sidebar"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1D1B5A] text-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-in-out shrink-0 shadow-xl">
            <div class="p-4 border-b border-white/10">
                <div class="bg-white rounded-xl px-3 py-2 flex items-center justify-center shadow-sm">
                    <img src="{{ asset('images/evonil_logo.png') }}" alt="Evonile" class="h-12 w-auto object-contain">
                </div>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
                <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Navigation</p>

                @foreach ([
                        'overview' => 'Overview',
                        'employees' => 'Invitation Employees',
                        'meeting_types' => 'Meeting Types',
                        'logs' => 'Invitation Logs',
                        'gallery' => 'Invitation Gallery',
                    ] as $tabKey => $tabLabel)
                    <a href="{{ route('invitation.admin.dashboard', ['tab' => $tabKey]) }}"
                        class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === $tabKey ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <span>{{ $tabLabel }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-white/10 space-y-3">
                <div class="rounded-xl bg-white/10 px-3 py-2.5 flex items-center gap-2.5">
                    <div
                        class="w-8 h-8 rounded-lg bg-[#EC008C] text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                        AD
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ auth('invitation_admin')->user()?->name }}</p>
                        <p class="text-[11px] text-slate-300 truncate">{{ auth('invitation_admin')->user()?->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('invitation.admin.logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold py-2.5 transition cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header
                class="bg-white/90 backdrop-blur border-b border-slate-200 px-4 sm:px-8 py-4 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleInvAdminSidebar(true)"
                        class="lg:hidden rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 cursor-pointer"
                        aria-label="Open Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-xl font-extrabold text-[#1D1B5A]">Invitation Admin Dashboard</h1>
                        <p class="text-xs text-slate-500">Manage invitation employees, speaker &amp; venue invitations, and
                            captions.</p>
                    </div>
                </div>
                <div class="flex lg:hidden gap-2 flex-wrap">
                    @foreach (['overview' => 'Overview', 'employees' => 'Employees', 'meeting_types' => 'Meeting Types', 'logs' => 'Logs', 'gallery' => 'Gallery'] as $k => $lbl)
                        <a href="{{ route('invitation.admin.dashboard', ['tab' => $k]) }}"
                            class="px-3 py-1.5 rounded-lg text-xs font-bold {{ $activeTab === $k ? 'bg-[#EC008C] text-white' : 'bg-slate-100 text-slate-700' }}">
                            {{ $lbl }}
                        </a>
                    @endforeach
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8 space-y-6">
                @if (session('employee_success'))
                    <div
                        class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
                        {{ session('employee_success') }}
                    </div>
                @endif

                @if (session('meeting_type_success'))
                    <div
                        class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">
                        {{ session('meeting_type_success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm font-semibold text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if ($activeTab === 'overview')
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Employees</p>
                            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $stats['total_employees'] }}</p>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Active Employees</p>
                            <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $stats['active_employees'] }}</p>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Invitations</p>
                            <p class="mt-2 text-3xl font-extrabold text-[#1D1B5A]">{{ $stats['total_invitations'] }}</p>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Stored Cards</p>
                            <p class="mt-2 text-3xl font-extrabold text-[#EC008C]">{{ $stats['stored_images'] }}</p>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                            <h2 class="font-extrabold text-[#1D1B5A] text-sm">Recent Invitations</h2>
                            <a href="{{ route('invitation.admin.dashboard', ['tab' => 'logs']) }}"
                                class="text-xs font-bold text-[#EC008C] hover:underline">View All &rarr;</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100 text-sm">
                                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3 text-left">ID</th>
                                        <th class="px-4 py-3 text-left">Employee</th>
                                        <th class="px-4 py-3 text-left">Speaker</th>
                                        <th class="px-4 py-3 text-left">Venue</th>
                                        <th class="px-4 py-3 text-left">Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($recentInvitations as $item)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="px-4 py-3 font-mono text-xs font-bold text-[#EC008C]">
                                                {{ $item->formatted_invitation_id }}</td>
                                            <td class="px-4 py-3 text-slate-800 font-medium">{{ $item->employee_name_snapshot }}
                                                ({{ $item->employee_id_snapshot }})</td>
                                            <td class="px-4 py-3 text-slate-800">{{ $item->speaker_name }}</td>
                                            <td class="px-4 py-3 text-slate-600">{{ $item->venue_name }}</td>
                                            <td class="px-4 py-3"><span
                                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ $item->action_taken }}</span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">No invitations recorded
                                                yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                @elseif ($activeTab === 'employees')
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                            <h2 class="text-base font-extrabold text-[#1D1B5A] mb-4">Add Invitation Employee</h2>
                            <form method="POST" action="{{ route('invitation.admin.employees.store') }}" class="space-y-4">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Employee ID *</label>
                                    <input type="text" name="employee_id" required placeholder="e.g. INV-EMP-003"
                                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Full Name *</label>
                                    <input type="text" name="full_name" required placeholder="e.g. Rohan Deshmukh"
                                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Email or Phone</label>
                                    <input type="text" name="email_or_phone" placeholder="+91 98..."
                                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Region</label>
                                    <input type="text" name="region" placeholder="e.g. West Zone"
                                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                </div>
                                <button type="submit"
                                    class="w-full rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-bold py-2.5 text-sm shadow-sm cursor-pointer">
                                    Create Employee
                                </button>
                            </form>
                        </div>

                        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                            <div class="p-4 border-b border-slate-100">
                                <form method="GET" action="{{ route('invitation.admin.dashboard') }}"
                                    class="flex flex-wrap gap-2">
                                    <input type="hidden" name="tab" value="employees">
                                    <input type="text" name="emp_search" value="{{ $filters['emp_search'] }}"
                                        placeholder="Search ID or name..."
                                        class="flex-1 min-w-[180px] rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    <select name="emp_status" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                        <option value="all" @selected($filters['emp_status'] === 'all')>All Status</option>
                                        <option value="active" @selected($filters['emp_status'] === 'active')>Active</option>
                                        <option value="inactive" @selected($filters['emp_status'] === 'inactive')>Inactive
                                        </option>
                                    </select>
                                    <button type="submit"
                                        class="rounded-xl bg-[#1D1B5A] text-white font-bold px-4 py-2 text-sm cursor-pointer">Filter</button>
                                </form>
                            </div>
                            <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600">
                                    <span>Show</span>
                                    <select id="inv-emp-dt-length"
                                        class="rounded-lg border border-slate-300 bg-white px-2 py-1 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="-1">All</option>
                                    </select>
                                    <span>entries</span>
                                </label>
                                <div class="flex flex-wrap items-center gap-2">
                                    <select id="inv-emp-dt-status"
                                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 focus:border-[#EC008C] outline-none">
                                        <option value="all">All Status</option>
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                    <input type="search" id="inv-emp-dt-search" placeholder="Search ID, name, region..."
                                        class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                </div>
                            </div>
                            <div class="overflow-x-auto">
                                <table id="inv-emp-datatable" class="min-w-full divide-y divide-slate-100 text-sm">
                                    <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500 select-none">
                                        <tr>
                                            <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="empid">
                                                <span class="inline-flex items-center gap-1">Employee ID <span class="dt-sort-ind text-slate-400" data-col="empid">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="name">
                                                <span class="inline-flex items-center gap-1">Name <span class="dt-sort-ind text-slate-400" data-col="name">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="region">
                                                <span class="inline-flex items-center gap-1">Region <span class="dt-sort-ind text-slate-400" data-col="region">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="status">
                                                <span class="inline-flex items-center gap-1">Status <span class="dt-sort-ind text-slate-400" data-col="status">&#8597;</span></span>
                                            </th>
                                            <th class="px-4 py-3 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="inv-emp-dt-body" class="divide-y divide-slate-100">
                                        @foreach ($employees as $emp)
                                            <tr class="dt-row hover:bg-slate-50/70"
                                                data-empid="{{ strtolower($emp->employee_id) }}"
                                                data-name="{{ strtolower($emp->full_name) }}"
                                                data-region="{{ strtolower($emp->region ?? '') }}"
                                                data-status="{{ $emp->is_active ? 'active' : 'inactive' }}"
                                                data-search="{{ strtolower(trim($emp->employee_id.' '.$emp->full_name.' '.($emp->region ?? ''))) }}">
                                                <td class="px-4 py-3 font-mono text-xs font-bold text-[#1D1B5A]">
                                                    {{ $emp->employee_id }}</td>
                                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $emp->full_name }}</td>
                                                <td class="px-4 py-3 text-slate-600">{{ $emp->region ?? '-' }}</td>
                                                <td class="px-4 py-3">
                                                    <span
                                                        class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $emp->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                                        {{ $emp->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3 text-right">
                                                    <form method="POST"
                                                        action="{{ route('invitation.admin.employees.toggle-status', $emp) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="text-xs font-bold text-[#EC008C] hover:underline cursor-pointer">
                                                            {{ $emp->is_active ? 'Deactivate' : 'Activate' }}
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <tr id="inv-emp-dt-empty" class="{{ $employees->isEmpty() ? '' : 'hidden' }}">
                                            <td colspan="5" class="px-4 py-8 text-center text-slate-500">No invitation employees found.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="px-4 py-3 bg-slate-50/70 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                                <p id="inv-emp-dt-info" class="font-medium">Showing 0 of 0 entries</p>
                                <div id="inv-emp-dt-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                            </div>
                        </div>
                    </div>

                @elseif ($activeTab === 'meeting_types')
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        {{-- DataTable Card Header --}}
                        <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <h2 class="text-base font-extrabold text-[#1D1B5A]">Meeting Types</h2>
                                <p class="text-xs text-slate-500">Configure meeting types available in the employee invitation dropdown.</p>
                            </div>
                            <button type="button" onclick="openAddMeetingTypeModal()"
                                class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-bold px-4 py-2.5 text-xs sm:text-sm shadow-sm cursor-pointer transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                                Add Meeting Type
                            </button>
                        </div>

                        {{-- DataTable Controls Toolbar --}}
                        <div class="px-6 py-3.5 bg-slate-50/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600">
                                <label class="inline-flex items-center gap-2 font-semibold">
                                    <span>Show</span>
                                    <select id="mt-dt-length"
                                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="-1">All</option>
                                    </select>
                                    <span>entries</span>
                                </label>

                                <select id="mt-dt-status"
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
                                <input type="search" id="mt-dt-search" placeholder="Search meeting types..."
                                    class="w-full rounded-xl border border-slate-300 bg-white pl-9 pr-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                            </div>
                        </div>

                        {{-- DataTable --}}
                        <div class="overflow-x-auto">
                            <table id="mt-datatable" class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 select-none">
                                    <tr>
                                        <th class="px-5 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" onclick="sortMeetingTypesTable('order')">
                                            <span class="inline-flex items-center gap-1">Order <span class="mt-sort-ind text-slate-400" data-col="order">&#8597;</span></span>
                                        </th>
                                        <th class="px-5 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" onclick="sortMeetingTypesTable('name')">
                                            <span class="inline-flex items-center gap-1">Meeting Type <span class="mt-sort-ind text-slate-400" data-col="name">&#8597;</span></span>
                                        </th>
                                        <th class="px-5 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" onclick="sortMeetingTypesTable('code')">
                                            <span class="inline-flex items-center gap-1">Hero Code <span class="mt-sort-ind text-slate-400" data-col="code">&#8597;</span></span>
                                        </th>
                                        <th class="px-5 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" onclick="sortMeetingTypesTable('heading')">
                                            <span class="inline-flex items-center gap-1">Card Heading <span class="mt-sort-ind text-slate-400" data-col="heading">&#8597;</span></span>
                                        </th>
                                        <th class="px-5 py-3 text-left">Template &amp; Options</th>
                                        <th class="px-5 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" onclick="sortMeetingTypesTable('status')">
                                            <span class="inline-flex items-center gap-1">Status <span class="mt-sort-ind text-slate-400" data-col="status">&#8597;</span></span>
                                        </th>
                                        <th class="px-5 py-3 text-right">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="mt-dt-body" class="divide-y divide-slate-100 bg-white">
                                    @foreach ($meetingTypes as $mt)
                                        <tr class="mt-dt-row hover:bg-slate-50/80 transition"
                                            data-order="{{ $mt->sort_order }}"
                                            data-name="{{ strtolower($mt->name) }}"
                                            data-code="{{ strtolower($mt->short_code ?? '') }}"
                                            data-heading="{{ strtolower($mt->hero_title ?? '') }}"
                                            data-status="{{ $mt->is_active ? 'active' : 'inactive' }}"
                                            data-search="{{ strtolower(trim($mt->name . ' ' . ($mt->short_code ?? '') . ' ' . ($mt->hero_title ?? ''))) }}">
                                            <td class="px-5 py-3.5 whitespace-nowrap">
                                                <span class="inline-flex items-center justify-center min-w-[28px] h-7 px-2 rounded-lg bg-[#1D1B5A]/10 text-[#1D1B5A] text-xs font-extrabold">
                                                    #{{ $mt->sort_order }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-3.5 font-bold text-slate-900">
                                                {{ $mt->name }}
                                            </td>
                                            <td class="px-5 py-3.5 whitespace-nowrap">
                                                @if ($mt->short_code)
                                                    <span class="inline-flex px-2.5 py-0.5 rounded-md bg-rose-50 border border-rose-200/70 text-[#AD0912] text-xs font-extrabold tracking-wide">
                                                        {{ $mt->short_code }}
                                                    </span>
                                                @else
                                                    <span class="text-xs text-slate-400">—</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-3.5 text-xs font-semibold text-slate-600 uppercase tracking-wide">
                                                {{ $mt->hero_title ?: $mt->name }}
                                            </td>
                                            <td class="px-5 py-3.5">
                                                <div class="flex flex-wrap gap-1.5">
                                                    @php
                                                        $tplKey = $mt->background_template ?: 'classic_crimson';
                                                        $tplBadgeClass = match ($tplKey) {
                                                            'midnight_wave' => 'bg-[#091158] text-white',
                                                            'minimal_navy_arc' => 'bg-slate-100 text-[#141B52] border border-[#141B52]/20',
                                                            'dcm_sky_pulse' => 'bg-sky-50 text-[#0B4F9E] border border-[#0B4F9E]/25',
                                                            default => 'bg-rose-50 text-[#AD0912] border border-rose-200/70',
                                                        };
                                                    @endphp
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $tplBadgeClass }}">
                                                        {{ $mt->template_label }}
                                                    </span>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200/80">
                                                        {{ $mt->card_size_label }}
                                                    </span>
                                                    @if ($mt->requires_chairperson)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-pink-50 text-[#EC008C]">
                                                            Chairperson
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-5 py-3.5 whitespace-nowrap">
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold {{ $mt->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                                    {{ $mt->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                                <div class="inline-flex items-center justify-end gap-2">
                                                    <button type="button"
                                                        onclick="openEditMeetingTypeModal(@js([
                                                            'id' => $mt->id,
                                                            'name' => $mt->name,
                                                            'short_code' => $mt->short_code,
                                                            'hero_title' => $mt->hero_title,
                                                            'sort_order' => $mt->sort_order,
                                                            'requires_chairperson' => (bool) $mt->requires_chairperson,
                                                            'background_template' => $mt->background_template ?: 'classic_crimson',
                                                            'card_size' => $mt->card_size ?: 'square',
                                                            'card_width' => (int) ($mt->card_width ?: 1080),
                                                            'card_height' => (int) ($mt->card_height ?: 1080),
                                                            'is_active' => (bool) $mt->is_active,
                                                            'update_url' => route('invitation.admin.meeting-types.update', $mt),
                                                        ]))"
                                                        class="rounded-lg bg-[#1D1B5A]/10 hover:bg-[#1D1B5A]/20 text-[#1D1B5A] text-xs font-bold px-3 py-1.5 transition cursor-pointer">
                                                        Edit
                                                    </button>
                                                    <form method="POST" action="{{ route('invitation.admin.meeting-types.toggle-status', $mt) }}" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit"
                                                            class="rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3 py-1.5 transition cursor-pointer">
                                                            {{ $mt->is_active ? 'Deactivate' : 'Activate' }}
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('invitation.admin.meeting-types.destroy', $mt) }}" class="inline"
                                                        onsubmit="return confirm('Delete meeting type \'{{ addslashes($mt->name) }}\'?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold px-3 py-1.5 transition cursor-pointer">
                                                            Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr id="mt-dt-empty" class="{{ $meetingTypes->isEmpty() ? '' : 'hidden' }}">
                                        <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                            No matching meeting types found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- DataTable Pagination Footer --}}
                        <div class="px-6 py-3.5 bg-slate-50/70 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                            <p id="mt-dt-info" class="font-medium">Showing 0 entries</p>
                            <div id="mt-dt-pagination" class="flex items-center gap-1.5"></div>
                        </div>
                    </div>

                    {{-- Add / Edit Meeting Type Modal --}}
                    <div id="meeting-type-modal"
                        class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto"
                        onclick="if (event.target === this) closeMeetingTypeModal()">
                        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl my-auto overflow-y-auto"
                            style="max-height: 90vh;">
                            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                                <div>
                                    <h3 id="mt-modal-title" class="text-base font-extrabold text-[#1D1B5A]">Add Meeting Type</h3>
                                    <p class="text-xs text-slate-500">Configure dropdown label, hero badge, and card fields.</p>
                                </div>
                                <button type="button" onclick="closeMeetingTypeModal()"
                                    class="rounded-lg p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer"
                                    aria-label="Close modal">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <form id="mt-modal-form" method="POST" action="{{ route('invitation.admin.meeting-types.store') }}" class="p-6 space-y-4">
                                @csrf
                                <input type="hidden" id="mt-modal-method" name="_method" value="PUT" disabled>

                                <div>
                                    <label for="mt-field-name" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Meeting Type Name *</label>
                                    <input type="text" id="mt-field-name" name="name" required
                                        placeholder="e.g. CME with Speaker & Chairperson"
                                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="mt-field-code" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Hero Code (Optional)</label>
                                        <input type="text" id="mt-field-code" name="short_code"
                                            placeholder="e.g. RTM, CME"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm uppercase focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                    </div>
                                    <div>
                                        <label for="mt-field-order" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Sort Order</label>
                                        <input type="number" id="mt-field-order" name="sort_order" min="0"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label for="mt-field-heading" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Default Card Heading</label>
                                    <input type="text" id="mt-field-heading" name="hero_title"
                                        placeholder="e.g. ROUND TABLE MEETING"
                                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm uppercase focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-600 mb-2">Background Template *</label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                        @foreach ($backgroundTemplates as $tplKey => $tplMeta)
                                            <label class="relative cursor-pointer group">
                                                <input type="radio" name="background_template" value="{{ $tplKey }}"
                                                    class="peer sr-only mt-template-radio">
                                                <div class="rounded-xl border-2 border-slate-200 p-2 bg-white transition peer-checked:border-[#EC008C] peer-checked:ring-2 peer-checked:ring-[#EC008C]/20 group-hover:border-slate-300 h-full">
                                                    @if ($tplKey === 'midnight_wave')
                                                        <div class="h-16 rounded-lg overflow-hidden relative mb-2"
                                                            style="background: linear-gradient(135deg, #070C3B 0%, #101A7A 55%, #060931 100%);">
                                                            <div class="absolute inset-x-0 bottom-0 h-8 opacity-85"
                                                                style="background: radial-gradient(ellipse at 30% 100%, #EC008C 0%, rgba(168,85,247,0.6) 45%, transparent 72%);"></div>
                                                            <div class="absolute right-2 top-2 bottom-4 w-px bg-[#EC008C]/80"></div>
                                                            <div class="absolute left-2 top-3 w-10 h-1.5 rounded bg-white/90"></div>
                                                            <div class="absolute left-2 top-6 w-12 h-1 rounded bg-white/60"></div>
                                                            <div class="absolute right-3.5 top-3 w-3 h-2 rounded-sm bg-white/90"></div>
                                                        </div>
                                                    @elseif ($tplKey === 'minimal_navy_arc')
                                                        <div class="h-16 rounded-lg overflow-hidden relative mb-2 bg-white border border-slate-200">
                                                            <div class="absolute -right-6 top-1 w-14 h-14 rounded-full bg-[#141B52]"></div>
                                                            <div class="absolute right-7 top-3 w-2 h-2 rounded-full bg-[#E11D2E]"></div>
                                                            <div class="absolute left-2 top-4 w-10 h-1.5 rounded bg-[#E11D2E]"></div>
                                                            <div class="absolute left-2 top-7 w-11 h-1 rounded bg-slate-700"></div>
                                                            <div class="absolute left-2 bottom-2.5 w-3.5 h-3.5 rounded-full bg-[#141B52]"></div>
                                                        </div>
                                                    @elseif ($tplKey === 'dcm_sky_pulse')
                                                        <div class="h-16 rounded-lg overflow-hidden relative mb-2 border border-slate-200"
                                                            style="background: linear-gradient(135deg, #F1E4EE 0%, #E7EEF6 55%, #DCE8F4 100%);">
                                                            <div class="absolute left-2 top-2.5 w-10 h-4 rounded-sm bg-[#0B4F9E]"></div>
                                                            <div class="absolute left-2 top-7.5 w-10 h-0.5 bg-[#C81E1E]"></div>
                                                            <div class="absolute left-14 top-2.5 bottom-7 w-px bg-[#0B4F9E]/60"></div>
                                                            <div class="absolute left-16 top-3 w-9 h-1.5 rounded bg-[#0B4F9E]/90"></div>
                                                            <div class="absolute left-16 top-6 w-8 h-1 rounded bg-[#0B4F9E]/60"></div>
                                                            <div class="absolute left-2 bottom-3 w-9 h-2.5 rounded-full border border-[#C81E1E] bg-white/40"></div>
                                                            <div class="absolute left-11 right-1 bottom-4 h-px bg-[#C81E1E]"></div>
                                                        </div>
                                                    @else
                                                        <div class="h-16 rounded-lg overflow-hidden relative mb-2 bg-white border border-slate-200">
                                                            <div class="absolute inset-x-0 top-5 h-3.5 bg-[#AD0912]"></div>
                                                            <div class="absolute left-2 top-2 w-8 h-1.5 rounded bg-[#AD0912]/85"></div>
                                                            <div class="absolute right-2 top-2 w-5 h-1 rounded bg-[#0A125C]"></div>
                                                            <div class="absolute left-2 bottom-4 w-12 h-1.5 rounded bg-slate-800"></div>
                                                            <div class="absolute inset-x-0 bottom-1.5 h-0.5 bg-[#AD0912]"></div>
                                                        </div>
                                                    @endif
                                                    <p class="text-[11px] font-extrabold text-slate-800 leading-tight">{{ $tplMeta['label'] }}</p>
                                                    <p class="text-[10px] text-slate-500 leading-snug mt-0.5 line-clamp-2">{{ $tplMeta['description'] }}</p>
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div class="sm:col-span-3">
                                        <label for="mt-field-size" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Card Size / Paper Format *</label>
                                        <select id="mt-field-size" name="card_size"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                            @foreach ($cardSizes as $sizeKey => $sizeMeta)
                                                <option value="{{ $sizeKey }}">
                                                    {{ $sizeMeta['label'] }} — {{ $sizeMeta['hint'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label for="mt-field-width" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Width (px)</label>
                                        <input type="number" id="mt-field-width" name="card_width" min="400" max="5000" value="1080"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold text-slate-800 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                    </div>
                                    <div>
                                        <label for="mt-field-height" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Height (px)</label>
                                        <input type="number" id="mt-field-height" name="card_height" min="400" max="5000" value="1080"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm font-semibold text-slate-800 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                                    </div>
                                    <div class="flex items-end">
                                        <p id="mt-size-hint" class="text-[11px] font-medium text-slate-500 pb-2 leading-snug">
                                            1080 × 1080 px (Square)
                                        </p>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5">
                                    <label class="flex items-center gap-2.5 text-xs font-semibold text-slate-700 cursor-pointer">
                                        <input type="checkbox" id="mt-field-chairperson" name="requires_chairperson" value="1"
                                            class="rounded border-slate-300 text-[#EC008C] focus:ring-[#EC008C]">
                                        Include Chairperson Name &amp; Designation fields
                                    </label>
                                </div>

                                <div>
                                    <label for="mt-field-status" class="block text-xs font-bold uppercase text-slate-600 mb-1.5">Status</label>
                                    <select id="mt-field-status" name="is_active"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] outline-none">
                                        <option value="1">Active (Visible in Dropdown)</option>
                                        <option value="0">Inactive (Hidden)</option>
                                    </select>
                                </div>

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-end gap-2.5">
                                    <button type="button" onclick="closeMeetingTypeModal()"
                                        class="rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 font-bold px-4 py-2.5 text-xs sm:text-sm transition cursor-pointer">
                                        Cancel
                                    </button>
                                    <button type="submit" id="mt-modal-submit"
                                        class="rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] hover:opacity-95 text-white font-bold px-5 py-2.5 text-xs sm:text-sm shadow-sm transition cursor-pointer">
                                        Add Meeting Type
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                @elseif ($activeTab === 'logs')
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div class="p-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                            <form method="GET" action="{{ route('invitation.admin.dashboard') }}"
                                class="flex flex-wrap gap-2 items-center">
                                <input type="hidden" name="tab" value="logs">
                                <input type="text" name="speaker_search" value="{{ $filters['speaker_search'] }}"
                                    placeholder="Speaker, venue, event..."
                                    class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                <select name="log_employee_id" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    <option value="">All Employees</option>
                                    @foreach ($allEmployees as $ae)
                                        <option value="{{ $ae->employee_id }}"
                                            @selected($filters['log_employee_id'] === $ae->employee_id)>
                                            {{ $ae->employee_id }} — {{ $ae->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <select name="action_taken" class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                    <option value="">All Actions</option>
                                    @foreach ($actions as $act)
                                        <option value="{{ $act }}" @selected($filters['action_taken'] === $act)>{{ $act }}</option>
                                    @endforeach
                                </select>
                                <input type="date" name="date_from" value="{{ $filters['date_from'] }}"
                                    class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                <input type="date" name="date_to" value="{{ $filters['date_to'] }}"
                                    class="rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                <button type="submit"
                                    class="rounded-xl bg-[#1D1B5A] text-white font-bold px-4 py-2 text-sm cursor-pointer">Apply</button>
                            </form>

                            <a href="{{ route('invitation.admin.logs.export', request()->query()) }}"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-[#EC008C] hover:opacity-95 text-white font-bold px-4 py-2 text-sm shadow-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3" />
                                </svg>
                                Export .xlsx
                            </a>
                        </div>

                        <div class="px-4 py-3 bg-slate-50/70 border-y border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600">
                                <span>Show</span>
                                <select id="inv-logs-dt-length"
                                    class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="-1">All</option>
                                </select>
                                <span>entries</span>
                            </label>
                            <input type="search" id="inv-logs-dt-search" placeholder="Search ID, employee, speaker, venue..."
                                class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                        </div>

                        <div class="overflow-x-auto">
                            <table id="inv-logs-datatable" class="min-w-full divide-y divide-slate-100 text-sm">
                                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500 select-none">
                                    <tr>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="id">
                                            <span class="inline-flex items-center gap-1">ID <span class="dt-sort-ind text-slate-400" data-col="id">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="employee">
                                            <span class="inline-flex items-center gap-1">Employee <span class="dt-sort-ind text-slate-400" data-col="employee">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="speaker">
                                            <span class="inline-flex items-center gap-1">Speaker &amp; Event <span class="dt-sort-ind text-slate-400" data-col="speaker">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="venue">
                                            <span class="inline-flex items-center gap-1">Venue &amp; Date <span class="dt-sort-ind text-slate-400" data-col="venue">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="action">
                                            <span class="inline-flex items-center gap-1">Action <span class="dt-sort-ind text-slate-400" data-col="action">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left">Card</th>
                                    </tr>
                                </thead>
                                <tbody id="inv-logs-dt-body" class="divide-y divide-slate-100">
                                    @foreach ($logs as $log)
                                        <tr class="dt-row hover:bg-slate-50/70"
                                            data-id="{{ $log->id }}"
                                            data-employee="{{ strtolower($log->employee_name_snapshot.' '.$log->employee_id_snapshot) }}"
                                            data-speaker="{{ strtolower($log->speaker_name) }}"
                                            data-venue="{{ strtolower($log->venue_name) }}"
                                            data-action="{{ strtolower($log->action_taken) }}"
                                            data-search="{{ strtolower(trim($log->formatted_invitation_id.' '.$log->employee_name_snapshot.' '.$log->employee_id_snapshot.' '.$log->speaker_name.' '.($log->chairperson_name ?? '').' '.($log->meeting_type_name ?? '').' '.$log->event_title.' '.$log->venue_name.' '.$log->event_date.' '.$log->action_taken)) }}">
                                            <td class="px-4 py-3 font-mono text-xs font-bold text-[#EC008C]">
                                                {{ $log->formatted_invitation_id }}</td>
                                            <td class="px-4 py-3">
                                                <p class="font-semibold text-slate-900">{{ $log->employee_name_snapshot }}</p>
                                                <p class="text-xs font-mono text-slate-500">{{ $log->employee_id_snapshot }}</p>
                                            </td>
                                            <td class="px-4 py-3">
                                                <p class="font-bold text-slate-900">{{ $log->speaker_name }}</p>
                                                @if ($log->chairperson_name)
                                                    <p class="text-xs text-slate-700">Chair: {{ $log->chairperson_name }}</p>
                                                @endif
                                                <p class="text-xs text-slate-500">
                                                    @if ($log->meeting_type_name)
                                                        <span class="font-semibold text-[#AD0912]">{{ $log->meeting_type_name }}</span> &bull;
                                                    @endif
                                                    {{ $log->event_title }}
                                                </p>
                                            </td>
                                            <td class="px-4 py-3">
                                                <p class="text-slate-800">{{ $log->venue_name }}</p>
                                                <p class="text-xs text-slate-500">{{ $log->event_date }} &bull;
                                                    {{ $log->event_time }}</p>
                                            </td>
                                            <td class="px-4 py-3"><span
                                                    class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ $log->action_taken }}</span>
                                            </td>
                                            <td class="px-4 py-3">
                                                @if ($log->image_path)
                                                    <a href="{{ route('invitation.admin.logs.image', $log) }}" target="_blank"
                                                        class="text-xs font-bold text-[#1D1B5A] hover:underline">View Image</a>
                                                @else
                                                    <span class="text-xs text-slate-400">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr id="inv-logs-dt-empty" class="{{ $logs->isEmpty() ? '' : 'hidden' }}">
                                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No invitation logs found.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="px-4 py-3 bg-slate-50/70 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                            <p id="inv-logs-dt-info" class="font-medium">Showing 0 of 0 entries</p>
                            <div id="inv-logs-dt-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                        </div>
                    </div>

                @else
                    <div class="space-y-4">
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600">
                                <span>Show</span>
                                <select id="inv-gal-length"
                                    class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                    <option value="12" selected>12</option>
                                    <option value="24">24</option>
                                    <option value="48">48</option>
                                    <option value="-1">All</option>
                                </select>
                                <span>cards</span>
                            </label>
                            <input type="search" id="inv-gal-search" placeholder="Search ID, employee, speaker, venue..."
                                class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                        </div>

                        <div id="inv-gal-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($galleryInvitations as $card)
                                <div class="inv-gal-item bg-white rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col"
                                    data-search="{{ strtolower(trim($card->formatted_invitation_id.' '.$card->employee_id_snapshot.' '.$card->speaker_name.' '.($card->meeting_type_name ?? '').' '.$card->venue_name.' '.$card->event_date)) }}">
                                    <div class="aspect-square bg-white border-b border-slate-100 overflow-hidden">
                                        <img src="{{ route('invitation.admin.logs.image', $card) }}" alt="{{ $card->event_title }}"
                                            loading="eager" decoding="async"
                                            class="w-full h-full object-contain">
                                    </div>
                                    <div class="p-4 space-y-2.5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <span
                                                class="text-xs font-mono font-bold text-[#EC008C]">{{ $card->formatted_invitation_id }}</span>
                                            <span class="text-xs text-slate-400">{{ $card->employee_id_snapshot }}</span>
                                        </div>
                                        <h3 class="mt-1 font-bold text-slate-900 text-sm">{{ $card->speaker_name }}</h3>
                                        @if ($card->meeting_type_name)
                                            <p class="text-[11px] font-bold text-[#AD0912]">{{ $card->meeting_type_name }}</p>
                                        @endif
                                        <p class="text-xs text-slate-500">{{ $card->venue_name }} &bull; {{ $card->event_date }}</p>
                                        <pre
                                            class="mt-2 p-2.5 rounded-xl bg-slate-50 text-[11px] text-slate-700 whitespace-pre-wrap font-sans max-h-28 overflow-y-auto">{{ $card->caption_text }}</pre>
                                    </div>
                                    <button type="button" onclick="copyAdminCaption(@js($card->caption_text), this)"
                                        class="w-full rounded-xl bg-[#1D1B5A] hover:bg-[#141242] text-white text-xs font-bold py-2 px-3 cursor-pointer transition">
                                        Copy Caption
                                    </button>
                                </div>
                            </div>
                            @endforeach
                            <div id="inv-gal-empty" class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 {{ $galleryInvitations->isEmpty() ? '' : 'hidden' }}">
                                No matching invitation card images found.
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                            <p id="inv-gal-info" class="font-medium">Showing 0 of 0 items</p>
                            <div id="inv-gal-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                        </div>
                    </div>
                @endif
            </main>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function toggleInvAdminSidebar(open) {
            const sidebar = document.getElementById('inv-admin-sidebar');
            const backdrop = document.getElementById('inv-admin-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
        }

        @if ($activeTab === 'gallery')
            window.initEvonileGallery({
                gridId: 'inv-gal-grid',
                itemSelector: '.inv-gal-item',
                emptyId: 'inv-gal-empty',
                infoId: 'inv-gal-info',
                paginationId: 'inv-gal-pagination',
                searchId: 'inv-gal-search',
                lengthId: 'inv-gal-length',
            });
        @endif

        @if ($activeTab === 'employees')
            window.initEvonileDataTable({
                tbodyId: 'inv-emp-dt-body',
                emptyId: 'inv-emp-dt-empty',
                infoId: 'inv-emp-dt-info',
                paginationId: 'inv-emp-dt-pagination',
                searchId: 'inv-emp-dt-search',
                lengthId: 'inv-emp-dt-length',
                statusId: 'inv-emp-dt-status',
                defaultSortCol: 'empid',
                defaultSortDir: 'asc',
            });
        @endif

        @if ($activeTab === 'logs')
            window.initEvonileDataTable({
                tbodyId: 'inv-logs-dt-body',
                emptyId: 'inv-logs-dt-empty',
                infoId: 'inv-logs-dt-info',
                paginationId: 'inv-logs-dt-pagination',
                searchId: 'inv-logs-dt-search',
                lengthId: 'inv-logs-dt-length',
                numericCols: ['id'],
                defaultSortCol: 'id',
                defaultSortDir: 'desc',
            });
        @endif

        @if ($activeTab === 'meeting_types')
            const mtStoreUrl = @json(route('invitation.admin.meeting-types.store'));
            const mtDefaultOrder = {{ (int) ($meetingTypes->max('sort_order') ?? 0) + 1 }};
            const mtCardSizes = @json($cardSizes);

            function syncCardSizeInputs(sizeKey, customW = null, customH = null) {
                const sizeSelect = document.getElementById('mt-field-size');
                const widthInput = document.getElementById('mt-field-width');
                const heightInput = document.getElementById('mt-field-height');
                const hintEl = document.getElementById('mt-size-hint');
                if (!sizeSelect || !widthInput || !heightInput) return;

                const key = mtCardSizes[sizeKey] ? sizeKey : 'square';
                sizeSelect.value = key;
                const meta = mtCardSizes[key];

                if (key === 'custom') {
                    widthInput.readOnly = false;
                    heightInput.readOnly = false;
                    widthInput.classList.remove('bg-slate-100', 'text-slate-500');
                    heightInput.classList.remove('bg-slate-100', 'text-slate-500');
                    if (customW) widthInput.value = customW;
                    if (customH) heightInput.value = customH;
                    if (hintEl) hintEl.textContent = 'Custom px (400–5000)';
                } else {
                    widthInput.value = meta.width;
                    heightInput.value = meta.height;
                    widthInput.readOnly = true;
                    heightInput.readOnly = true;
                    widthInput.classList.add('bg-slate-100', 'text-slate-500');
                    heightInput.classList.add('bg-slate-100', 'text-slate-500');
                    if (hintEl) hintEl.textContent = meta.hint;
                }
            }

            document.getElementById('mt-field-size')?.addEventListener('change', (e) => {
                syncCardSizeInputs(e.target.value);
            });

            function openAddMeetingTypeModal() {
                const modal = document.getElementById('meeting-type-modal');
                const form = document.getElementById('mt-modal-form');
                const methodInput = document.getElementById('mt-modal-method');
                document.getElementById('mt-modal-title').textContent = 'Add Meeting Type';
                document.getElementById('mt-modal-submit').textContent = 'Add Meeting Type';
                form.action = mtStoreUrl;
                methodInput.disabled = true;

                document.getElementById('mt-field-name').value = '';
                document.getElementById('mt-field-code').value = '';
                document.getElementById('mt-field-order').value = mtDefaultOrder;
                document.getElementById('mt-field-heading').value = '';
                document.getElementById('mt-field-chairperson').checked = false;
                selectTemplateRadio('classic_crimson');
                syncCardSizeInputs('square');
                document.getElementById('mt-field-status').value = '1';

                modal.classList.remove('hidden');
                setTimeout(() => document.getElementById('mt-field-name').focus(), 40);
            }

            function selectTemplateRadio(templateKey) {
                const target = templateKey || 'classic_crimson';
                const radios = document.querySelectorAll('.mt-template-radio');
                let matched = false;
                radios.forEach((r) => {
                    if (r.value === target) {
                        r.checked = true;
                        matched = true;
                    } else {
                        r.checked = false;
                    }
                });
                if (!matched && radios.length > 0) {
                    radios[0].checked = true;
                }
            }

            function openEditMeetingTypeModal(item) {
                const modal = document.getElementById('meeting-type-modal');
                const form = document.getElementById('mt-modal-form');
                const methodInput = document.getElementById('mt-modal-method');
                document.getElementById('mt-modal-title').textContent = 'Edit Meeting Type';
                document.getElementById('mt-modal-submit').textContent = 'Save Changes';
                form.action = item.update_url;
                methodInput.disabled = false;

                document.getElementById('mt-field-name').value = item.name || '';
                document.getElementById('mt-field-code').value = item.short_code || '';
                document.getElementById('mt-field-order').value = item.sort_order ?? 1;
                document.getElementById('mt-field-heading').value = item.hero_title || '';
                document.getElementById('mt-field-chairperson').checked = Boolean(item.requires_chairperson);
                selectTemplateRadio(item.background_template || 'classic_crimson');
                syncCardSizeInputs(item.card_size || 'square', item.card_width || 1080, item.card_height || 1080);
                document.getElementById('mt-field-status').value = item.is_active ? '1' : '0';

                modal.classList.remove('hidden');
                setTimeout(() => document.getElementById('mt-field-name').focus(), 40);
            }

            function closeMeetingTypeModal() {
                document.getElementById('meeting-type-modal')?.classList.add('hidden');
            }

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeMeetingTypeModal();
            });

            // Client-side DataTable state (search, status filter, column sort, pagination)
            const mtState = {
                search: '',
                status: 'all',
                length: 10,
                page: 1,
                sortCol: 'order',
                sortDir: 'asc',
            };

            function sortMeetingTypesTable(col) {
                if (mtState.sortCol === col) {
                    mtState.sortDir = mtState.sortDir === 'asc' ? 'desc' : 'asc';
                } else {
                    mtState.sortCol = col;
                    mtState.sortDir = 'asc';
                }
                mtState.page = 1;
                renderMeetingTypesDataTable();
            }

            function renderMeetingTypesDataTable() {
                const tbody = document.getElementById('mt-dt-body');
                const emptyRow = document.getElementById('mt-dt-empty');
                const infoEl = document.getElementById('mt-dt-info');
                const pagEl = document.getElementById('mt-dt-pagination');
                if (!tbody) return;

                const allRows = Array.from(tbody.querySelectorAll('tr.mt-dt-row'));
                const q = mtState.search.trim().toLowerCase();

                const filtered = allRows.filter((row) => {
                    const matchStatus = mtState.status === 'all' || row.dataset.status === mtState.status;
                    const matchSearch = !q || (row.dataset.search || '').includes(q);
                    return matchStatus && matchSearch;
                });

                filtered.sort((a, b) => {
                    let av = a.dataset[mtState.sortCol] || '';
                    let bv = b.dataset[mtState.sortCol] || '';
                    if (mtState.sortCol === 'order') {
                        const diff = (parseInt(av, 10) || 0) - (parseInt(bv, 10) || 0);
                        return mtState.sortDir === 'asc' ? diff : -diff;
                    }
                    const cmp = av.localeCompare(bv);
                    return mtState.sortDir === 'asc' ? cmp : -cmp;
                });

                filtered.forEach((row) => tbody.insertBefore(row, emptyRow));

                document.querySelectorAll('.mt-sort-ind').forEach((ind) => {
                    if (ind.dataset.col === mtState.sortCol) {
                        ind.innerHTML = mtState.sortDir === 'asc' ? '&#9650;' : '&#9660;';
                        ind.classList.remove('text-slate-400');
                        ind.classList.add('text-[#EC008C]');
                    } else {
                        ind.innerHTML = '&#8597;';
                        ind.classList.add('text-slate-400');
                        ind.classList.remove('text-[#EC008C]');
                    }
                });

                const total = filtered.length;
                const perPage = mtState.length === -1 ? Math.max(total, 1) : mtState.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (mtState.page > totalPages) mtState.page = totalPages;

                const startIdx = (mtState.page - 1) * perPage;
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
                                    mtState.page = targetPage;
                                    renderMeetingTypesDataTable();
                                });
                            }
                            pagEl.appendChild(btn);
                        };

                        addBtn('Prev', mtState.page - 1, mtState.page === 1, false);
                        for (let p = 1; p <= totalPages; p++) {
                            addBtn(String(p), p, false, p === mtState.page);
                        }
                        addBtn('Next', mtState.page + 1, mtState.page === totalPages, false);
                    }
                }
            }

            document.getElementById('mt-dt-search')?.addEventListener('input', (e) => {
                mtState.search = e.target.value;
                mtState.page = 1;
                renderMeetingTypesDataTable();
            });
            document.getElementById('mt-dt-status')?.addEventListener('change', (e) => {
                mtState.status = e.target.value;
                mtState.page = 1;
                renderMeetingTypesDataTable();
            });
            document.getElementById('mt-dt-length')?.addEventListener('change', (e) => {
                mtState.length = parseInt(e.target.value, 10) || 10;
                mtState.page = 1;
                renderMeetingTypesDataTable();
            });

            renderMeetingTypesDataTable();
        @endif

        function copyAdminCaption(text, btn) {
            const fallback = () => new Promise((resolve, reject) => {
                const ta = document.createElement('textarea');
                ta.value = text || '';
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.top = '-9999px';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.focus();
                ta.select();
                try {
                    const ok = document.execCommand('copy');
                    document.body.removeChild(ta);
                    if (ok) resolve();
                    else reject(new Error('execCommand copy failed'));
                } catch (err) {
                    document.body.removeChild(ta);
                    reject(err);
                }
            });

            const op = (navigator.clipboard && window.isSecureContext)
                ? navigator.clipboard.writeText(text).catch(fallback)
                : fallback();

            op.then(() => {
                if (btn) {
                    const orig = btn.textContent;
                    btn.textContent = 'Copied!';
                    setTimeout(() => { btn.textContent = orig; }, 1800);
                }
            }).catch((err) => console.error('Copy failed:', err));
        }
    </script>
@endpush