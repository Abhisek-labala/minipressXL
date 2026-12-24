@extends('layouts.app')

@section('title', 'Invitation Admin Panel — Dashboard')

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
                    @foreach (['overview' => 'Overview', 'employees' => 'Employees', 'logs' => 'Logs', 'gallery' => 'Gallery'] as $k => $lbl)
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
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-100 text-sm">
                                    <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                                        <tr>
                                            <th class="px-4 py-3 text-left">Employee ID</th>
                                            <th class="px-4 py-3 text-left">Name</th>
                                            <th class="px-4 py-3 text-left">Region</th>
                                            <th class="px-4 py-3 text-left">Status</th>
                                            <th class="px-4 py-3 text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @forelse ($employees as $emp)
                                            <tr class="hover:bg-slate-50/70">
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
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">No invitation employees
                                                    found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-4 border-t border-slate-100">{{ $employees->links() }}</div>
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

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-100 text-sm">
                                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3 text-left">ID</th>
                                        <th class="px-4 py-3 text-left">Employee</th>
                                        <th class="px-4 py-3 text-left">Speaker &amp; Event</th>
                                        <th class="px-4 py-3 text-left">Venue &amp; Date</th>
                                        <th class="px-4 py-3 text-left">Action</th>
                                        <th class="px-4 py-3 text-left">Card</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($logs as $log)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="px-4 py-3 font-mono text-xs font-bold text-[#EC008C]">
                                                {{ $log->formatted_invitation_id }}</td>
                                            <td class="px-4 py-3">
                                                <p class="font-semibold text-slate-900">{{ $log->employee_name_snapshot }}</p>
                                                <p class="text-xs font-mono text-slate-500">{{ $log->employee_id_snapshot }}</p>
                                            </td>
                                            <td class="px-4 py-3">
                                                <p class="font-bold text-slate-900">{{ $log->speaker_name }}</p>
                                                <p class="text-xs text-slate-500">{{ $log->event_title }}</p>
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
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-8 text-center text-slate-500">No invitation logs found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t border-slate-100">{{ $logs->links() }}</div>
                    </div>

                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($galleryInvitations as $card)
                            <div
                                class="bg-white rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                                <div class="aspect-[4/5] bg-slate-100 overflow-hidden">
                                    <img src="{{ route('invitation.admin.logs.image', $card) }}" alt="{{ $card->event_title }}"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="p-4 space-y-2.5 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between">
                                            <span
                                                class="text-xs font-mono font-bold text-[#EC008C]">{{ $card->formatted_invitation_id }}</span>
                                            <span class="text-xs text-slate-400">{{ $card->employee_id_snapshot }}</span>
                                        </div>
                                        <h3 class="mt-1 font-bold text-slate-900 text-sm">{{ $card->speaker_name }}</h3>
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
                        @empty
                            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                                No invitation card images stored yet.
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-6">{{ $galleryInvitations->links() }}</div>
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