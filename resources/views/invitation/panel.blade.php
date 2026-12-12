@extends('layouts.app')

@section('title', 'Invitation Workspace — Employee Panel')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
        }

        .studio-grid {
            background-color: #eef2f7;
            background-image: radial-gradient(#cbd5e1 1.1px, transparent 1.1px);
            background-size: 18px 18px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            #print-only-root {
                display: flex !important;
                width: 100% !important;
                height: 100vh !important;
                align-items: center !important;
                justify-content: center !important;
            }

            #print-only-img {
                max-width: 100% !important;
                max-height: 100vh !important;
                object-fit: contain !important;
            }
        }
    </style>
@endpush

@section('content')
    <div id="print-only-root" class="hidden">
        <img id="print-only-img" alt="Invitation Card">
    </div>

    <div class="min-h-screen bg-slate-100 flex no-print">
        <div id="inv-sidebar-backdrop" onclick="toggleInvSidebar(false)"
            class="hidden fixed inset-0 z-30 bg-slate-900/60 lg:hidden"></div>

        {{-- Left Sidebar --}}
        <aside id="inv-sidebar"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-[#1D1B5A] text-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen transition-transform duration-200 ease-in-out shrink-0 shadow-xl">
            <div class="p-4 border-b border-white/10 flex items-center justify-between gap-2">
                <div class="bg-white rounded-xl px-3 py-2 shadow-sm w-full flex items-center justify-center">
                    <img src="{{ asset('images/evonile-logo.svg') }}" alt="Evonile" class="h-12 w-auto object-contain">
                </div>
                <button type="button" onclick="toggleInvSidebar(false)"
                    class="lg:hidden text-slate-400 hover:text-white p-1 cursor-pointer shrink-0">&times;</button>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1.5 overflow-y-auto">
                <p class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">Workspace</p>

                <a href="{{ route('invitation.panel', ['tab' => 'create']) }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'create' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Invitation
                </a>

                <a href="{{ route('invitation.panel', ['tab' => 'cards']) }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'cards' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        My Cards
                    </span>
                    <span
                        class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'cards' ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-200' }}">
                        {{ $myStats['stored_cards'] }}
                    </span>
                </a>

                <a href="{{ route('invitation.panel', ['tab' => 'history']) }}"
                    class="flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-semibold transition {{ $activeTab === 'history' ? 'bg-[#EC008C] text-white shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        My History
                    </span>
                    <span
                        class="text-xs px-2 py-0.5 rounded-full {{ $activeTab === 'history' ? 'bg-white/20 text-white' : 'bg-white/10 text-slate-200' }}">
                        {{ $myStats['total_invitations'] }}
                    </span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10 space-y-3">
                <div class="rounded-xl bg-white/10 px-3 py-2.5 flex items-center gap-2.5">
                    <div
                        class="w-8 h-8 rounded-lg bg-[#EC008C] text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                        {{ strtoupper(substr($employee->full_name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">{{ $employee->full_name }}</p>
                        <p class="text-[11px] font-mono text-pink-200 truncate">{{ $employee->employee_id }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('invitation.logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold py-2.5 transition cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header
                class="bg-white/90 backdrop-blur border-b border-slate-200 px-4 sm:px-8 py-4 flex items-center justify-between gap-4 sticky top-0 z-20">
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleInvSidebar(true)"
                        class="lg:hidden rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-extrabold text-[#1D1B5A]">
                            @if ($activeTab === 'create')
                                Create Speaker &amp; Venue Invitation
                            @elseif ($activeTab === 'cards')
                                My Saved Invitation Cards
                            @else
                                My Invitation History
                            @endif
                        </h1>
                        <p class="text-xs text-slate-500">Design your invitation card, download the PNG, and copy the
                            ready-to-paste caption.</p>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-8">
                @if ($activeTab === 'create')
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        {{-- Left Form --}}
                        <div class="lg:col-span-5 space-y-5">
                            {{-- Program & Speaker Card --}}
                            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-4">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="w-7 h-7 rounded-lg bg-pink-50 text-[#EC008C] flex items-center justify-center font-bold text-xs">1</span>
                                        <h2 class="text-sm font-extrabold text-[#1D1B5A] uppercase tracking-wide">Program &amp;
                                            Speaker</h2>
                                    </div>
                                    <span
                                        class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Live
                                        Preview</span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="sm:col-span-2">
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Event
                                            / Program Title *</label>
                                        <input type="text" id="inv_event_title" value=""
                                            placeholder="e.g. Scientific CME Symposium"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Speaker
                                            Name *</label>
                                        <input type="text" id="inv_speaker_name" value="" placeholder="e.g. Dr. Arvind Mehta"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Speaker
                                            Designation</label>
                                        <input type="text" id="inv_speaker_designation" value=""
                                            placeholder="e.g. MD, Senior Cardiologist"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Session
                                            / Topic</label>
                                        <input type="text" id="inv_speaker_topic" value=""
                                            placeholder="e.g. Hypertension Management & Clinical Updates"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Speaker
                                            Photo (Optional)</label>
                                        <input type="file" id="inv_speaker_photo" accept="image/*"
                                            class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#1D1B5A]/10 file:text-[#1D1B5A] hover:file:bg-[#1D1B5A]/15 cursor-pointer">
                                    </div>
                                </div>
                            </div>

                            {{-- Venue & Schedule Card --}}
                            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-4">
                                <div class="flex items-center gap-2 border-b border-slate-100 pb-3">
                                    <span
                                        class="w-7 h-7 rounded-lg bg-indigo-50 text-[#1D1B5A] flex items-center justify-center font-bold text-xs">2</span>
                                    <h2 class="text-sm font-extrabold text-[#1D1B5A] uppercase tracking-wide">Venue, Schedule
                                        &amp; Guest</h2>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Venue
                                            Name *</label>
                                        <input type="text" id="inv_venue_name" value="" placeholder="e.g. Hotel Taj Residency"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Venue
                                            Address / City</label>
                                        <input type="text" id="inv_venue_address" value="" placeholder="e.g. MG Road, Bengaluru"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Event
                                            Date *</label>
                                        <input type="text" id="inv_event_date" value="" placeholder="e.g. 20 Dec 2026"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Event
                                            Time *</label>
                                        <input type="text" id="inv_event_time" value="" placeholder="e.g. 7:30 PM Onwards"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Invited
                                            Doctor / Guest Name (Optional)</label>
                                        <input type="text" id="inv_recipient_name" value="" placeholder="e.g. Dr. Suresh Iyer"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>
                                </div>
                            </div>

                            {{-- Caption & Actions Card --}}
                            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs">3</span>
                                        <label for="inv_caption_text"
                                            class="text-sm font-extrabold text-[#1D1B5A] uppercase tracking-wide">
                                            Copy-Paste Caption
                                        </label>
                                    </div>
                                    <button type="button" onclick="resetAutoCaption()"
                                        class="text-xs font-bold text-[#EC008C] hover:underline cursor-pointer">
                                        Reset Auto-Caption
                                    </button>
                                </div>

                                <textarea id="inv_caption_text" rows="6"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-3.5 py-2.5 text-sm text-slate-800 leading-relaxed focus:bg-white focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition"></textarea>

                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-1">
                                    <button type="button" id="btn-copy-caption" onclick="copyCaption()"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#1D1B5A] hover:bg-[#141242] text-white font-bold px-3.5 py-2.5 text-xs sm:text-sm shadow-sm transition cursor-pointer">
                                        Copy Caption
                                    </button>
                                    <button type="button" onclick="downloadInvitationImage()"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-[#EC008C] hover:opacity-95 text-white font-bold px-3.5 py-2.5 text-xs sm:text-sm shadow-sm shadow-[#EC008C]/25 transition cursor-pointer">
                                        Download PNG
                                    </button>
                                    <button type="button" onclick="printInvitationImage()"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-800 font-bold px-3.5 py-2.5 text-xs sm:text-sm transition cursor-pointer">
                                        Print Card
                                    </button>
                                    <button type="button" onclick="saveInvitationOnly()"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-emerald-300 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold px-3.5 py-2.5 text-xs sm:text-sm transition cursor-pointer">
                                        Save
                                    </button>
                                </div>
                                <p id="inv_status_msg" class="text-xs font-semibold text-emerald-700 hidden"></p>
                            </div>
                        </div>

                        {{-- Right Canvas Preview --}}
                        <div
                            class="lg:col-span-7 lg:sticky lg:top-24 studio-grid rounded-3xl border border-slate-200/90 p-5 sm:p-8 flex flex-col items-center justify-center shadow-inner">
                            <div class="mb-3 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-500">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                HD Invitation Card (1080 &times; 1350)
                            </div>
                            <div
                                class="w-full max-w-[460px] bg-white rounded-3xl shadow-2xl shadow-[#1D1B5A]/20 overflow-hidden border border-white">
                                <canvas id="invitation-canvas" width="1080" height="1350" class="w-full h-auto block"></canvas>
                            </div>
                        </div>
                    </div>

                @elseif ($activeTab === 'cards')
                    @if ($myCards->isEmpty())
                        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center shadow-sm">
                            <p class="text-slate-600 font-semibold">No invitation cards saved yet.</p>
                            <a href="{{ route('invitation.panel', ['tab' => 'create']) }}"
                                class="mt-4 inline-block rounded-xl bg-gradient-to-r from-[#1D1B5A] to-[#EC008C] text-white font-bold px-5 py-2.5 text-sm shadow-sm">
                                Create Your First Invitation
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($myCards as $card)
                                <div
                                    class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col">
                                    <div class="aspect-[4/5] bg-slate-100 overflow-hidden">
                                        <img src="{{ route('invitation.my-image', $card) }}" alt="{{ $card->event_title }}"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                        <div>
                                            <div class="flex items-center justify-between gap-2">
                                                <span
                                                    class="text-[11px] font-mono font-bold text-[#EC008C]">{{ $card->formatted_invitation_id }}</span>
                                                <span
                                                    class="text-[11px] text-slate-400">{{ $card->created_at?->format('d M Y, h:i A') }}</span>
                                            </div>
                                            <h3 class="mt-1 font-bold text-slate-900 text-sm">{{ $card->speaker_name }}</h3>
                                            <p class="text-xs text-slate-500">{{ $card->venue_name }} &bull; {{ $card->event_date }}</p>
                                        </div>
                                        <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                                            <button type="button" onclick="copyTextValue(@js($card->caption_text), this)"
                                                class="flex-1 rounded-xl bg-[#1D1B5A] text-white text-xs font-bold py-2 px-3 cursor-pointer hover:bg-[#141242] transition">
                                                Copy Caption
                                            </button>
                                            <a href="{{ route('invitation.my-image', [$card, 'download' => 1]) }}"
                                                class="rounded-xl bg-[#EC008C] text-white text-xs font-bold py-2 px-3 hover:bg-[#cf007a] transition">
                                                Download
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6">{{ $myCards->links() }}</div>
                    @endif

                @else
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
                                    <tr>
                                        <th class="px-4 py-3 text-left">ID</th>
                                        <th class="px-4 py-3 text-left">Event &amp; Speaker</th>
                                        <th class="px-4 py-3 text-left">Venue &amp; Schedule</th>
                                        <th class="px-4 py-3 text-left">Action</th>
                                        <th class="px-4 py-3 text-left">Created</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @forelse ($myInvitations as $item)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="px-4 py-3 font-mono text-xs font-bold text-[#EC008C]">
                                                {{ $item->formatted_invitation_id }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <p class="font-bold text-slate-900">{{ $item->speaker_name }}</p>
                                                <p class="text-xs text-slate-500">{{ $item->event_title }}</p>
                                            </td>
                                            <td class="px-4 py-3">
                                                <p class="font-medium text-slate-800">{{ $item->venue_name }}</p>
                                                <p class="text-xs text-slate-500">{{ $item->event_date }} &bull;
                                                    {{ $item->event_time }}
                                                </p>
                                            </td>
                                            <td class="px-4 py-3">
                                                <span
                                                    class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ $item->action_taken }}</span>
                                            </td>
                                            <td class="px-4 py-3 text-xs text-slate-500">
                                                {{ $item->created_at?->format('d M Y, h:i A') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">No invitation history yet.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t border-slate-100">{{ $myInvitations->links() }}</div>
                    </div>
                @endif
            </main>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function toggleInvSidebar(open) {
            const sidebar = document.getElementById('inv-sidebar');
            const backdrop = document.getElementById('inv-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function writeToClipboard(text) {
            if (navigator.clipboard && window.isSecureContext) {
                return navigator.clipboard.writeText(text).catch(() => fallbackCopy(text));
            }
            return fallbackCopy(text);
        }

        function fallbackCopy(text) {
            return new Promise((resolve, reject) => {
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
        }

        function copyTextValue(text, btn) {
                writeToClipboard(text).then(() => {
                    if (btn) {
                        const orig = btn.textContent;
                        btn.textContent = 'Copied!';
                        setTimeout(() => { btn.textContent = orig; }, 1800);
                    }
            }).catch((err) => console.error('Copy failed:', err));
        }

        @if ($activeTab === 'create')
            const canvas = document.getElementById('invitation-canvas');
            const ctx = canvas.getContext('2d');
            let speakerPhotoImg = null;
            const evonileLogoImg = new Image();
            evonileLogoImg.src = @json(asset('images/evonile-logo.svg'));
            let evonileLogoLoaded = false;
            evonileLogoImg.onload = () => {
                evonileLogoLoaded = true;
                renderInvitationCard();
            };
            let captionManuallyEdited = false;
            let lastSavedPath = null;

            const fields = {
                eventTitle: document.getElementById('inv_event_title'),
                speakerName: document.getElementById('inv_speaker_name'),
                speakerDesignation: document.getElementById('inv_speaker_designation'),
                speakerTopic: document.getElementById('inv_speaker_topic'),
                venueName: document.getElementById('inv_venue_name'),
                venueAddress: document.getElementById('inv_venue_address'),
                eventDate: document.getElementById('inv_event_date'),
                eventTime: document.getElementById('inv_event_time'),
                recipientName: document.getElementById('inv_recipient_name'),
                captionText: document.getElementById('inv_caption_text'),
            };

            function buildAutoCaption() {
                const recipient = fields.recipientName.value.trim();
                const greeting = recipient ? `Dear ${recipient},` : 'Dear Doctor,';
                const title = fields.eventTitle.value.trim() || 'Scientific CME Symposium';
                const speaker = fields.speakerName.value.trim() || 'Distinguished Speaker';
                const desig = fields.speakerDesignation.value.trim();
                const topic = fields.speakerTopic.value.trim();
                const venue = fields.venueName.value.trim() || 'Venue TBA';
                const address = fields.venueAddress.value.trim();
                const date = fields.eventDate.value.trim() || 'Date TBA';
                const time = fields.eventTime.value.trim() || 'Time TBA';

                let lines = [
                    greeting,
                    '',
                    `You are cordially invited to *${title}*!`,
                    '',
                    `🎙 *Speaker:* ${speaker}${desig ? ` (${desig})` : ''}`,
                ];
                if (topic) lines.push(`📌 *Topic:* ${topic}`);
                lines.push(`📍 *Venue:* ${venue}${address ? `, ${address}` : ''}`);
                lines.push(`📅 *Date:* ${date}`);
                lines.push(`⏰ *Time:* ${time}`);
                lines.push('');
                lines.push('We look forward to your gracious presence.');
                return lines.join('\n');
            }

            function resetAutoCaption() {
                captionManuallyEdited = false;
                fields.captionText.value = buildAutoCaption();
            }

            function wrapText(context, text, x, y, maxWidth, lineHeight, maxLines = 4) {
                const words = text.split(/\s+/);
                let line = '';
                let lines = [];
                for (let i = 0; i < words.length; i++) {
                    const testLine = line ? line + ' ' + words[i] : words[i];
                    if (context.measureText(testLine).width > maxWidth && line) {
                        lines.push(line);
                        line = words[i];
                        if (lines.length >= maxLines) break;
                    } else {
                        line = testLine;
                    }
                }
                if (line && lines.length < maxLines) lines.push(line);
                lines.forEach((l, idx) => context.fillText(l, x, y + idx * lineHeight));
                return lines.length * lineHeight;
            }

            function drawRoundedRect(x, y, w, h, r) {
                ctx.beginPath();
                ctx.moveTo(x + r, y);
                ctx.arcTo(x + w, y, x + w, y + h, r);
                ctx.arcTo(x + w, y + h, x, y + h, r);
                ctx.arcTo(x, y + h, x, y, r);
                ctx.arcTo(x, y, x + w, y, r);
                ctx.closePath();
            }

            function renderInvitationCard() {
                const W = canvas.width;
                const H = canvas.height;

                // Rich deep royal gradient background
                const bgGrad = ctx.createLinearGradient(0, 0, W, H);
                bgGrad.addColorStop(0, '#141242');
                bgGrad.addColorStop(0.5, '#1D1B5A');
                bgGrad.addColorStop(1, '#4A1259');
                ctx.fillStyle = bgGrad;
                ctx.fillRect(0, 0, W, H);

                // Subtle ambient glow orbs
                ctx.fillStyle = 'rgba(236, 0, 140, 0.18)';
                ctx.beginPath();
                ctx.arc(W - 60, 110, 230, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = 'rgba(226, 192, 125, 0.12)';
                ctx.beginPath();
                ctx.arc(80, H - 100, 240, 0, Math.PI * 2);
                ctx.fill();

                // Soft card shadow + main white card
                ctx.save();
                ctx.shadowColor = 'rgba(9, 8, 34, 0.45)';
                ctx.shadowBlur = 40;
                ctx.shadowOffsetY = 18;
                drawRoundedRect(58, 58, W - 116, H - 116, 40);
                ctx.fillStyle = '#FFFFFF';
                ctx.fill();
                ctx.restore();

                // Subtle champagne gold inner border
                drawRoundedRect(74, 74, W - 148, H - 148, 30);
                ctx.lineWidth = 2;
                ctx.strokeStyle = 'rgba(212, 175, 106, 0.45)';
                ctx.stroke();

                // Top gradient ribbon
                drawRoundedRect(58, 58, W - 116, 20, 10);
                const barGrad = ctx.createLinearGradient(58, 0, W - 58, 0);
                barGrad.addColorStop(0, '#1D1B5A');
                barGrad.addColorStop(0.5, '#EC008C');
                barGrad.addColorStop(1, '#D4AF6A');
                ctx.fillStyle = barGrad;
                ctx.fill();

                if (evonileLogoLoaded) {
                    const logoH = 66;
                    const logoW = (evonileLogoImg.width / evonileLogoImg.height) * logoH;
                    ctx.drawImage(evonileLogoImg, 96, 98, logoW, logoH);
                }

                ctx.textAlign = 'center';

                // Invitation pill
                drawRoundedRect(W / 2 - 205, 116, 410, 46, 23);
                ctx.fillStyle = '#FDF2F8';
                ctx.fill();
                ctx.lineWidth = 1.5;
                ctx.strokeStyle = 'rgba(236, 0, 140, 0.25)';
                ctx.stroke();

                ctx.fillStyle = '#EC008C';
                ctx.font = '800 20px "Plus Jakarta Sans", sans-serif';
                ctx.fillText('YOU ARE CORDIALLY INVITED', W / 2, 146);

                const recipient = fields.recipientName.value.trim();
                let cursorY = 212;
                if (recipient) {
                    ctx.fillStyle = '#475569';
                    ctx.font = '700 26px "Plus Jakarta Sans", sans-serif';
                    ctx.fillText(`Dear ${recipient},`, W / 2, cursorY);
                    cursorY += 46;
                }

                // Event Title
                ctx.fillStyle = '#1D1B5A';
                ctx.font = '800 46px "Plus Jakarta Sans", sans-serif';
                const titleH = wrapText(ctx, fields.eventTitle.value.trim() || 'Scientific CME Symposium', W / 2, cursorY, W - 220, 56, 2);
                cursorY += titleH + 18;

                // Gold divider line
                ctx.strokeStyle = '#D4AF6A';
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.moveTo(W / 2 - 60, cursorY);
                ctx.lineTo(W / 2 + 60, cursorY);
                ctx.stroke();
                cursorY += 28;

                // Speaker Photo / Monogram with double halo
                const centerX = W / 2;
                const photoY = cursorY + 95;
                const radius = 92;

                ctx.save();
                ctx.beginPath();
                ctx.arc(centerX, photoY, radius + 11, 0, Math.PI * 2);
                ctx.strokeStyle = 'rgba(212, 175, 106, 0.65)';
                ctx.lineWidth = 3;
                ctx.stroke();

                ctx.beginPath();
                ctx.arc(centerX, photoY, radius + 5, 0, Math.PI * 2);
                ctx.fillStyle = '#EC008C';
                ctx.fill();

                ctx.beginPath();
                ctx.arc(centerX, photoY, radius, 0, Math.PI * 2);
                ctx.clip();

                if (speakerPhotoImg) {
                    const scale = Math.max((radius * 2) / speakerPhotoImg.width, (radius * 2) / speakerPhotoImg.height);
                    const dw = speakerPhotoImg.width * scale;
                    const dh = speakerPhotoImg.height * scale;
                    ctx.drawImage(speakerPhotoImg, centerX - dw / 2, photoY - dh / 2, dw, dh);
                } else {
                    const avatarGrad = ctx.createLinearGradient(centerX - radius, photoY - radius, centerX + radius, photoY + radius);
                    avatarGrad.addColorStop(0, '#EEF2FF');
                    avatarGrad.addColorStop(1, '#FCE7F3');
                    ctx.fillStyle = avatarGrad;
                    ctx.fillRect(centerX - radius, photoY - radius, radius * 2, radius * 2);
                    const initials = (fields.speakerName.value.trim() || 'SP')
                        .split(/\s+/)
                        .slice(0, 2)
                        .map(w => w[0]?.toUpperCase() || '')
                        .join('');
                    ctx.fillStyle = '#1D1B5A';
                    ctx.font = '800 54px "Plus Jakarta Sans", sans-serif';
                    ctx.fillText(initials || 'SP', centerX, photoY + 18);
                }
                ctx.restore();

                cursorY = photoY + radius + 42;

                ctx.fillStyle = '#EC008C';
                ctx.font = '800 19px "Plus Jakarta Sans", sans-serif';
                ctx.fillText('KEYNOTE SPEAKER', W / 2, cursorY);
                cursorY += 44;

                ctx.fillStyle = '#0F172A';
                ctx.font = '800 40px "Plus Jakarta Sans", sans-serif';
                ctx.fillText(fields.speakerName.value.trim() || 'Speaker Name', W / 2, cursorY);
                cursorY += 36;

                const desig = fields.speakerDesignation.value.trim();
                if (desig) {
                    ctx.fillStyle = '#475569';
                    ctx.font = '600 24px "Plus Jakarta Sans", sans-serif';
                    ctx.fillText(desig, W / 2, cursorY);
                    cursorY += 38;
                }

                const topic = fields.speakerTopic.value.trim();
                if (topic) {
                    ctx.fillStyle = '#1D1B5A';
                    ctx.font = '700 25px "Plus Jakarta Sans", sans-serif';
                    const topicH = wrapText(ctx, `"${topic}"`, W / 2, cursorY + 8, W - 240, 34, 2);
                    cursorY += topicH + 18;
                } else {
                    cursorY += 16;
                }

                // Venue & Schedule Card
                const boxY = Math.max(cursorY + 10, 915);
                drawRoundedRect(112, boxY, W - 224, 252, 26);
                ctx.fillStyle = '#F8FAFC';
                ctx.fill();
                ctx.lineWidth = 2;
                ctx.strokeStyle = '#E2E8F0';
                ctx.stroke();

                ctx.fillStyle = '#EC008C';
                ctx.font = '800 19px "Plus Jakarta Sans", sans-serif';
                ctx.fillText('VENUE & SCHEDULE', W / 2, boxY + 46);

                ctx.fillStyle = '#0F172A';
                ctx.font = '800 31px "Plus Jakarta Sans", sans-serif';
                ctx.fillText(fields.venueName.value.trim() || 'Venue Name', W / 2, boxY + 95);

                const addr = fields.venueAddress.value.trim();
                if (addr) {
                    ctx.fillStyle = '#64748B';
                    ctx.font = '500 23px "Plus Jakarta Sans", sans-serif';
                    ctx.fillText(addr, W / 2, boxY + 132);
                }

                drawRoundedRect(164, boxY + 162, W - 328, 62, 18);
                const pillGrad = ctx.createLinearGradient(164, 0, W - 164, 0);
                pillGrad.addColorStop(0, '#1D1B5A');
                pillGrad.addColorStop(1, '#312E81');
                ctx.fillStyle = pillGrad;
                ctx.fill();

                ctx.fillStyle = '#FFFFFF';
                ctx.font = '700 24px "Plus Jakarta Sans", sans-serif';
                ctx.fillText(`${fields.eventDate.value.trim() || 'Date'}   •   ${fields.eventTime.value.trim() || 'Time'}`, W / 2, boxY + 201);

                ctx.fillStyle = '#94A3B8';
                ctx.font = '600 20px "Plus Jakarta Sans", sans-serif';
                ctx.fillText('We look forward to your gracious presence', W / 2, H - 102);

                if (!captionManuallyEdited) {
                    fields.captionText.value = buildAutoCaption();
                }
            }

            Object.values(fields).forEach(el => {
                if (!el) return;
                if (el === fields.captionText) {
                    el.addEventListener('input', () => { captionManuallyEdited = true; });
                } else {
                    el.addEventListener('input', () => {
                        lastSavedPath = null;
                        renderInvitationCard();
                    });
                }
            });

            document.getElementById('inv_speaker_photo').addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                if (!file) {
                    speakerPhotoImg = null;
                    renderInvitationCard();
                    return;
                }
                const reader = new FileReader();
                reader.onload = (ev) => {
                    const img = new Image();
                    img.onload = () => {
                        speakerPhotoImg = img;
                        lastSavedPath = null;
                        renderInvitationCard();
                    };
                    img.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            });

            async function persistInvitation(actionTaken) {
                const msgEl = document.getElementById('inv_status_msg');
                const payload = {
                    event_title: fields.eventTitle.value.trim(),
                    speaker_name: fields.speakerName.value.trim(),
                    speaker_designation: fields.speakerDesignation.value.trim() || null,
                    speaker_topic: fields.speakerTopic.value.trim() || null,
                    venue_name: fields.venueName.value.trim(),
                    venue_address: fields.venueAddress.value.trim() || null,
                    event_date: fields.eventDate.value.trim(),
                    event_time: fields.eventTime.value.trim(),
                    recipient_name: fields.recipientName.value.trim() || null,
                    caption_text: fields.captionText.value.trim(),
                    action_taken: actionTaken,
                    image_data: lastSavedPath ? null : canvas.toDataURL('image/png'),
                    image_path: lastSavedPath,
                };

                try {
                    const res = await fetch(@json(route('invitation.panel.store')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify(payload),
                    });
                    const data = await res.json();
                    if (res.ok && data.ok) {
                        if (data.image_path) lastSavedPath = data.image_path;
                        msgEl.textContent = `Saved (${data.invitation_id}) — ${actionTaken}.`;
                        msgEl.classList.remove('hidden', 'text-rose-700');
                        msgEl.classList.add('text-emerald-700');
                    } else {
                        msgEl.textContent = data.message || 'Please check required fields.';
                        msgEl.classList.remove('hidden', 'text-emerald-700');
                        msgEl.classList.add('text-rose-700');
                    }
                } catch (err) {
                    console.error(err);
                }
            }

            function copyCaption() {
                const btn = document.getElementById('btn-copy-caption');
                    writeToClipboard(fields.captionText.value).then(() => {
                        if (btn) {
                            const orig = btn.textContent;
                            btn.textContent = 'Copied!';
                            setTimeout(() => { btn.textContent = orig; }, 1800);
                        }
                        const msgEl = document.getElementById('inv_status_msg');
                        msgEl.textContent = 'Caption copied to clipboard! Ready to paste.';
                        msgEl.classList.remove('hidden', 'text-rose-700');
                        msgEl.classList.add('text-emerald-700');
                        persistInvitation('Copied');
                }).catch((err) => console.error('Copy failed:', err));
            }

            function downloadInvitationImage() {
                const link = document.createElement('a');
                link.download = `invitation-${Date.now()}.png`;
                link.href = canvas.toDataURL('image/png');
                link.click();
                persistInvitation('Downloaded');
            }

            function printInvitationImage() {
                const printImg = document.getElementById('print-only-img');
                printImg.src = canvas.toDataURL('image/png');
                persistInvitation('Printed');
                setTimeout(() => window.print(), 150);
            }

            function saveInvitationOnly() {
                persistInvitation('Generated');
            }

            renderInvitationCard();
        @endif
    </script>
@endpush