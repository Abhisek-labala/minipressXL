@extends('layouts.app')

@section('title', 'Evonile — Invitation Workspace')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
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
                    <img src="{{ asset('images/evonil_logo.png') }}" alt="Evonile" class="h-12 w-auto object-contain">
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
                                    <div class="flex items-center gap-2">

                                        <span
                                            class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700">Live
                                            Preview</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div class="sm:col-span-2">
                                        <label for="inv_meeting_type"
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Meeting
                                            Type *</label>
                                        <select id="inv_meeting_type"
                                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                            @forelse ($meetingTypes as $mt)
                                                @php
                                                    $defaultSelected = $meetingTypes->contains(fn ($t) => strcasecmp($t->name, 'Round Table Meeting') === 0)
                                                        ? strcasecmp($mt->name, 'Round Table Meeting') === 0
                                                        : $loop->first;
                                                @endphp
                                                <option value="{{ $mt->id }}" @selected($defaultSelected)>{{ $mt->name }}</option>
                                            @empty
                                                <option value="">Round Table Meeting</option>
                                            @endforelse
                                        </select>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Event
                                            / Program Title *</label>
                                        <input type="text" id="inv_event_title" value=""
                                            placeholder="e.g. RTM | Round Table Meeting"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Speaker
                                            Name *</label>
                                        <input type="text" id="inv_speaker_name" value="" placeholder="e.g. Dr. Ravikiran"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Speaker
                                            Designation</label>
                                        <input type="text" id="inv_speaker_designation" value=""
                                            placeholder="e.g. MD, DM – Nephrology, NH Medical College"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div id="inv_chairperson_fields" class="sm:col-span-2 hidden grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-rose-50/60 border border-rose-200/80 p-3.5">
                                        <div>
                                            <label
                                                class="block text-xs font-bold uppercase tracking-wider text-[#AD0912] mb-1.5">Chairperson
                                                Name</label>
                                            <input type="text" id="inv_chairperson_name" value="" placeholder="e.g. Dr. Rajesh Khanna"
                                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                        </div>

                                        <div>
                                            <label
                                                class="block text-xs font-bold uppercase tracking-wider text-[#AD0912] mb-1.5">Chairperson
                                                Designation</label>
                                            <input type="text" id="inv_chairperson_designation" value=""
                                                placeholder="e.g. Prof. & HOD, Medicine"
                                                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                        </div>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Session
                                            / Topic</label>
                                        <input type="text" id="inv_speaker_topic" value=""
                                            placeholder="e.g. Beyond BP Control: Managing Resistant Hypertension and Preserving Renal Function"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div class="sm:col-span-2">
                                        <div class="flex items-center justify-between mb-1.5">
                                            <label
                                                class="block text-xs font-bold uppercase tracking-wider text-slate-600">Speaker
                                                Photo (Optional)</label>
                                            <button type="button" id="btn_clear_speaker_photo" onclick="clearSpeakerPhoto()"
                                                class="hidden text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">
                                                Remove Photo
                                            </button>
                                        </div>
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
                                        <input type="text" id="inv_venue_name" value="" placeholder="e.g. NH Medical College"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Venue
                                            Address / City</label>
                                        <input type="text" id="inv_venue_address" value="" placeholder="e.g. Bengaluru"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Event
                                            Date *</label>
                                        <input type="text" id="inv_event_date" value="" placeholder="e.g. 04 December 2026"
                                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-medium focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none transition">
                                    </div>

                                    <div>
                                        <label
                                            class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Event
                                            Time *</label>
                                        <input type="text" id="inv_event_time" value="" placeholder="e.g. 01:00 PM"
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

                            <div
                                class="w-full max-w-[490px] bg-white rounded-2xl shadow-2xl shadow-[#1D1B5A]/15 overflow-hidden border border-slate-200">
                                <canvas id="invitation-canvas" width="1080" height="1080" class="w-full h-auto block"></canvas>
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
                                    <div class="aspect-square bg-white border-b border-slate-100 overflow-hidden">
                                        <img src="{{ route('invitation.my-image', $card) }}" alt="{{ $card->event_title }}"
                                            class="w-full h-full object-contain">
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
                                            @if ($card->meeting_type_name)
                                                <p class="text-[11px] font-bold text-[#AD0912]">{{ $card->meeting_type_name }}</p>
                                            @endif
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
                                                @if ($item->chairperson_name)
                                                    <p class="text-xs text-slate-700">Chair: {{ $item->chairperson_name }}</p>
                                                @endif
                                                <p class="text-xs text-slate-500">
                                                    @if ($item->meeting_type_name)
                                                        <span class="font-semibold text-[#AD0912]">{{ $item->meeting_type_name }}</span> &bull;
                                                    @endif
                                                    {{ $item->event_title }}
                                                </p>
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
            let ctx = canvas.getContext('2d');
            const CARD_LOGICAL_SIZE = 1080;
            const EXPORT_SIZE = 3840;
            const MAX_EXPORT_BYTES = 500 * 1024; // 500 KB max output size
            let speakerPhotoImg = null;
            const cpdLogoImg = new Image();
            cpdLogoImg.src = @json(asset('images/cpd-gurukul-logo.png'));
            let cpdLogoLoaded = false;
            cpdLogoImg.onload = () => {
                cpdLogoLoaded = true;
                renderInvitationCard();
            };

            const evonileLogoImg = new Image();
            evonileLogoImg.src = @json(asset('images/evonil_logo.png'));
            let evonileLogoLoaded = false;
            evonileLogoImg.onload = () => {
                evonileLogoLoaded = true;
                renderInvitationCard();
            };

            const roundTableImg = new Image();
            roundTableImg.src = @json(asset('images/rtm-round-table.png'));
            let roundTableLoaded = false;
            roundTableImg.onload = () => {
                roundTableLoaded = true;
                renderInvitationCard();
            };
            const meetingTypesCatalog = @json($meetingTypes);
            const meetingTypeSelect = document.getElementById('inv_meeting_type');
            const chairpersonFieldsWrap = document.getElementById('inv_chairperson_fields');

            let captionManuallyEdited = false;
            let eventTitleManuallyEdited = false;
            let lastSavedPath = null;

            const fields = {
                meetingType: meetingTypeSelect,
                eventTitle: document.getElementById('inv_event_title'),
                speakerName: document.getElementById('inv_speaker_name'),
                speakerDesignation: document.getElementById('inv_speaker_designation'),
                chairpersonName: document.getElementById('inv_chairperson_name'),
                chairpersonDesignation: document.getElementById('inv_chairperson_designation'),
                speakerTopic: document.getElementById('inv_speaker_topic'),
                venueName: document.getElementById('inv_venue_name'),
                venueAddress: document.getElementById('inv_venue_address'),
                eventDate: document.getElementById('inv_event_date'),
                eventTime: document.getElementById('inv_event_time'),
                recipientName: document.getElementById('inv_recipient_name'),
                captionText: document.getElementById('inv_caption_text'),
            };

            function getSelectedMeetingType() {
                const selectedId = meetingTypeSelect ? String(meetingTypeSelect.value) : '';
                const found = meetingTypesCatalog.find(t => String(t.id) === selectedId);
                if (found) return found;
                return {
                    id: null,
                    name: 'Round Table Meeting',
                    short_code: 'RTM',
                    hero_title: 'ROUND TABLE MEETING',
                    requires_chairperson: false,
                    show_round_table: true,
                };
            }

            function syncMeetingTypeUI(syncEventTitle = true) {
                const mt = getSelectedMeetingType();
                if (chairpersonFieldsWrap) {
                    const showChair = Boolean(mt.requires_chairperson);
                    chairpersonFieldsWrap.classList.toggle('hidden', !showChair);
                    chairpersonFieldsWrap.classList.toggle('grid', showChair);
                }
                if (syncEventTitle && !eventTitleManuallyEdited) {
                    fields.eventTitle.value = mt.name || '';
                }
                if (fields.eventTitle) {
                    fields.eventTitle.placeholder = mt.short_code
                        ? `e.g. ${mt.short_code} | ${mt.name}`
                        : `e.g. ${mt.name}`;
                }
            }

            function clearSpeakerPhoto() {
                const photoInput = document.getElementById('inv_speaker_photo');
                if (photoInput) photoInput.value = '';
                speakerPhotoImg = null;
                const clearBtn = document.getElementById('btn_clear_speaker_photo');
                if (clearBtn) clearBtn.classList.add('hidden');
                lastSavedPath = null;
                renderInvitationCard();
            }

            function buildAutoCaption() {
                const mt = getSelectedMeetingType();
                const recipient = fields.recipientName.value.trim();
                const greeting = recipient ? `Dear ${recipient},` : 'Dear Doctor,';
                const title = fields.eventTitle.value.trim() || mt.name || 'Round Table Meeting';
                const speaker = fields.speakerName.value.trim() || 'Distinguished Speaker';
                const desig = fields.speakerDesignation.value.trim().replace(/\n+/g, ', ');
                const chair = fields.chairpersonName ? fields.chairpersonName.value.trim() : '';
                const chairDesig = fields.chairpersonDesignation ? fields.chairpersonDesignation.value.trim().replace(/\n+/g, ', ') : '';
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
                if (mt.requires_chairperson && chair) {
                    lines.push(`👤 *Chairperson:* ${chair}${chairDesig ? ` (${chairDesig})` : ''}`);
                }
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

            function getWrappedLines(context, text, maxWidth, maxLines = 4) {
                const paragraphs = String(text || '').split(/\r?\n/);
                const lines = [];
                for (const para of paragraphs) {
                    const words = para.trim().split(/\s+/).filter(Boolean);
                    if (words.length === 0) continue;
                    let line = '';
                    for (let i = 0; i < words.length; i++) {
                        const testLine = line ? `${line} ${words[i]}` : words[i];
                        if (context.measureText(testLine).width > maxWidth && line) {
                            lines.push(line);
                            line = words[i];
                            if (lines.length >= maxLines) break;
                        } else {
                            line = testLine;
                        }
                    }
                    if (line && lines.length < maxLines) lines.push(line);
                    if (lines.length >= maxLines) break;
                }
                return lines;
            }

            function drawWrappedLines(context, lines, x, y, lineHeight) {
                lines.forEach((l, idx) => context.fillText(l, x, y + idx * lineHeight));
                return lines.length * lineHeight;
            }

            function drawTrackedText(context, text, x, y, spacing) {
                let cursorX = x;
                for (let i = 0; i < text.length; i++) {
                    const ch = text[i];
                    context.fillText(ch, cursorX, y);
                    cursorX += context.measureText(ch).width + (i < text.length - 1 ? spacing : 0);
                }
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

            function drawHeaderBranding(W) {
                const NAVY = '#0A125C';
                const rightEdge = W - 44;
                const centerY = 48;

                ctx.save();

                // Right Logo: Official Evonile application logo PNG
                let dividerX = rightEdge - 140;
                if (evonileLogoLoaded && evonileLogoImg.width > 0) {
                    const evonileH = 66;
                    const evonileW = Math.round(evonileH * (evonileLogoImg.width / evonileLogoImg.height));
                    const evonileX = rightEdge - evonileW;
                    const evonileY = Math.round(centerY - evonileH / 2);
                    ctx.drawImage(evonileLogoImg, evonileX, evonileY, evonileW, evonileH);
                    dividerX = evonileX - 18;
                } else {
                    ctx.textBaseline = 'middle';
                    ctx.textAlign = 'right';
                    ctx.fillStyle = NAVY;
                    ctx.font = '800 28px "Plus Jakarta Sans", "Montserrat", sans-serif';
                    ctx.fillText('Evonile', rightEdge, centerY - 6);
                    dividerX = rightEdge - 118;
                }

                // Thin vertical divider line
                ctx.strokeStyle = '#64748B';
                ctx.lineWidth = 1.6;
                ctx.beginPath();
                ctx.moveTo(dividerX, centerY - 26);
                ctx.lineTo(dividerX, centerY + 26);
                ctx.stroke();

                // Left Logo: Official CPD Gurukul PNG (with clean vector fallback while loading)
                if (cpdLogoLoaded && cpdLogoImg.width > 0) {
                    const logoH = 52;
                    const logoW = Math.round(logoH * (cpdLogoImg.width / cpdLogoImg.height));
                    const logoX = dividerX - 18 - logoW;
                    const logoY = Math.round(centerY - logoH / 2);
                    ctx.drawImage(cpdLogoImg, logoX, logoY, logoW, logoH);
                } else {
                    const cpdCenterX = dividerX - 68;
                    ctx.textAlign = 'center';
                    ctx.fillStyle = NAVY;
                    ctx.font = '800 31px "Montserrat", "Plus Jakarta Sans", sans-serif';
                    ctx.textBaseline = 'top';
                    ctx.fillText('CPD', cpdCenterX, 22);

                    const badgeW = 102;
                    const badgeH = 21;
                    const badgeX = cpdCenterX - badgeW / 2;
                    const badgeY = 53;
                    drawRoundedRect(badgeX, badgeY, badgeW, badgeH, 2);
                    ctx.fillStyle = NAVY;
                    ctx.fill();

                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = '800 13px "Montserrat", "Plus Jakarta Sans", sans-serif';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('GURUKUL', cpdCenterX, badgeY + badgeH / 2 + 0.5);
                }
                ctx.restore();
            }

            function splitLinesForStackedTitle(text) {
                const words = text.trim().toUpperCase().split(/\s+/).filter(Boolean);
                if (words.length <= 3) return words;
                const lines = [];
                const perLine = Math.ceil(words.length / 3);
                for (let i = 0; i < words.length; i += perLine) {
                    lines.push(words.slice(i, i + perLine).join(' '));
                }
                return lines.slice(0, 3);
            }

            function drawHeroTitle(W) {
                const CRIMSON = '#AD0912';
                const DIVIDER = '#6B141A';
                const mt = getSelectedMeetingType();
                const rawTitle = fields.eventTitle.value.trim();
                const matchesSelectedName = !rawTitle || rawTitle.toLowerCase() === (mt.name || '').toLowerCase();

                let badge = null;
                let stackedLines = null;
                let fullTitleText = null;

                if (rawTitle.includes('|')) {
                    const idx = rawTitle.indexOf('|');
                    const left = rawTitle.slice(0, idx).trim().toUpperCase();
                    const right = rawTitle.slice(idx + 1).trim();
                    badge = left || (mt.short_code ? mt.short_code.toUpperCase() : 'RTM');
                    stackedLines = right ? splitLinesForStackedTitle(right) : splitLinesForStackedTitle(mt.hero_title || mt.name || 'ROUND TABLE MEETING');
                } else if (matchesSelectedName) {
                    const heroHeadline = (mt.hero_title || mt.name || 'ROUND TABLE MEETING').trim();
                    if (mt.short_code) {
                        badge = mt.short_code.trim().toUpperCase();
                        stackedLines = splitLinesForStackedTitle(heroHeadline);
                    } else {
                        fullTitleText = heroHeadline;
                    }
                } else if (/^rtm\b/i.test(rawTitle)) {
                    badge = 'RTM';
                    const rest = rawTitle.replace(/^rtm[\s\-:|–—]*/i, '').trim();
                    stackedLines = rest ? splitLinesForStackedTitle(rest) : ['ROUND', 'TABLE', 'MEETING'];
                } else if (mt.short_code) {
                    badge = mt.short_code.trim().toUpperCase();
                    stackedLines = splitLinesForStackedTitle(rawTitle);
                } else {
                    fullTitleText = rawTitle;
                }

                ctx.save();
                if (badge && stackedLines) {
                    const maxTotalW = W - 140;
                    let badgeFontSize = badge.length <= 3 ? 196 : Math.max(96, Math.round(196 * (3 / badge.length)));
                    let stackFontSize = stackedLines.length <= 2 ? 78 : 63;

                    for (let attempt = 0; attempt < 12; attempt++) {
                        ctx.font = `900 ${badgeFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        const bW = ctx.measureText(badge).width;
                        ctx.font = `900 ${stackFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        const sW = Math.max(...stackedLines.map(l => ctx.measureText(l).width));
                        if (bW + 56 + sW <= maxTotalW) break;
                        badgeFontSize = Math.round(badgeFontSize * 0.92);
                        stackFontSize = Math.round(stackFontSize * 0.92);
                    }

                    ctx.font = `900 ${badgeFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const badgeW = ctx.measureText(badge).width;
                    ctx.font = `900 ${stackFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const stackW = Math.max(...stackedLines.map(l => ctx.measureText(l).width));

                    const gap = 28;
                    const totalW = badgeW + gap * 2 + stackW;
                    const startX = (W - totalW) / 2;
                    const heroCenterY = 194;

                    ctx.fillStyle = CRIMSON;
                    ctx.font = `900 ${badgeFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(badge, startX, heroCenterY + 6);

                    const lineX = startX + badgeW + gap;
                    const lineHalfH = 78;
                    ctx.strokeStyle = DIVIDER;
                    ctx.lineWidth = 3.5;
                    ctx.beginPath();
                    ctx.moveTo(lineX, heroCenterY - lineHalfH);
                    ctx.lineTo(lineX, heroCenterY + lineHalfH);
                    ctx.stroke();

                    const stackX = lineX + gap;
                    const lineH = Math.round(stackFontSize * 0.92);
                    const blockH = lineH * (stackedLines.length - 1);
                    const firstLineY = heroCenterY - blockH / 2 + 2;
                    ctx.fillStyle = CRIMSON;
                    ctx.font = `900 ${stackFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                    stackedLines.forEach((line, i) => {
                        ctx.fillText(line, stackX, firstLineY + i * lineH);
                    });
                } else {
                    const upperTitle = (fullTitleText || rawTitle || 'DEPARTMENTAL MEETING').toUpperCase();
                    let fontSize = 76;
                    let lines = [];
                    for (; fontSize >= 40; fontSize -= 4) {
                        ctx.font = `900 ${fontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        lines = getWrappedLines(ctx, upperTitle, W - 144, 3);
                        if (lines.length <= 2) break;
                    }
                    const lineH = Math.round(fontSize * 1.06);
                    const blockH = lineH * (lines.length - 1);
                    const startY = 194 - blockH / 2 + 4;
                    ctx.fillStyle = CRIMSON;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    lines.forEach((line, i) => {
                        ctx.fillText(line, W / 2, startY + i * lineH);
                    });
                }
                ctx.restore();
            }

            function drawCalendarIcon(x, y, size) {
                ctx.save();
                ctx.strokeStyle = '#FFFFFF';
                ctx.fillStyle = '#FFFFFF';
                ctx.lineWidth = 3.2;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                const padTop = size * 0.14;
                drawRoundedRect(x, y + padTop, size, size - padTop, 9);
                ctx.stroke();

                const hdrY = y + padTop + size * 0.23;
                ctx.beginPath();
                ctx.moveTo(x, hdrY);
                ctx.lineTo(x + size, hdrY);
                ctx.stroke();

                const r1 = x + size * 0.28;
                const r2 = x + size * 0.72;
                ctx.beginPath();
                ctx.moveTo(r1, y + 2);
                ctx.lineTo(r1, y + padTop + 5);
                ctx.moveTo(r2, y + 2);
                ctx.lineTo(r2, y + padTop + 5);
                ctx.stroke();

                const cols = [0.22, 0.41, 0.59, 0.78];
                const rows = [0.53, 0.70, 0.85];
                rows.forEach((ry) => {
                    cols.forEach((cx) => {
                        ctx.beginPath();
                        ctx.arc(x + size * cx, y + size * ry, 2.3, 0, Math.PI * 2);
                        ctx.fill();
                    });
                });
                ctx.restore();
            }

            function drawClockIcon(x, y, size) {
                ctx.save();
                ctx.strokeStyle = '#FFFFFF';
                ctx.fillStyle = '#FFFFFF';
                ctx.lineWidth = 3.4;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                const cx = x + size / 2;
                const cy = y + size / 2;
                const r = size * 0.46;

                ctx.beginPath();
                ctx.arc(cx, cy, r, 0, Math.PI * 2);
                ctx.stroke();

                [0, Math.PI / 2, Math.PI, (3 * Math.PI) / 2].forEach((ang) => {
                    ctx.beginPath();
                    ctx.moveTo(cx + Math.cos(ang) * (r - 6), cy + Math.sin(ang) * (r - 6));
                    ctx.lineTo(cx + Math.cos(ang) * (r - 2), cy + Math.sin(ang) * (r - 2));
                    ctx.stroke();
                });

                ctx.beginPath();
                ctx.moveTo(cx, cy - r * 0.46);
                ctx.lineTo(cx, cy);
                ctx.lineTo(cx + r * 0.42, cy);
                ctx.stroke();

                ctx.beginPath();
                ctx.arc(cx, cy, 3, 0, Math.PI * 2);
                ctx.fill();
                ctx.restore();
            }

            function drawVenuePinIcon(x, y, size) {
                ctx.save();
                ctx.strokeStyle = '#FFFFFF';
                ctx.lineWidth = 3.4;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                const cx = x + size / 2;
                const cy = y + size * 0.38;
                const r = size * 0.33;

                ctx.beginPath();
                ctx.arc(cx, cy, r, Math.PI * 0.85, Math.PI * 0.15, false);
                ctx.quadraticCurveTo(cx + r * 0.72, y + size * 0.72, cx, y + size * 0.96);
                ctx.quadraticCurveTo(cx - r * 0.72, y + size * 0.72, cx + Math.cos(Math.PI * 0.85) * r, cy + Math.sin(Math.PI * 0.85) * r);
                ctx.closePath();
                ctx.stroke();

                ctx.beginPath();
                ctx.arc(cx, cy, r * 0.40, 0, Math.PI * 2);
                ctx.stroke();
                ctx.restore();
            }

            function drawSpeakerIcon(x, y, size) {
                ctx.save();
                ctx.strokeStyle = '#AD0912';
                ctx.lineWidth = 3.0;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                const cx = x + size * 0.5;
                ctx.beginPath();
                ctx.arc(cx, y + size * 0.30, size * 0.22, 0, Math.PI * 2);
                ctx.stroke();

                ctx.beginPath();
                ctx.moveTo(x + size * 0.10, y + size * 0.94);
                ctx.bezierCurveTo(
                    x + size * 0.10, y + size * 0.60,
                    x + size * 0.90, y + size * 0.60,
                    x + size * 0.90, y + size * 0.94
                );
                ctx.closePath();
                ctx.stroke();
                ctx.restore();
            }

            function drawTopicClipboardIcon(x, y, size) {
                ctx.save();
                ctx.strokeStyle = '#AD0912';
                ctx.fillStyle = '#AD0912';
                ctx.lineWidth = 2.8;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                const w = size * 0.82;
                const h = size * 0.92;
                const bx = x + (size - w) / 2;
                const by = y + size * 0.08;

                drawRoundedRect(bx, by, w, h, 6);
                ctx.stroke();

                const clipW = w * 0.46;
                const clipH = size * 0.14;
                drawRoundedRect(x + (size - clipW) / 2, y, clipW, clipH, 3);
                ctx.fillStyle = '#FFFFFF';
                ctx.fill();
                ctx.stroke();

                ctx.fillStyle = '#AD0912';
                [0.40, 0.58, 0.76].forEach((ry) => {
                    const rowY = y + size * ry;
                    ctx.beginPath();
                    ctx.arc(bx + w * 0.24, rowY, 2.2, 0, Math.PI * 2);
                    ctx.fill();

                    ctx.beginPath();
                    ctx.moveTo(bx + w * 0.40, rowY);
                    ctx.lineTo(bx + w * 0.80, rowY);
                    ctx.stroke();
                });
                ctx.restore();
            }

            function drawCrimsonBanner(W) {
                const bannerY = 302;
                const bannerH = 144;
                ctx.save();
                ctx.fillStyle = '#AD0912';
                ctx.fillRect(0, bannerY, W, bannerH);

                ctx.strokeStyle = 'rgba(255, 255, 255, 0.72)';
                ctx.lineWidth = 2;
                [394, 720].forEach((dx) => {
                    ctx.beginPath();
                    ctx.moveTo(dx, bannerY + 24);
                    ctx.lineTo(dx, bannerY + bannerH - 24);
                    ctx.stroke();
                });

                const dateVal = fields.eventDate.value.trim() || '04 December 2026';
                const timeVal = fields.eventTime.value.trim() || '01:00 PM';
                const venueName = fields.venueName.value.trim() || 'Venue Name';
                const venueAddr = fields.venueAddress.value.trim();

                const drawBannerColumn = (colX, colW, iconFn, label, valueText, subText = '') => {
                    const iconSize = 54;
                    const iconX = colX;
                    const iconY = bannerY + (bannerH - iconSize) / 2;
                    iconFn(iconX, iconY, iconSize);

                    const textX = iconX + iconSize + 18;
                    const maxTextW = Math.max(120, colW - iconSize - 24);
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'top';

                    ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
                    ctx.font = '600 18px "Montserrat", "Plus Jakarta Sans", sans-serif';
                    drawTrackedText(ctx, label, textX, bannerY + 24, 1.5);

                    let valFontSize = 27;
                    let lines = [];
                    for (; valFontSize >= 20; valFontSize -= 2) {
                        ctx.font = `700 ${valFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        lines = getWrappedLines(ctx, valueText, maxTextW, 2);
                        if (lines.length <= 2 && lines.every(l => ctx.measureText(l).width <= maxTextW)) break;
                    }
                    const lineH = Math.round(valFontSize * 1.15);
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = `700 ${valFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const usedH = drawWrappedLines(ctx, lines, textX, bannerY + 51, lineH);

                    if (subText && lines.length === 1) {
                        ctx.fillStyle = 'rgba(255, 255, 255, 0.88)';
                        ctx.font = '500 17px "Plus Jakarta Sans", sans-serif';
                        const subLines = getWrappedLines(ctx, subText, maxTextW, 1);
                        drawWrappedLines(ctx, subLines, textX, bannerY + 51 + usedH + 3, 20);
                    }
                };

                drawBannerColumn(68, 314, drawCalendarIcon, 'DATE', dateVal);
                drawBannerColumn(428, 280, drawClockIcon, 'TIME', timeVal);
                drawBannerColumn(754, 284, drawVenuePinIcon, 'VENUE', venueName, venueAddr);
                ctx.restore();
            }

            function drawBottomPulseLine(W) {
                const y = 1012;
                ctx.save();
                ctx.strokeStyle = '#AD0912';
                ctx.lineWidth = 3.5;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.beginPath();
                ctx.moveTo(0, y);
                ctx.lineTo(906, y);
                ctx.lineTo(912, y - 9);
                ctx.lineTo(918, y);
                ctx.lineTo(926, y);
                ctx.lineTo(931, y + 12);
                ctx.lineTo(941, y - 36);
                ctx.lineTo(950, y + 26);
                ctx.lineTo(958, y);
                ctx.lineTo(963, y);
                ctx.lineTo(969, y - 10);
                ctx.lineTo(975, y);
                ctx.lineTo(W, y);
                ctx.stroke();
                ctx.restore();
            }

            function drawChairpersonIcon(x, y, size) {
                ctx.save();
                ctx.strokeStyle = '#AD0912';
                ctx.lineWidth = 3.0;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                const cx = x + size * 0.5;
                ctx.beginPath();
                ctx.arc(cx, y + size * 0.28, size * 0.20, 0, Math.PI * 2);
                ctx.stroke();

                ctx.beginPath();
                ctx.moveTo(x + size * 0.14, y + size * 0.90);
                ctx.bezierCurveTo(
                    x + size * 0.14, y + size * 0.56,
                    x + size * 0.86, y + size * 0.56,
                    x + size * 0.86, y + size * 0.90
                );
                ctx.stroke();

                ctx.beginPath();
                ctx.moveTo(x + size * 0.08, y + size * 0.94);
                ctx.lineTo(x + size * 0.92, y + size * 0.94);
                ctx.stroke();
                ctx.restore();
            }

            function drawTopicSection(leftX, topicStartY, maxTopicW, maxBottomY) {
                const CRIMSON = '#AD0912';
                ctx.save();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';

                drawTopicClipboardIcon(leftX, topicStartY, 34);
                ctx.fillStyle = CRIMSON;
                ctx.font = '700 23px "Montserrat", "Plus Jakarta Sans", sans-serif';
                drawTrackedText(ctx, 'TOPIC', leftX + 48, topicStartY + 6, 3.6);

                let topicCursorY = topicStartY + 56;
                const topicRaw = fields.speakerTopic.value.trim() || 'Beyond BP Control: Managing Resistant Hypertension & Renal Care';
                const colonIdx = topicRaw.indexOf(':');

                if (colonIdx > 0 && colonIdx < topicRaw.length - 1) {
                    const topicHead = topicRaw.slice(0, colonIdx + 1).trim();
                    const topicBody = topicRaw.slice(colonIdx + 1).trim();

                    let headSize = 33;
                    let headLines = [];
                    for (; headSize >= 24; headSize -= 2) {
                        ctx.font = `800 ${headSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        headLines = getWrappedLines(ctx, topicHead, maxTopicW, 2);
                        if (headLines.length <= 2) break;
                    }
                    ctx.fillStyle = CRIMSON;
                    ctx.font = `800 ${headSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const headUsedH = drawWrappedLines(ctx, headLines, leftX, topicCursorY, Math.round(headSize * 1.18));
                    topicCursorY += headUsedH + 4;

                    let bodySize = 27;
                    let bodyLines = [];
                    for (; bodySize >= 20; bodySize -= 2) {
                        ctx.font = `500 ${bodySize}px "Plus Jakarta Sans", "Montserrat", sans-serif`;
                        bodyLines = getWrappedLines(ctx, topicBody, maxTopicW, 3);
                        if (topicCursorY + bodyLines.length * Math.round(bodySize * 1.32) <= maxBottomY) break;
                    }
                    ctx.fillStyle = '#292524';
                    ctx.font = `500 ${bodySize}px "Plus Jakarta Sans", "Montserrat", sans-serif`;
                    drawWrappedLines(ctx, bodyLines, leftX, topicCursorY, Math.round(bodySize * 1.32));
                } else {
                    let topicSize = 30;
                    let topicLines = [];
                    for (; topicSize >= 21; topicSize -= 2) {
                        ctx.font = `700 ${topicSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        topicLines = getWrappedLines(ctx, topicRaw, maxTopicW, 4);
                        if (topicCursorY + topicLines.length * Math.round(topicSize * 1.25) <= maxBottomY) break;
                    }
                    ctx.fillStyle = CRIMSON;
                    ctx.font = `700 ${topicSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    drawWrappedLines(ctx, topicLines, leftX, topicCursorY, Math.round(topicSize * 1.25));
                }
                ctx.restore();
            }

            function drawSpeakerBlock(x, y, maxW, includePhoto, largePhotoSide = false) {
                const CRIMSON = '#AD0912';
                ctx.save();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';

                drawSpeakerIcon(x, y, 34);
                ctx.fillStyle = CRIMSON;
                ctx.font = '700 23px "Montserrat", "Plus Jakarta Sans", sans-serif';
                drawTrackedText(ctx, 'SPEAKER', x + 48, y + 7, 3.6);

                const contentY = y + 54;
                const speakerName = fields.speakerName.value.trim() || 'Speaker Name';
                const speakerDesig = fields.speakerDesignation.value.trim();

                let textX = x;
                let textMaxW = maxW;

                if (includePhoto && speakerPhotoImg && !largePhotoSide) {
                    const r = 44;
                    const photoCx = x + r;
                    const photoCy = contentY + r + 4;
                    ctx.save();
                    ctx.beginPath();
                    ctx.arc(photoCx, photoCy, r + 4, 0, Math.PI * 2);
                    ctx.strokeStyle = CRIMSON;
                    ctx.lineWidth = 3;
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.arc(photoCx, photoCy, r, 0, Math.PI * 2);
                    ctx.clip();
                    const scale = Math.max((r * 2) / speakerPhotoImg.width, (r * 2) / speakerPhotoImg.height);
                    const dw = speakerPhotoImg.width * scale;
                    const dh = speakerPhotoImg.height * scale;
                    ctx.drawImage(speakerPhotoImg, photoCx - dw / 2, photoCy - dh / 2, dw, dh);
                    ctx.restore();

                    textX = x + r * 2 + 18;
                    textMaxW = maxW - (r * 2 + 18);
                }

                let nameSize = maxW > 520 ? 52 : 46;
                let nameLines = [];
                for (; nameSize >= 30; nameSize -= 2) {
                    ctx.font = `800 ${nameSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    nameLines = getWrappedLines(ctx, speakerName, textMaxW, 2);
                    if (nameLines.length <= 2 && nameLines.every(l => ctx.measureText(l).width <= textMaxW)) break;
                }
                ctx.fillStyle = '#1C1917';
                ctx.font = `800 ${nameSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                const nameUsedH = drawWrappedLines(ctx, nameLines, textX, contentY, Math.round(nameSize * 1.12));

                let endY = contentY + nameUsedH;
                if (speakerDesig) {
                    ctx.fillStyle = '#292524';
                    ctx.font = '500 25px "Plus Jakarta Sans", "Montserrat", sans-serif';
                    const desigLines = getWrappedLines(ctx, speakerDesig, textMaxW, 3);
                    const desigUsedH = drawWrappedLines(ctx, desigLines, textX, endY + 8, 33);
                    endY += 8 + desigUsedH;
                }

                if (includePhoto && speakerPhotoImg && !largePhotoSide) {
                    endY = Math.max(endY, contentY + 92);
                }

                ctx.restore();
                return endY;
            }

            function renderInvitationCard(W = canvas.width, H = canvas.height, isExport = false) {
                const CRIMSON = '#AD0912';
                const leftX = 70;
                const mt = getSelectedMeetingType();
                const hasChairperson = Boolean(mt.requires_chairperson);
                const showRoundTable = Boolean(mt.show_round_table);

                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, W, H);

                const recipient = fields.recipientName.value.trim();
                if (recipient) {
                    ctx.save();
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'top';
                    ctx.fillStyle = CRIMSON;
                    ctx.font = '700 13px "Montserrat", "Plus Jakarta Sans", sans-serif';
                    drawTrackedText(ctx, 'CORDIAL INVITATION FOR', leftX, 28, 1.4);
                    ctx.fillStyle = '#0A125C';
                    ctx.font = '800 22px "Plus Jakarta Sans", "Montserrat", sans-serif';
                    const recLines = getWrappedLines(ctx, recipient, 480, 1);
                    drawWrappedLines(ctx, recLines, leftX, 47, 26);
                    ctx.restore();
                }

                drawHeaderBranding(W);
                drawHeroTitle(W);
                drawCrimsonBanner(W);

                if (hasChairperson) {
                    const colW = 435;
                    const rightColX = 568;
                    const speakerEndY = drawSpeakerBlock(leftX, 488, colW, true, false);

                    ctx.save();
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'top';
                    drawChairpersonIcon(rightColX, 488, 34);
                    ctx.fillStyle = CRIMSON;
                    ctx.font = '700 23px "Montserrat", "Plus Jakarta Sans", sans-serif';
                    drawTrackedText(ctx, 'CHAIRPERSON', rightColX + 48, 495, 3.4);

                    const chairName = (fields.chairpersonName ? fields.chairpersonName.value.trim() : '') || 'Chairperson Name';
                    const chairDesig = fields.chairpersonDesignation ? fields.chairpersonDesignation.value.trim() : '';

                    let chairSize = 44;
                    let chairLines = [];
                    for (; chairSize >= 30; chairSize -= 2) {
                        ctx.font = `800 ${chairSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        chairLines = getWrappedLines(ctx, chairName, colW, 2);
                        if (chairLines.length <= 2 && chairLines.every(l => ctx.measureText(l).width <= colW)) break;
                    }
                    ctx.fillStyle = '#1C1917';
                    ctx.font = `800 ${chairSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const chairNameUsedH = drawWrappedLines(ctx, chairLines, rightColX, 542, Math.round(chairSize * 1.12));

                    let chairEndY = 542 + chairNameUsedH;
                    if (chairDesig) {
                        ctx.fillStyle = '#292524';
                        ctx.font = '500 25px "Plus Jakarta Sans", "Montserrat", sans-serif';
                        const cDesigLines = getWrappedLines(ctx, chairDesig, colW, 3);
                        const cDesigH = drawWrappedLines(ctx, cDesigLines, rightColX, chairEndY + 8, 33);
                        chairEndY += 8 + cDesigH;
                    }

                    const rowMaxEnd = Math.max(speakerEndY, chairEndY, 680);
                    ctx.strokeStyle = '#E2E8F0';
                    ctx.lineWidth = 2;
                    ctx.beginPath();
                    ctx.moveTo(540, 492);
                    ctx.lineTo(540, Math.min(rowMaxEnd, 710));
                    ctx.stroke();

                    const dividerY = Math.min(Math.max(rowMaxEnd + 24, 704), 735);
                    ctx.beginPath();
                    ctx.moveTo(leftX, dividerY);
                    ctx.lineTo(W - 70, dividerY);
                    ctx.stroke();
                    ctx.restore();

                    if (showRoundTable && roundTableLoaded && roundTableImg.width > 0) {
                        const tableW = 300;
                        const tableH = Math.round(tableW * (roundTableImg.height / roundTableImg.width));
                        ctx.save();
                        ctx.globalCompositeOperation = 'multiply';
                        ctx.drawImage(roundTableImg, W - tableW - 55, dividerY + 18, tableW, tableH);
                        ctx.restore();
                        drawTopicSection(leftX, dividerY + 28, 600, 988);
                    } else {
                        drawTopicSection(leftX, dividerY + 28, W - 140, 988);
                    }
                } else if (showRoundTable) {
                    if (roundTableLoaded && roundTableImg.width > 0) {
                        const tableW = 508;
                        const tableH = Math.round(tableW * (roundTableImg.height / roundTableImg.width));
                        const tableX = W - tableW - 50;
                        const tableY = 486;
                        ctx.save();
                        ctx.globalCompositeOperation = 'multiply';
                        ctx.drawImage(roundTableImg, tableX, tableY, tableW, tableH);
                        ctx.restore();
                    }

                    const desigEndY = drawSpeakerBlock(leftX, 492, 445, true, false);
                    let topicStartY = Math.max(desigEndY + 46, 720);
                    topicStartY = Math.min(topicStartY, 765);
                    drawTopicSection(leftX, topicStartY, 468, 985);
                } else {
                    if (speakerPhotoImg) {
                        const photoR = 148;
                        const photoCx = W - 245;
                        const photoCy = 720;

                        ctx.save();
                        ctx.beginPath();
                        ctx.arc(photoCx, photoCy, photoR + 12, 0, Math.PI * 2);
                        ctx.strokeStyle = 'rgba(173, 9, 18, 0.22)';
                        ctx.lineWidth = 4;
                        ctx.stroke();

                        ctx.beginPath();
                        ctx.arc(photoCx, photoCy, photoR + 4, 0, Math.PI * 2);
                        ctx.strokeStyle = CRIMSON;
                        ctx.lineWidth = 5;
                        ctx.stroke();

                        ctx.beginPath();
                        ctx.arc(photoCx, photoCy, photoR, 0, Math.PI * 2);
                        ctx.clip();
                        const scale = Math.max((photoR * 2) / speakerPhotoImg.width, (photoR * 2) / speakerPhotoImg.height);
                        const dw = speakerPhotoImg.width * scale;
                        const dh = speakerPhotoImg.height * scale;
                        ctx.drawImage(speakerPhotoImg, photoCx - dw / 2, photoCy - dh / 2, dw, dh);
                        ctx.restore();

                        const desigEndY = drawSpeakerBlock(leftX, 496, 535, false, true);
                        let topicStartY = Math.max(desigEndY + 46, 725);
                        topicStartY = Math.min(topicStartY, 765);
                        drawTopicSection(leftX, topicStartY, 535, 985);
                    } else {
                        const desigEndY = drawSpeakerBlock(leftX, 500, W - 140, false, false);
                        const divY = Math.min(Math.max(desigEndY + 34, 695), 735);
                        ctx.save();
                        ctx.strokeStyle = '#E2E8F0';
                        ctx.lineWidth = 2;
                        ctx.beginPath();
                        ctx.moveTo(leftX, divY);
                        ctx.lineTo(W - 70, divY);
                        ctx.stroke();
                        ctx.restore();

                        drawTopicSection(leftX, divY + 34, W - 140, 985);
                    }
                }

                drawBottomPulseLine(W);

                if (!isExport && !captionManuallyEdited) {
                    fields.captionText.value = buildAutoCaption();
                }
            }

            function estimateDataUrlBytes(dataUrl) {
                const base64 = (dataUrl || '').split(',')[1] || '';
                const padding = base64.endsWith('==') ? 2 : (base64.endsWith('=') ? 1 : 0);
                return Math.floor((base64.length * 3) / 4) - padding;
            }

            function renderExportCanvas(size) {
                const exportCanvas = document.createElement('canvas');
                exportCanvas.width = size;
                exportCanvas.height = size;
                const exportCtx = exportCanvas.getContext('2d');
                const scale = size / CARD_LOGICAL_SIZE;
                exportCtx.imageSmoothingEnabled = true;
                exportCtx.imageSmoothingQuality = 'high';
                exportCtx.scale(scale, scale);

                const prevCtx = ctx;
                ctx = exportCtx;
                try {
                    renderInvitationCard(CARD_LOGICAL_SIZE, CARD_LOGICAL_SIZE, true);
                } finally {
                    ctx = prevCtx;
                }
                return exportCanvas;
            }

            function exportInvitationImage(targetSize = EXPORT_SIZE) {
                // Step 1: Try full 4K PNG first (use lossless PNG if it already fits within 500 KB)
                const sizes = [targetSize, 2880, 2160, 1620, 1080].filter((s, i, arr) => s <= targetSize && arr.indexOf(s) === i);

                for (let idx = 0; idx < sizes.length; idx++) {
                    const size = sizes[idx];
                    const exportCanvas = renderExportCanvas(size);

                    if (idx === 0) {
                        const pngUrl = exportCanvas.toDataURL('image/png');
                        const pngBytes = estimateDataUrlBytes(pngUrl);
                        if (pngBytes <= MAX_EXPORT_BYTES) {
                            return { dataUrl: pngUrl, ext: 'png', bytes: pngBytes, size };
                        }
                    }

                    // Binary search highest JPEG quality that stays <= 500 KB
                    let low = 0.50;
                    let high = 0.95;
                    let bestUrl = null;
                    let bestBytes = Infinity;

                    for (let attempt = 0; attempt < 8; attempt++) {
                        const mid = (low + high) / 2;
                        const jpgUrl = exportCanvas.toDataURL('image/jpeg', mid);
                        const bytes = estimateDataUrlBytes(jpgUrl);
                        if (bytes <= MAX_EXPORT_BYTES) {
                            bestUrl = jpgUrl;
                            bestBytes = bytes;
                            low = mid;
                        } else {
                            high = mid;
                        }
                    }

                    if (bestUrl) {
                        return { dataUrl: bestUrl, ext: 'jpg', bytes: bestBytes, size };
                    }
                }

                // Final fallback if even 1080p JPEG q=0.50 exceeds 500 KB
                const fallbackCanvas = renderExportCanvas(1080);
                const fallbackUrl = fallbackCanvas.toDataURL('image/jpeg', 0.45);
                return { dataUrl: fallbackUrl, ext: 'jpg', bytes: estimateDataUrlBytes(fallbackUrl), size: 1080 };
            }

            if (meetingTypeSelect) {
                meetingTypeSelect.addEventListener('change', () => {
                    lastSavedPath = null;
                    syncMeetingTypeUI(true);
                    renderInvitationCard();
                });
            }

            Object.values(fields).forEach(el => {
                if (!el || el === meetingTypeSelect) return;
                if (el === fields.captionText) {
                    el.addEventListener('input', () => { captionManuallyEdited = true; });
                } else {
                    el.addEventListener('input', () => {
                        if (el === fields.eventTitle) {
                            eventTitleManuallyEdited = el.value.trim().length > 0;
                        }
                        lastSavedPath = null;
                        renderInvitationCard();
                    });
                }
            });

            document.getElementById('inv_speaker_photo').addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                const clearBtn = document.getElementById('btn_clear_speaker_photo');
                if (!file) {
                    speakerPhotoImg = null;
                    if (clearBtn) clearBtn.classList.add('hidden');
                    renderInvitationCard();
                    return;
                }
                const reader = new FileReader();
                reader.onload = (ev) => {
                    const img = new Image();
                    img.onload = () => {
                        speakerPhotoImg = img;
                        if (clearBtn) clearBtn.classList.remove('hidden');
                        lastSavedPath = null;
                        renderInvitationCard();
                    };
                    img.src = ev.target.result;
                };
                reader.readAsDataURL(file);
            });

            async function persistInvitation(actionTaken, preRenderedDataUrl = null) {
                const msgEl = document.getElementById('inv_status_msg');
                const mt = getSelectedMeetingType();
                const payload = {
                    meeting_type_id: mt.id || null,
                    meeting_type_name: mt.name || null,
                    event_title: fields.eventTitle.value.trim() || mt.name || '',
                    speaker_name: fields.speakerName.value.trim(),
                    speaker_designation: fields.speakerDesignation.value.trim() || null,
                    speaker_topic: fields.speakerTopic.value.trim() || null,
                    chairperson_name: (mt.requires_chairperson && fields.chairpersonName) ? (fields.chairpersonName.value.trim() || null) : null,
                    chairperson_designation: (mt.requires_chairperson && fields.chairpersonDesignation) ? (fields.chairpersonDesignation.value.trim() || null) : null,
                    venue_name: fields.venueName.value.trim(),
                    venue_address: fields.venueAddress.value.trim() || null,
                    event_date: fields.eventDate.value.trim(),
                    event_time: fields.eventTime.value.trim(),
                    recipient_name: fields.recipientName.value.trim() || null,
                    caption_text: fields.captionText.value.trim(),
                    action_taken: actionTaken,
                    image_data: lastSavedPath ? null : (preRenderedDataUrl || exportInvitationImage().dataUrl),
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
                const exported = exportInvitationImage();
                const link = document.createElement('a');
                link.download = `invitation-4k-${Date.now()}.${exported.ext}`;
                link.href = exported.dataUrl;
                link.click();
                persistInvitation('Downloaded', exported.dataUrl);
            }

            function printInvitationImage() {
                const exported = exportInvitationImage();
                const printImg = document.getElementById('print-only-img');
                printImg.src = exported.dataUrl;
                persistInvitation('Printed', exported.dataUrl);
                setTimeout(() => window.print(), 150);
            }

            function saveInvitationOnly() {
                persistInvitation('Generated');
            }

            syncMeetingTypeUI(false);
            renderInvitationCard();
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(() => renderInvitationCard());
            }
        @endif
    </script>
@endpush