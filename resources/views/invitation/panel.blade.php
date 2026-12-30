@extends('layouts.app')

@section('title', 'Evonile — Invitation Workspace')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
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
                            class="lg:col-span-7 lg:sticky lg:top-24 studio-grid rounded-3xl border border-slate-200/90 p-5 sm:p-8 flex flex-col items-center justify-center gap-3 shadow-inner">
                            <div id="inv-card-meta-badge"
                                class="inline-flex items-center gap-2 rounded-full bg-white/95 border border-slate-200 shadow-xs px-3.5 py-1 text-[11px] font-bold text-[#1D1B5A]">
                                <span>Classic Crimson</span>
                                <span class="text-slate-300">•</span>
                                <span class="text-slate-600 font-mono">1080 × 1080 px</span>
                            </div>

                            <div id="inv-canvas-frame"
                                class="w-full max-w-[490px] bg-white rounded-2xl shadow-2xl shadow-[#1D1B5A]/15 overflow-hidden border border-slate-200 transition-all duration-200">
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
                        <div class="space-y-4">
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                                <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600">
                                    <span>Show</span>
                                    <select id="mycards-length"
                                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                        <option value="12" selected>12</option>
                                        <option value="24">24</option>
                                        <option value="48">48</option>
                                        <option value="-1">All</option>
                                    </select>
                                    <span>cards</span>
                                </label>
                                <input type="search" id="mycards-search" placeholder="Search ID, speaker, meeting type, venue..."
                                    class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                            </div>

                            <div id="mycards-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach ($myCards as $card)
                                    <div class="mycards-item bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col"
                                        data-search="{{ strtolower(trim($card->formatted_invitation_id.' '.$card->speaker_name.' '.($card->meeting_type_name ?? '').' '.$card->venue_name.' '.$card->event_date)) }}">
                                        <div class="aspect-square bg-white border-b border-slate-100 overflow-hidden">
                                            <img src="{{ route('invitation.my-image', $card) }}" alt="{{ $card->event_title }}"
                                                loading="eager" decoding="async"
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
                                <div id="mycards-empty" class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500 hidden">
                                    No matching invitation cards found.
                                </div>
                            </div>

                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                                <p id="mycards-info" class="font-medium">Showing 0 of 0 items</p>
                                <div id="mycards-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                            </div>
                        </div>
                    @endif

                @else
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600">
                                <span>Show</span>
                                <select id="hist-dt-length"
                                    class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-800 focus:border-[#EC008C] outline-none">
                                    <option value="10" selected>10</option>
                                    <option value="25">25</option>
                                    <option value="50">50</option>
                                    <option value="-1">All</option>
                                </select>
                                <span>entries</span>
                            </label>
                            <input type="search" id="hist-dt-search" placeholder="Search speaker, venue, event..."
                                class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs sm:text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#EC008C] focus:ring-2 focus:ring-[#EC008C]/20 outline-none">
                        </div>
                        <div class="overflow-x-auto">
                            <table id="hist-datatable" class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 select-none">
                                    <tr>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="id">
                                            <span class="inline-flex items-center gap-1">ID <span class="dt-sort-ind text-slate-400" data-col="id">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="speaker">
                                            <span class="inline-flex items-center gap-1">Event &amp; Speaker <span class="dt-sort-ind text-slate-400" data-col="speaker">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="venue">
                                            <span class="inline-flex items-center gap-1">Venue &amp; Schedule <span class="dt-sort-ind text-slate-400" data-col="venue">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="action">
                                            <span class="inline-flex items-center gap-1">Action <span class="dt-sort-ind text-slate-400" data-col="action">&#8597;</span></span>
                                        </th>
                                        <th class="px-4 py-3 text-left cursor-pointer hover:text-[#1D1B5A]" data-sort="timestamp">
                                            <span class="inline-flex items-center gap-1">Created <span class="dt-sort-ind text-slate-400" data-col="timestamp">&#8597;</span></span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody id="hist-dt-body" class="divide-y divide-slate-100">
                                    @foreach ($myInvitations as $item)
                                        <tr class="dt-row hover:bg-slate-50/70"
                                            data-id="{{ $item->id }}"
                                            data-speaker="{{ strtolower($item->speaker_name) }}"
                                            data-venue="{{ strtolower($item->venue_name) }}"
                                            data-action="{{ strtolower($item->action_taken) }}"
                                            data-timestamp="{{ $item->created_at?->timestamp ?? 0 }}"
                                            data-search="{{ strtolower(trim($item->formatted_invitation_id.' '.$item->speaker_name.' '.($item->chairperson_name ?? '').' '.($item->meeting_type_name ?? '').' '.$item->event_title.' '.$item->venue_name.' '.$item->event_date.' '.$item->action_taken)) }}">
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
                                    @endforeach
                                    <tr id="hist-dt-empty" class="{{ $myInvitations->isEmpty() ? '' : 'hidden' }}">
                                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">No invitation history yet.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="px-4 py-3 bg-slate-50/70 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                            <p id="hist-dt-info" class="font-medium">Showing 0 of 0 entries</p>
                            <div id="hist-dt-pagination" class="flex flex-wrap items-center gap-1.5"></div>
                        </div>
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

        @if ($activeTab === 'cards')
            window.initEvonileGallery({
                gridId: 'mycards-grid',
                itemSelector: '.mycards-item',
                emptyId: 'mycards-empty',
                infoId: 'mycards-info',
                paginationId: 'mycards-pagination',
                searchId: 'mycards-search',
                lengthId: 'mycards-length',
            });
        @endif

        @if ($activeTab === 'history')
            window.initEvonileDataTable({
                tbodyId: 'hist-dt-body',
                emptyId: 'hist-dt-empty',
                infoId: 'hist-dt-info',
                paginationId: 'hist-dt-pagination',
                searchId: 'hist-dt-search',
                lengthId: 'hist-dt-length',
                numericCols: ['id', 'timestamp'],
                defaultSortCol: 'timestamp',
                defaultSortDir: 'desc',
            });
        @endif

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
            let evonileWhiteCanvas = null;
            evonileLogoImg.onload = () => {
                evonileLogoLoaded = true;
                try {
                    const oc = document.createElement('canvas');
                    oc.width = evonileLogoImg.width;
                    oc.height = evonileLogoImg.height;
                    const octx = oc.getContext('2d');
                    octx.drawImage(evonileLogoImg, 0, 0);
                    const imgData = octx.getImageData(0, 0, oc.width, oc.height);
                    const d = imgData.data;
                    for (let i = 0; i < d.length; i += 4) {
                        const a = d[i + 3];
                        if (a < 20) continue;
                        const r = d[i], g = d[i + 1], b = d[i + 2];
                        // Preserve bright red/pink/magenta dots; turn dark navy/black text crisp white
                        const isWarmAccent = r > 150 && r > g + 40;
                        if (!isWarmAccent && r < 140 && g < 140 && b < 170) {
                            d[i] = 255;
                            d[i + 1] = 255;
                            d[i + 2] = 255;
                        }
                    }
                    octx.putImageData(imgData, 0, 0);
                    evonileWhiteCanvas = oc;
                } catch (e) {
                    evonileWhiteCanvas = null;
                }
                renderInvitationCard();
            };

            const roundTableImg = new Image();
            roundTableImg.src = @json(asset('images/rtm-round-table.png'));
            let roundTableLoaded = false;
            roundTableImg.onload = () => {
                roundTableLoaded = true;
                renderInvitationCard();
            };

            const cpdLogoWhiteCanvasRef = { el: null };
            const origCpdOnload = cpdLogoImg.onload;
            cpdLogoImg.onload = () => {
                try {
                    const oc = document.createElement('canvas');
                    oc.width = cpdLogoImg.width;
                    oc.height = cpdLogoImg.height;
                    const octx = oc.getContext('2d');
                    octx.drawImage(cpdLogoImg, 0, 0);
                    octx.globalCompositeOperation = 'source-in';
                    octx.fillStyle = '#FFFFFF';
                    octx.fillRect(0, 0, oc.width, oc.height);
                    cpdLogoWhiteCanvasRef.el = oc;
                } catch (e) {
                    cpdLogoWhiteCanvasRef.el = null;
                }
                if (origCpdOnload) origCpdOnload();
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
                    background_template: 'classic_crimson',
                    card_size: 'square',
                    card_width: 1080,
                    card_height: 1080,
                };
            }

            function getCardDimensions() {
                const mt = getSelectedMeetingType();
                const w = Math.max(400, Math.min(5000, parseInt(mt.card_width, 10) || 1080));
                const h = Math.max(400, Math.min(5000, parseInt(mt.card_height, 10) || 1080));
                return { width: w, height: h };
            }

            function syncCanvasPreviewSize() {
                const { width, height } = getCardDimensions();
                const mt = getSelectedMeetingType();
                if (canvas.width !== width || canvas.height !== height) {
                    canvas.width = width;
                    canvas.height = height;
                }

                const frame = document.getElementById('inv-canvas-frame');
                if (frame) {
                    const ratio = width / height;
                    frame.classList.remove('max-w-[420px]', 'max-w-[490px]', 'max-w-[660px]');
                    if (ratio > 1.15) {
                        frame.classList.add('max-w-[660px]');
                    } else if (ratio < 0.85) {
                        frame.classList.add('max-w-[420px]');
                    } else {
                        frame.classList.add('max-w-[490px]');
                    }
                }

                const badge = document.getElementById('inv-card-meta-badge');
                if (badge) {
                    const tplLabels = {
                        classic_crimson: 'Classic Crimson',
                        midnight_wave: 'Midnight Wave',
                        minimal_navy_arc: 'Minimal Navy Arc',
                        dcm_sky_pulse: 'DCM Sky Pulse',
                    };
                    const tplLabel = tplLabels[mt.background_template] || 'Classic Crimson';
                    const sizeLabels = {
                        square: 'Square',
                        portrait_4_5: 'Portrait 4:5',
                        a4_portrait: 'A4 Portrait',
                        a4_landscape: 'A4 Landscape',
                        a3_portrait: 'A3 Portrait',
                        a3_landscape: 'A3 Landscape',
                        custom: 'Custom',
                    };
                    const sizeLabel = sizeLabels[mt.card_size] || 'Custom';
                    badge.innerHTML = `<span>${tplLabel}</span><span class="text-slate-300">•</span><span class="text-[#EC008C]">${sizeLabel}</span><span class="text-slate-300">•</span><span class="text-slate-600 font-mono">${width} × ${height} px</span>`;
                }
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
                syncCanvasPreviewSize();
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
                const centerY = 46;

                ctx.save();

                // Right Logo: Official Evonile application logo PNG
                let evLeftX = rightEdge - 140;
                if (evonileLogoLoaded && evonileLogoImg.width > 0) {
                    const evonileH = 56;
                    const evonileW = Math.round(evonileH * (evonileLogoImg.width / evonileLogoImg.height));
                    evLeftX = rightEdge - evonileW;
                    const evonileY = Math.round(centerY - evonileH / 2);
                    ctx.drawImage(evonileLogoImg, evLeftX, evonileY, evonileW, evonileH);
                } else {
                    ctx.textBaseline = 'middle';
                    ctx.textAlign = 'right';
                    ctx.fillStyle = NAVY;
                    ctx.font = '800 28px "Plus Jakarta Sans", "Montserrat", sans-serif';
                    ctx.fillText('Evonile', rightEdge, centerY - 2);
                    evLeftX = rightEdge - 118;
                }

                // Left Logo: Official CPD Gurukul PNG (no heavy divider line between logos)
                if (cpdLogoLoaded && cpdLogoImg.width > 0) {
                    const logoH = 44;
                    const logoW = Math.round(logoH * (cpdLogoImg.width / cpdLogoImg.height));
                    const logoX = evLeftX - 24 - logoW;
                    const logoY = Math.round(centerY - logoH / 2);
                    ctx.drawImage(cpdLogoImg, logoX, logoY, logoW, logoH);
                } else {
                    const cpdCenterX = evLeftX - 72;
                    ctx.textAlign = 'center';
                    ctx.fillStyle = NAVY;
                    ctx.font = '800 30px "Montserrat", "Plus Jakarta Sans", sans-serif';
                    ctx.textBaseline = 'top';
                    ctx.fillText('CPD', cpdCenterX, 22);

                    const badgeW = 96;
                    const badgeH = 19;
                    const badgeX = cpdCenterX - badgeW / 2;
                    const badgeY = 52;
                    drawRoundedRect(badgeX, badgeY, badgeW, badgeH, 2);
                    ctx.fillStyle = NAVY;
                    ctx.fill();

                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = '800 12px "Montserrat", "Plus Jakarta Sans", sans-serif';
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
                    const maxTotalW = W - 110;
                    let badgeFontSize = badge.length <= 3 ? 228 : Math.max(108, Math.round(228 * (3 / badge.length)));
                    let stackFontSize = stackedLines.length <= 2 ? 84 : 70;

                    for (let attempt = 0; attempt < 12; attempt++) {
                        ctx.font = `900 ${badgeFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        const bW = ctx.measureText(badge).width;
                        ctx.font = `900 ${stackFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        const sW = Math.max(...stackedLines.map(l => ctx.measureText(l).width));
                        if (bW + 52 + sW <= maxTotalW) break;
                        badgeFontSize = Math.round(badgeFontSize * 0.92);
                        stackFontSize = Math.round(stackFontSize * 0.92);
                    }

                    ctx.font = `900 ${badgeFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const badgeW = ctx.measureText(badge).width;
                    ctx.font = `900 ${stackFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const stackW = Math.max(...stackedLines.map(l => ctx.measureText(l).width));

                    const gap = 24;
                    const totalW = badgeW + gap * 2 + stackW;
                    const startX = (W - totalW) / 2;
                    const heroCenterY = 198;

                    ctx.fillStyle = CRIMSON;
                    ctx.font = `900 ${badgeFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(badge, startX, heroCenterY + 6);

                    const lineX = startX + badgeW + gap;
                    const lineHalfH = 88;
                    ctx.strokeStyle = CRIMSON;
                    ctx.lineWidth = 3.2;
                    ctx.beginPath();
                    ctx.moveTo(lineX, heroCenterY - lineHalfH);
                    ctx.lineTo(lineX, heroCenterY + lineHalfH);
                    ctx.stroke();

                    const stackX = lineX + gap;
                    const lineH = Math.round(stackFontSize * 0.90);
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
                // Solid crimson speaker-at-podium icon matching RTM PDF
                ctx.save();
                ctx.fillStyle = '#AD0912';
                const cx = x + size * 0.5;
                // Head
                ctx.beginPath();
                ctx.arc(cx, y + size * 0.20, size * 0.16, 0, Math.PI * 2);
                ctx.fill();
                // Shoulders behind podium
                ctx.beginPath();
                ctx.moveTo(x + size * 0.22, y + size * 0.56);
                ctx.bezierCurveTo(
                    x + size * 0.22, y + size * 0.36,
                    x + size * 0.78, y + size * 0.36,
                    x + size * 0.78, y + size * 0.56
                );
                ctx.closePath();
                ctx.fill();
                // Podium top bar
                drawRoundedRect(x + size * 0.08, y + size * 0.56, size * 0.84, size * 0.11, 3);
                ctx.fill();
                // Podium stand body
                ctx.beginPath();
                ctx.moveTo(x + size * 0.18, y + size * 0.69);
                ctx.lineTo(x + size * 0.82, y + size * 0.69);
                ctx.lineTo(x + size * 0.74, y + size * 0.96);
                ctx.lineTo(x + size * 0.26, y + size * 0.96);
                ctx.closePath();
                ctx.fill();
                ctx.restore();
            }

            function drawTopicClipboardIcon(x, y, size) {
                // Bold crimson topic card + lines + lightbulb badge matching RTM PDF
                ctx.save();
                ctx.strokeStyle = '#AD0912';
                ctx.fillStyle = '#AD0912';
                ctx.lineWidth = 3.8;
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                const w = size * 0.88;
                const h = size * 0.68;
                const bx = x + 2;
                const by = y + size * 0.12;
                drawRoundedRect(bx, by, w, h, 6);
                ctx.stroke();

                // Horizontal lines inside card
                [0.32, 0.52, 0.72].forEach((ry, i) => {
                    const rowY = by + h * ry;
                    ctx.beginPath();
                    ctx.moveTo(bx + w * 0.16, rowY);
                    ctx.lineTo(bx + w * (i === 2 ? 0.58 : 0.78), rowY);
                    ctx.stroke();
                });

                // Small solid crimson lightbulb dot at bottom-right
                const lx = bx + w * 0.86;
                const ly = by + h * 0.86;
                ctx.fillStyle = '#FFFFFF';
                ctx.beginPath();
                ctx.arc(lx, ly, size * 0.19, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = '#AD0912';
                ctx.beginPath();
                ctx.arc(lx, ly - size * 0.02, size * 0.12, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillRect(lx - size * 0.06, ly + size * 0.08, size * 0.12, size * 0.07);
                ctx.restore();
            }

            function drawCrimsonBanner(W) {
                const bannerY = 312;
                const bannerH = 148;
                ctx.save();
                ctx.fillStyle = '#AD0912';
                ctx.fillRect(0, bannerY, W, bannerH);

                // Full-height white divider lines matching PDF
                ctx.strokeStyle = 'rgba(255, 255, 255, 0.90)';
                ctx.lineWidth = 2.5;
                [360, 720].forEach((dx) => {
                    ctx.beginPath();
                    ctx.moveTo(dx, bannerY);
                    ctx.lineTo(dx, bannerY + bannerH);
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

                    ctx.fillStyle = 'rgba(255, 255, 255, 0.95)';
                    ctx.font = '600 20px "Montserrat", "Plus Jakarta Sans", sans-serif';
                    drawTrackedText(ctx, label, textX, bannerY + 22, 1.5);

                    let valFontSize = 29;
                    let lines = [];
                    for (; valFontSize >= 21; valFontSize -= 2) {
                        ctx.font = `800 ${valFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        lines = getWrappedLines(ctx, valueText, maxTextW, 2);
                        if (lines.length <= 2 && lines.every(l => ctx.measureText(l).width <= maxTextW)) break;
                    }
                    const lineH = Math.round(valFontSize * 1.12);
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = `800 ${valFontSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const usedH = drawWrappedLines(ctx, lines, textX, bannerY + 52, lineH);

                    if (subText && lines.length === 1) {
                        ctx.fillStyle = 'rgba(255, 255, 255, 0.92)';
                        ctx.font = '600 18px "Plus Jakarta Sans", sans-serif';
                        const subLines = getWrappedLines(ctx, subText, maxTextW, 1);
                        drawWrappedLines(ctx, subLines, textX, bannerY + 52 + usedH + 3, 21);
                    }
                };

                drawBannerColumn(46, 300, drawCalendarIcon, 'DATE', dateVal);
                drawBannerColumn(402, 298, drawClockIcon, 'TIME', timeVal);
                drawBannerColumn(756, 298, drawVenuePinIcon, 'VENUE', venueName, venueAddr);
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

                drawTopicClipboardIcon(leftX, topicStartY, 56);
                ctx.fillStyle = CRIMSON;
                ctx.font = '900 32px "Montserrat", "Plus Jakarta Sans", sans-serif';
                drawTrackedText(ctx, 'TOPIC', leftX + 74, topicStartY + 12, 5.2);

                let topicCursorY = topicStartY + 76;
                const topicRaw = fields.speakerTopic.value.trim() || 'Beyond BP Control: Managing Resistant Hypertension and Preserving Renal Function';
                const colonIdx = topicRaw.indexOf(':');

                if (colonIdx > 0 && colonIdx < topicRaw.length - 1) {
                    const topicHead = topicRaw.slice(0, colonIdx + 1).trim();
                    const topicBody = topicRaw.slice(colonIdx + 1).trim();

                    let headSize = 48;
                    let headLines = [];
                    for (; headSize >= 28; headSize -= 2) {
                        ctx.font = `900 ${headSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        headLines = getWrappedLines(ctx, topicHead, maxTopicW, 2);
                        if (headLines.length <= 2) break;
                    }
                    ctx.fillStyle = CRIMSON;
                    ctx.font = `900 ${headSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const headUsedH = drawWrappedLines(ctx, headLines, leftX, topicCursorY, Math.round(headSize * 1.12));
                    topicCursorY += headUsedH + 10;

                    let bodySize = 31;
                    let bodyLines = [];
                    for (; bodySize >= 22; bodySize -= 2) {
                        ctx.font = `500 ${bodySize}px "Plus Jakarta Sans", "Montserrat", sans-serif`;
                        bodyLines = getWrappedLines(ctx, topicBody, maxTopicW, 3);
                        if (topicCursorY + bodyLines.length * Math.round(bodySize * 1.28) <= maxBottomY) break;
                    }
                    ctx.fillStyle = '#111827';
                    ctx.font = `500 ${bodySize}px "Plus Jakarta Sans", "Montserrat", sans-serif`;
                    drawWrappedLines(ctx, bodyLines, leftX, topicCursorY, Math.round(bodySize * 1.28));
                } else {
                    let topicSize = 38;
                    let topicLines = [];
                    for (; topicSize >= 24; topicSize -= 2) {
                        ctx.font = `800 ${topicSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        topicLines = getWrappedLines(ctx, topicRaw, maxTopicW, 4);
                        if (topicCursorY + topicLines.length * Math.round(topicSize * 1.22) <= maxBottomY) break;
                    }
                    ctx.fillStyle = CRIMSON;
                    ctx.font = `800 ${topicSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    drawWrappedLines(ctx, topicLines, leftX, topicCursorY, Math.round(topicSize * 1.22));
                }
                ctx.restore();
            }

            function drawSpeakerBlock(x, y, maxW, includePhoto, largePhotoSide = false) {
                const CRIMSON = '#AD0912';
                ctx.save();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';

                drawSpeakerIcon(x, y - 8, 56);
                ctx.fillStyle = CRIMSON;
                ctx.font = '900 32px "Montserrat", "Plus Jakarta Sans", sans-serif';
                drawTrackedText(ctx, 'SPEAKER', x + 74, y + 14, 5.2);

                const contentY = y + 72;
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

            const LEGAL_FOOTER_LINES = [
                'Marketed By: Evonile Pharma Limited, Godown 14, Port-5, Building E-3, Ground Floor, House No. 693, Bhumi World Industrial Park,',
                'Mumbai-Nashik Highway (NH3), Pimplas, Bhiwandi, Thane Zone-2, Maharashtra - 421302, India. Note: For further information & complete',
                'prescribing information, please visit: https://evonilepharma.com',
                'For the use only of a registered medical practitioner, or a hospital, or a laboratory. | India BSS dated 13 October 2026 | Image for representation only.',
            ];

            function parseDateParts(rawDate) {
                const text = String(rawDate || '').trim();
                if (!text) return { day: '26', monthYear: ['NOVEMBER', '2026'] };
                const m = text.match(/^(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})$/);
                if (m) {
                    return { day: m[1].padStart(2, '0'), monthYear: [m[2].toUpperCase(), m[3]] };
                }
                const parts = text.split(/\s+/);
                if (parts.length >= 2 && /^\d{1,2}$/.test(parts[0])) {
                    return {
                        day: parts[0].padStart(2, '0'),
                        monthYear: parts.slice(1).map(p => p.toUpperCase()).slice(0, 2),
                    };
                }
                return { day: '', monthYear: [text.toUpperCase()] };
            }

            function drawCircularAvatar(cx, cy, r, ringColor, bgColor, photoImg, strokeWidth = 5) {
                ctx.save();
                // Outer filled circle
                ctx.beginPath();
                ctx.arc(cx, cy, r, 0, Math.PI * 2);
                ctx.fillStyle = bgColor;
                ctx.fill();

                if (photoImg) {
                    ctx.beginPath();
                    ctx.arc(cx, cy, r - strokeWidth, 0, Math.PI * 2);
                    ctx.clip();
                    const scale = Math.max(((r - strokeWidth) * 2) / photoImg.width, ((r - strokeWidth) * 2) / photoImg.height);
                    const dw = photoImg.width * scale;
                    const dh = photoImg.height * scale;
                    ctx.drawImage(photoImg, cx - dw / 2, cy - dh / 2, dw, dh);
                } else {
                    // Clean user silhouette icon inside circle
                    ctx.beginPath();
                    ctx.arc(cx, cy, r - 2, 0, Math.PI * 2);
                    ctx.clip();
                    ctx.strokeStyle = ringColor;
                    ctx.lineWidth = Math.max(4, Math.round(r * 0.13));
                    ctx.lineCap = 'round';
                    ctx.beginPath();
                    ctx.arc(cx, cy - r * 0.16, r * 0.30, 0, Math.PI * 2);
                    ctx.stroke();

                    ctx.beginPath();
                    ctx.arc(cx, cy + r * 0.88, r * 0.68, Math.PI * 1.18, Math.PI * 1.82);
                    ctx.stroke();
                }

                // Crisp ring outline
                ctx.restore();
                ctx.save();
                ctx.beginPath();
                ctx.arc(cx, cy, r - strokeWidth / 2, 0, Math.PI * 2);
                ctx.strokeStyle = ringColor;
                ctx.lineWidth = strokeWidth;
                ctx.stroke();
                ctx.restore();
            }

            function drawLegalFooter(W, H, textColor, dividerColor = null) {
                const startX = 64;
                const baseY = H - 82;
                ctx.save();
                if (dividerColor) {
                    ctx.strokeStyle = dividerColor;
                    ctx.lineWidth = 1.5;
                    ctx.beginPath();
                    ctx.moveTo(startX, baseY - 16);
                    ctx.lineTo(W - startX, baseY - 16);
                    ctx.stroke();
                }
                ctx.fillStyle = textColor;
                ctx.font = '500 11.5px "Plus Jakarta Sans", sans-serif';
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';
                LEGAL_FOOTER_LINES.forEach((line, idx) => {
                    const y = baseY + idx * (idx === 2 ? 17 : 15);
                    ctx.fillText(line, startX, y, W - startX * 2);
                });
                ctx.restore();
            }

            function drawClassicCrimsonCard(W, H, mt) {
                const CRIMSON = '#AD0912';
                const leftX = 70;
                const hasChairperson = Boolean(mt.requires_chairperson);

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
                    const speakerEndY = drawSpeakerBlock(leftX, 496, colW, true, false);

                    ctx.save();
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'top';
                    drawChairpersonIcon(rightColX, 496, 34);
                    ctx.fillStyle = CRIMSON;
                    ctx.font = '700 23px "Montserrat", "Plus Jakarta Sans", sans-serif';
                    drawTrackedText(ctx, 'CHAIRPERSON', rightColX + 48, 503, 3.4);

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
                    const chairNameUsedH = drawWrappedLines(ctx, chairLines, rightColX, 550, Math.round(chairSize * 1.12));

                    let chairEndY = 550 + chairNameUsedH;
                    if (chairDesig) {
                        ctx.fillStyle = '#292524';
                        ctx.font = '500 25px "Plus Jakarta Sans", "Montserrat", sans-serif';
                        const cDesigLines = getWrappedLines(ctx, chairDesig, colW, 3);
                        const cDesigH = drawWrappedLines(ctx, cDesigLines, rightColX, chairEndY + 8, 33);
                        chairEndY += 8 + cDesigH;
                    }

                    const rowMaxEnd = Math.max(speakerEndY, chairEndY, 690);
                    ctx.strokeStyle = '#E2E8F0';
                    ctx.lineWidth = 2;
                    ctx.beginPath();
                    ctx.moveTo(540, 500);
                    ctx.lineTo(540, Math.min(rowMaxEnd, 720));
                    ctx.stroke();

                    const dividerY = Math.min(Math.max(rowMaxEnd + 28, 712), 748);
                    ctx.beginPath();
                    ctx.moveTo(leftX, dividerY);
                    ctx.lineTo(W - 70, dividerY);
                    ctx.stroke();
                    ctx.restore();

                    drawTopicSection(leftX, dividerY + 30, W - 140, 988);
                } else if (speakerPhotoImg) {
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
                    if (roundTableLoaded && roundTableImg.width > 0) {
                        const tableW = 478;
                        const tableH = Math.round(tableW * (roundTableImg.height / roundTableImg.width));
                        const tableX = W - tableW - 36;
                        const tableY = 508;
                        ctx.save();
                        ctx.globalCompositeOperation = 'multiply';
                        ctx.drawImage(roundTableImg, tableX, tableY, tableW, tableH);
                        ctx.restore();
                    }

                    const desigEndY = drawSpeakerBlock(leftX, 504, 495, true, false);
                    const topicStartY = Math.min(Math.max(desigEndY + 38, 725), 760);
                    drawTopicSection(leftX, topicStartY, 535, 985);
                }

                drawBottomPulseLine(W);
            }

            function drawMidnightWaveBackground(W, H) {
                // High-contrast royal-blue base matching PDF #1 exactly
                const bgGrad = ctx.createLinearGradient(0, 0, W * 0.85, H);
                bgGrad.addColorStop(0, '#070E63');
                bgGrad.addColorStop(0.26, '#0E1C96');
                bgGrad.addColorStop(0.54, '#1328C4');
                bgGrad.addColorStop(0.78, '#0A147D');
                bgGrad.addColorStop(1, '#050952');
                ctx.fillStyle = bgGrad;
                ctx.fillRect(0, 0, W, H);

                ctx.save();
                // Upper violet-blue aura behind the vertical wave
                const glowTop = ctx.createRadialGradient(W * 0.50, H * 0.14, W * 0.02, W * 0.50, H * 0.14, W * 0.56);
                glowTop.addColorStop(0, 'rgba(139, 92, 246, 0.42)');
                glowTop.addColorStop(0.5, 'rgba(59, 130, 246, 0.18)');
                glowTop.addColorStop(1, 'rgba(0, 0, 0, 0)');
                ctx.fillStyle = glowTop;
                ctx.fillRect(0, 0, W, H);

                // Central neon-magenta glow where the waves intersect
                const glowMid = ctx.createRadialGradient(W * 0.56, H * 0.50, W * 0.02, W * 0.56, H * 0.50, W * 0.50);
                glowMid.addColorStop(0, 'rgba(236, 0, 140, 0.52)');
                glowMid.addColorStop(0.45, 'rgba(168, 85, 247, 0.20)');
                glowMid.addColorStop(1, 'rgba(0, 0, 0, 0)');
                ctx.fillStyle = glowMid;
                ctx.fillRect(0, 0, W, H);

                // Vibrant electric-blue left lower pocket (gives that rich PDF contrast)
                const glowLeft = ctx.createRadialGradient(W * 0.06, H * 0.68, W * 0.02, W * 0.06, H * 0.68, W * 0.50);
                glowLeft.addColorStop(0, 'rgba(37, 99, 235, 0.52)');
                glowLeft.addColorStop(1, 'rgba(0, 0, 0, 0)');
                ctx.fillStyle = glowLeft;
                ctx.fillRect(0, 0, W, H);

                const drawRibbon = (buildPath, fillStyle) => {
                    ctx.beginPath();
                    buildPath();
                    ctx.closePath();
                    ctx.fillStyle = fillStyle;
                    ctx.fill();
                };

                // Upper-center silky purple-to-magenta curve
                const rTop1 = ctx.createLinearGradient(W * 0.14, -H * 0.04, W * 0.78, H * 0.56);
                rTop1.addColorStop(0, 'rgba(196, 181, 253, 0.68)');
                rTop1.addColorStop(0.32, 'rgba(139, 92, 246, 0.50)');
                rTop1.addColorStop(0.66, 'rgba(236, 0, 140, 0.80)');
                rTop1.addColorStop(1, 'rgba(30, 64, 175, 0.08)');
                drawRibbon(() => {
                    ctx.moveTo(W * 0.18, -20);
                    ctx.bezierCurveTo(W * 0.64, H * 0.05, W * 0.80, H * 0.30, W * 0.56, H * 0.58);
                    ctx.bezierCurveTo(W * 0.66, H * 0.28, W * 0.50, H * 0.05, W * 0.02, -20);
                }, rTop1);

                // Inner intense magenta crest on upper curve
                const rTop2 = ctx.createLinearGradient(W * 0.38, 0, W * 0.68, H * 0.54);
                rTop2.addColorStop(0, 'rgba(244, 114, 182, 0.0)');
                rTop2.addColorStop(0.38, 'rgba(236, 0, 140, 0.88)');
                rTop2.addColorStop(0.75, 'rgba(192, 132, 252, 0.45)');
                rTop2.addColorStop(1, 'rgba(59, 130, 246, 0.0)');
                drawRibbon(() => {
                    ctx.moveTo(W * 0.40, -10);
                    ctx.bezierCurveTo(W * 0.66, H * 0.09, W * 0.74, H * 0.30, W * 0.60, H * 0.54);
                    ctx.bezierCurveTo(W * 0.68, H * 0.32, W * 0.60, H * 0.13, W * 0.32, -10);
                }, rTop2);

                // Lower sweeping soft lavender/blue wave
                const rLow1 = ctx.createLinearGradient(-20, H * 0.68, W + 20, H * 0.58);
                rLow1.addColorStop(0, 'rgba(147, 197, 253, 0.12)');
                rLow1.addColorStop(0.30, 'rgba(196, 181, 253, 0.62)');
                rLow1.addColorStop(0.62, 'rgba(96, 165, 250, 0.40)');
                rLow1.addColorStop(1, 'rgba(56, 189, 248, 0.24)');
                drawRibbon(() => {
                    ctx.moveTo(-40, H * 0.72);
                    ctx.bezierCurveTo(W * 0.26, H * 0.50, W * 0.68, H * 0.47, W + 40, H * 0.64);
                    ctx.lineTo(W + 40, H * 0.75);
                    ctx.bezierCurveTo(W * 0.64, H * 0.56, W * 0.28, H * 0.58, -40, H * 0.80);
                }, rLow1);

                // Bold glowing neon-magenta ribbon arching from bottom-left to mid-right
                const rLow2 = ctx.createLinearGradient(0, H * 0.76, W + 20, H * 0.44);
                rLow2.addColorStop(0, 'rgba(236, 0, 140, 0.0)');
                rLow2.addColorStop(0.22, 'rgba(236, 0, 140, 0.76)');
                rLow2.addColorStop(0.55, 'rgba(255, 0, 144, 0.94)');
                rLow2.addColorStop(0.84, 'rgba(192, 132, 252, 0.56)');
                rLow2.addColorStop(1, 'rgba(59, 130, 246, 0.06)');
                drawRibbon(() => {
                    ctx.moveTo(-20, H * 0.78);
                    ctx.bezierCurveTo(W * 0.30, H * 0.52, W * 0.64, H * 0.45, W + 40, H * 0.44);
                    ctx.lineTo(W + 40, H * 0.51);
                    ctx.bezierCurveTo(W * 0.64, H * 0.50, W * 0.35, H * 0.58, W * 0.06, H * 0.80);
                }, rLow2);

                // Deep blue veil at bottom for crisp Speaker/Chairperson & footer contrast
                const bottomFade = ctx.createLinearGradient(0, H * 0.72, 0, H);
                bottomFade.addColorStop(0, 'rgba(5, 9, 82, 0.0)');
                bottomFade.addColorStop(0.45, 'rgba(6, 11, 88, 0.64)');
                bottomFade.addColorStop(1, 'rgba(4, 7, 56, 0.90)');
                ctx.fillStyle = bottomFade;
                ctx.fillRect(0, H * 0.70, W, H * 0.30);

                ctx.restore();
            }

            function drawCpdBadgeOnDark(x, y, scale = 1) {
                ctx.save();
                ctx.translate(x, y);
                ctx.scale(scale, scale);
                ctx.fillStyle = '#FFFFFF';
                ctx.font = '900 32px "Montserrat", sans-serif';
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';
                ctx.fillText('CPD', 0, 0);

                ctx.fillStyle = '#FFFFFF';
                drawRoundedRect(0, 34, 86, 18, 2);
                ctx.fill();

                ctx.fillStyle = '#0D1572';
                ctx.font = '800 12.5px "Montserrat", sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText('GURUKUL', 43, 43.5);
                ctx.restore();
            }

            function drawMidnightWaveCard(W, H, mt) {
                const PINK = '#EC008C';
                const isLandscape = W / H > 1.15;
                const scale = Math.min(W / 1080, H / 1280);
                const padX = Math.round(W * 0.062);
                const hasChairperson = Boolean(mt.requires_chairperson);

                drawMidnightWaveBackground(W, H);

                // Top logos pinned close to true top edge (full-bleed)
                const topLogoY = Math.round(H * 0.036);
                drawCpdBadgeOnDark(padX, topLogoY, Math.max(0.85, scale * 1.14));

                ctx.save();
                const rightEdge = W - padX;
                if (evonileWhiteCanvas) {
                    const evH = Math.round(Math.max(54, 82 * scale));
                    const evW = Math.round(evH * (evonileWhiteCanvas.width / evonileWhiteCanvas.height));
                    ctx.drawImage(evonileWhiteCanvas, rightEdge - evW, topLogoY - 12, evW, evH);
                } else if (evonileLogoLoaded && evonileLogoImg.width > 0) {
                    const evH = Math.round(Math.max(44, 64 * scale));
                    const evW = Math.round(evH * (evonileLogoImg.width / evonileLogoImg.height));
                    drawRoundedRect(rightEdge - evW - 14, topLogoY - 6, evW + 24, evH + 14, 10);
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fill();
                    ctx.drawImage(evonileLogoImg, rightEdge - evW - 2, topLogoY + 1, evW, evH);
                } else {
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = `800 ${Math.round(32 * scale)}px "Plus Jakarta Sans", sans-serif`;
                    ctx.textAlign = 'right';
                    ctx.textBaseline = 'top';
                    ctx.fillText('Evonile', rightEdge, topLogoY + 6);
                }
                ctx.restore();

                // Main hero region (exact spacing matching PDF #1)
                const heroTopY = Math.round(H * (isLandscape ? 0.14 : 0.128));
                const railX = Math.round(W * 0.735);
                const leftMaxW = Math.max(280, railX - padX - Math.round(34 * scale));

                const heroTag = (mt.short_code ? `${mt.short_code.toUpperCase()} INVITATION` : 'PROGRAM INVITATION');
                const heroSub = mt.hero_title ? mt.hero_title.toLowerCase().replace(/\b\w/g, c => c.toUpperCase()) : (mt.name || 'Continuing Medical Education');
                const eventTitle = (fields.eventTitle.value.trim() || mt.name || 'BEYOND BP CONTROL').toUpperCase();
                const topic = fields.speakerTopic.value.trim() || 'Managing Resistant Hypertension and Preserving Renal Function.';

                ctx.save();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';

                ctx.fillStyle = '#FFFFFF';
                ctx.font = `600 ${Math.round(25 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                drawTrackedText(ctx, heroTag, padX, heroTopY, 4.4 * scale);

                ctx.fillStyle = 'rgba(219, 234, 254, 0.96)';
                ctx.font = `italic 500 ${Math.round(21.5 * scale)}px "Plus Jakarta Sans", sans-serif`;
                ctx.fillText(heroSub, padX, heroTopY + Math.round(32 * scale), leftMaxW);

                // Pink accent rule (generous breathing room like PDF)
                const topRuleY = heroTopY + Math.round(98 * scale);
                ctx.fillStyle = PINK;
                ctx.fillRect(padX, topRuleY, Math.round(82 * scale), Math.max(3, Math.round(4 * scale)));

                // Large bold uppercase headline
                let titleSize = Math.round(82 * scale);
                let titleLines = [];
                for (; titleSize >= Math.round(40 * scale); titleSize -= 4) {
                    ctx.font = `900 ${titleSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    titleLines = getWrappedLines(ctx, eventTitle, leftMaxW, 3);
                    if (titleLines.length <= 2) break;
                }
                const titleStartY = topRuleY + Math.round(54 * scale);
                ctx.fillStyle = '#FFFFFF';
                ctx.font = `900 ${titleSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                const titleUsedH = drawWrappedLines(ctx, titleLines, padX, titleStartY, Math.round(titleSize * 1.00));

                // Topic description (tight cohesive gap under headline, matching PDF)
                const topicY = titleStartY + titleUsedH + Math.round(10 * scale);
                const topicSize = Math.round(35 * scale);
                ctx.fillStyle = '#FFFFFF';
                ctx.font = `500 ${topicSize}px "Plus Jakarta Sans", sans-serif`;
                const topicLines = getWrappedLines(ctx, topic, leftMaxW - 8, 3);
                const topicUsedH = drawWrappedLines(ctx, topicLines, padX, topicY, Math.round(topicSize * 1.18));

                // Pink accent rule below topic (generous breathing room like PDF)
                const botRuleY = topicY + topicUsedH + Math.round(46 * scale);
                ctx.fillStyle = PINK;
                ctx.fillRect(padX, botRuleY, Math.round(82 * scale), Math.max(3, Math.round(4 * scale)));

                // Optional invited guest
                const recipient = fields.recipientName.value.trim();
                if (recipient) {
                    const recY = botRuleY + Math.round(26 * scale);
                    ctx.fillStyle = 'rgba(219, 234, 254, 0.85)';
                    ctx.font = `600 ${Math.round(14 * scale)}px "Montserrat", sans-serif`;
                    drawTrackedText(ctx, 'INVITED GUEST', padX, recY, 1.8 * scale);
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = `700 ${Math.round(24 * scale)}px "Plus Jakarta Sans", sans-serif`;
                    ctx.fillText(recipient, padX, recY + Math.round(20 * scale), leftMaxW);
                }
                ctx.restore();

                // Right vertical schedule rail (tighter gaps matching PDF)
                ctx.save();
                const railTop = heroTopY + Math.round(36 * scale);
                const railBottom = railTop + Math.round(346 * scale);
                ctx.strokeStyle = '#F01868';
                ctx.lineWidth = Math.max(2.5, 3.2 * scale);
                ctx.beginPath();
                ctx.moveTo(railX, railTop);
                ctx.lineTo(railX, railBottom);
                ctx.stroke();

                const schedX = railX + Math.round(26 * scale);
                const schedMaxW = Math.max(120, W - schedX - padX + 16);
                const dateParts = parseDateParts(fields.eventDate.value.trim() || '26 November 2026');
                let sy = railTop;

                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';
                if (dateParts.day) {
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = `900 ${Math.round(76 * scale)}px "Montserrat", sans-serif`;
                    ctx.fillText(dateParts.day, schedX, sy);
                    sy += Math.round(74 * scale);
                }
                ctx.fillStyle = '#FFFFFF';
                ctx.font = `600 ${Math.round(26.5 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                dateParts.monthYear.forEach((line) => {
                    ctx.fillText(line, schedX, sy, schedMaxW);
                    sy += Math.round(29 * scale);
                });

                sy += Math.round(22 * scale);
                ctx.fillStyle = '#F01868';
                ctx.fillRect(schedX, sy, Math.round(44 * scale), Math.max(2.5, 3.5 * scale));
                sy += Math.round(26 * scale);

                const timeVal = fields.eventTime.value.trim() || '02:00 PM';
                ctx.fillStyle = '#FFFFFF';
                ctx.font = `600 ${Math.round(29 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                ctx.fillText(timeVal, schedX, sy, schedMaxW);
                sy += Math.round(48 * scale);

                ctx.fillStyle = '#F01868';
                ctx.fillRect(schedX, sy, Math.round(44 * scale), Math.max(2.5, 3.5 * scale));
                sy += Math.round(26 * scale);

                const venueVal = fields.venueName.value.trim() || 'Venue Name';
                const addrVal = fields.venueAddress.value.trim();
                const fullVenue = addrVal ? `${venueVal}, ${addrVal}` : venueVal;
                ctx.fillStyle = '#FFFFFF';
                ctx.font = `500 ${Math.round(24.5 * scale)}px "Plus Jakarta Sans", sans-serif`;
                const vLines = getWrappedLines(ctx, fullVenue, schedMaxW, 3);
                drawWrappedLines(ctx, vLines, schedX, sy, Math.round(30 * scale));
                ctx.restore();

                // Bottom Speaker & Chairperson Row positioned higher with balanced PDF breathing room
                const footerReserve = Math.round(Math.max(108, 134 * scale));
                const peopleY = Math.min(Math.round(H * 0.768), H - footerReserve - Math.round(170 * scale));
                const drawWavePerson = (px, maxTextW, roleLabel, nameVal, desigVal, photoImg) => {
                    const avR = Math.round(Math.max(38, 52 * scale));
                    drawCircularAvatar(px + avR, peopleY + avR + 4, avR, PINK, '#FFFFFF', photoImg, Math.max(4, Math.round(6 * scale)));
                    const tx = px + avR * 2 + Math.round(20 * scale);
                    ctx.save();
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'top';
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = `600 ${Math.round(16.5 * scale)}px "Plus Jakarta Sans", sans-serif`;
                    ctx.fillText(roleLabel, tx, peopleY + Math.round(4 * scale));

                    let nameSz = Math.round((hasChairperson ? 30 : 35) * scale);
                    let nLines = [];
                    for (; nameSz >= Math.round(20 * scale); nameSz -= 2) {
                        ctx.font = `800 ${nameSz}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                        nLines = getWrappedLines(ctx, nameVal, maxTextW, 2);
                        if (nLines.length <= 2) break;
                    }
                    ctx.fillStyle = PINK;
                    ctx.font = `800 ${nameSz}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const nh = drawWrappedLines(ctx, nLines, tx, peopleY + Math.round(26 * scale), Math.round(nameSz * 1.10));

                    if (desigVal) {
                        ctx.fillStyle = '#FFFFFF';
                        ctx.font = `500 ${Math.round(17 * scale)}px "Plus Jakarta Sans", sans-serif`;
                        const dLines = getWrappedLines(ctx, desigVal, maxTextW, 3);
                        drawWrappedLines(ctx, dLines, tx, peopleY + Math.round(30 * scale) + nh, Math.round(22 * scale));
                    }
                    ctx.restore();
                };

                const spName = fields.speakerName.value.trim() || 'Speaker Name';
                const spDesig = fields.speakerDesignation.value.trim();

                if (hasChairperson) {
                    const colSpan = Math.round((W - padX * 2) / 2);
                    const avOffset = Math.round(Math.max(38, 52 * scale) * 2 + 28 * scale);
                    drawWavePerson(padX, colSpan - avOffset - 22, 'Speaker', spName, spDesig, speakerPhotoImg);

                    // Vertical divider
                    const divX = Math.round(W / 2);
                    ctx.save();
                    ctx.strokeStyle = 'rgba(255, 255, 255, 0.58)';
                    ctx.lineWidth = 2;
                    ctx.beginPath();
                    ctx.moveTo(divX, peopleY + 4);
                    ctx.lineTo(divX, peopleY + Math.round(112 * scale));
                    ctx.stroke();
                    ctx.restore();

                    const chName = (fields.chairpersonName ? fields.chairpersonName.value.trim() : '') || 'Chairperson Name';
                    const chDesig = fields.chairpersonDesignation ? fields.chairpersonDesignation.value.trim() : '';
                    drawWavePerson(divX + Math.round(26 * scale), colSpan - avOffset - 22, 'Chairperson', chName, chDesig, null);
                } else {
                    drawWavePerson(padX, W - padX * 2 - Math.round(150 * scale), 'Speaker', spName, spDesig, speakerPhotoImg);
                }

                // Legal footer pinned cleanly at true bottom edge (crisp white contrast)
                drawLegalFooterFull(W, H, 'rgba(255, 255, 255, 0.92)', null, padX, scale);
            }

            function drawLegalFooterFull(W, H, textColor, dividerColor, padX, scale) {
                const fontSize = Math.max(9.5, Math.min(14, 12.5 * scale));
                const lineGap = Math.round(fontSize * 1.42);
                const blockH = lineGap * 4;
                const baseY = H - blockH - Math.round(Math.max(18, 28 * scale));

                ctx.save();
                if (dividerColor) {
                    ctx.strokeStyle = dividerColor;
                    ctx.lineWidth = 1.5;
                    ctx.beginPath();
                    ctx.moveTo(padX, baseY - Math.round(16 * scale));
                    ctx.lineTo(W - padX, baseY - Math.round(16 * scale));
                    ctx.stroke();
                }
                ctx.fillStyle = textColor;
                ctx.font = `500 ${fontSize}px "Plus Jakarta Sans", sans-serif`;
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';
                LEGAL_FOOTER_LINES.forEach((line, idx) => {
                    ctx.fillText(line, padX, baseY + idx * lineGap, W - padX * 2);
                });
                ctx.restore();
            }

            function drawMinimalNavyArcCard(W, H, mt) {
                const NAVY = '#141B52';
                const RED = '#E11D2E';
                const scale = Math.min(W / 1080, H / 1280);
                const padX = Math.round(W * 0.065);
                const hasChairperson = Boolean(mt.requires_chairperson);

                // Clean full-bleed white background
                ctx.fillStyle = '#FFFFFF';
                ctx.fillRect(0, 0, W, H);

                // Bold navy arc anchored right edge + floating red dot
                ctx.save();
                ctx.beginPath();
                ctx.arc(W + Math.round(W * 0.16), Math.round(H * 0.31), Math.round(Math.min(W, H) * 0.34), 0, Math.PI * 2);
                ctx.fillStyle = NAVY;
                ctx.fill();

                ctx.beginPath();
                ctx.arc(Math.round(W * 0.71), Math.round(H * 0.20), Math.round(Math.max(20, 32 * scale)), 0, Math.PI * 2);
                ctx.fillStyle = RED;
                ctx.fill();
                ctx.restore();

                // Top logos pinned to true top
                const topLogoY = Math.round(H * 0.04);
                ctx.save();
                if (cpdLogoLoaded && cpdLogoImg.width > 0) {
                    const cpdH = Math.round(Math.max(36, 48 * scale));
                    const cpdW = Math.round(cpdH * (cpdLogoImg.width / cpdLogoImg.height));
                    ctx.drawImage(cpdLogoImg, padX, topLogoY, cpdW, cpdH);
                } else {
                    ctx.fillStyle = NAVY;
                    ctx.font = `900 ${Math.round(30 * scale)}px "Montserrat", sans-serif`;
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'top';
                    ctx.fillText('CPD', padX, topLogoY);
                    ctx.fillRect(padX, topLogoY + Math.round(32 * scale), Math.round(82 * scale), Math.round(18 * scale));
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = `800 ${Math.round(12 * scale)}px "Montserrat", sans-serif`;
                    ctx.fillText('GURUKUL', padX + Math.round(7 * scale), topLogoY + Math.round(35 * scale));
                }

                const rightEdge = W - padX;
                if (evonileLogoLoaded && evonileLogoImg.width > 0) {
                    const evH = Math.round(Math.max(44, 60 * scale));
                    const evW = Math.round(evH * (evonileLogoImg.width / evonileLogoImg.height));
                    ctx.drawImage(evonileLogoImg, rightEdge - evW, topLogoY - 6, evW, evH);
                } else {
                    ctx.fillStyle = NAVY;
                    ctx.font = `800 ${Math.round(30 * scale)}px "Plus Jakarta Sans", sans-serif`;
                    ctx.textAlign = 'right';
                    ctx.textBaseline = 'top';
                    ctx.fillText('Evonile', rightEdge, topLogoY + 6);
                }
                ctx.restore();

                // Program Heading
                const heading = (mt.short_code ? `${mt.short_code.toUpperCase()} INVITATION` : 'PROGRAM INVITATION');
                const subHeading = mt.hero_title ? mt.hero_title.toLowerCase().replace(/\b\w/g, c => c.toUpperCase()) : (mt.name || 'Continuing Medical Education');
                const recipient = fields.recipientName.value.trim();

                ctx.save();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';

                const hTop = Math.round(H * 0.175);
                ctx.fillStyle = NAVY;
                ctx.font = `700 ${Math.round(23 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                drawTrackedText(ctx, heading, padX, hTop, 3.8 * scale);

                ctx.fillStyle = '#334155';
                ctx.font = `500 ${Math.round(22 * scale)}px "Plus Jakarta Sans", sans-serif`;
                ctx.fillText(subHeading, padX, hTop + Math.round(36 * scale), W * 0.62);

                const introY = Math.round(H * 0.29);
                const introText = recipient
                    ? `We invite ${recipient} to join us for a specialist discussion on`
                    : 'We invite you to join us for a specialist discussion on';
                ctx.fillStyle = '#1E293B';
                ctx.font = `500 ${Math.round(22 * scale)}px "Plus Jakarta Sans", sans-serif`;
                ctx.fillText(introText, padX, introY, W * 0.68);

                const rawTitle = fields.eventTitle.value.trim() || mt.name || 'Beyond BP Control:';
                const rawTopic = fields.speakerTopic.value.trim() || 'Managing Resistant Hypertension and Preserving Renal Function.';
                const leadText = rawTitle.endsWith(':') ? rawTitle : `${rawTitle}:`;

                const textMaxW = Math.round(W * 0.72);
                let leadSize = Math.round(62 * scale);
                let leadLines = [];
                for (; leadSize >= Math.round(34 * scale); leadSize -= 3) {
                    ctx.font = `700 ${leadSize}px "Playfair Display", Georgia, serif`;
                    leadLines = getWrappedLines(ctx, leadText, textMaxW, 2);
                    if (leadLines.length <= 2) break;
                }
                const titleStartY = introY + Math.round(48 * scale);
                ctx.fillStyle = RED;
                ctx.font = `700 ${leadSize}px "Playfair Display", Georgia, serif`;
                const leadH = drawWrappedLines(ctx, leadLines, padX, titleStartY, Math.round(leadSize * 1.12));

                let bodySize = Math.round(56 * scale);
                let bodyLines = [];
                for (; bodySize >= Math.round(28 * scale); bodySize -= 3) {
                    ctx.font = `500 ${bodySize}px "Playfair Display", Georgia, serif`;
                    bodyLines = getWrappedLines(ctx, rawTopic, textMaxW, 3);
                    if (bodyLines.length <= 3) break;
                }
                ctx.fillStyle = '#1E293B';
                ctx.font = `500 ${bodySize}px "Playfair Display", Georgia, serif`;
                const bodyH = drawWrappedLines(ctx, bodyLines, padX, titleStartY + leadH + Math.round(8 * scale), Math.round(bodySize * 1.14));

                const barY = Math.round(Math.max(titleStartY + leadH + bodyH + 44 * scale, H * 0.56));
                ctx.fillStyle = RED;
                ctx.fillRect(padX, barY, Math.round(160 * scale), 2.5);

                // Horizontal Date | Time | Venue metadata row
                const metaY = barY + Math.round(50 * scale);
                const dateStr = fields.eventDate.value.trim() || '26 November 2026';
                const timeStr = fields.eventTime.value.trim() || '02:00 PM';
                const venueStr = fields.venueName.value.trim() || 'Venue Name';
                const addrStr = fields.venueAddress.value.trim();
                const fullVenue = addrStr ? `${venueStr}, ${addrStr}` : venueStr;

                ctx.font = `600 ${Math.round(23 * scale)}px "Plus Jakarta Sans", sans-serif`;
                ctx.fillStyle = '#1E293B';
                let cx = padX;
                const drawMetaItem = (text, addSep) => {
                    const maxItemW = Math.round(W * 0.34);
                    const w = Math.min(ctx.measureText(text).width, maxItemW);
                    ctx.fillText(text, cx, metaY, maxItemW);
                    cx += w + Math.round(26 * scale);
                    if (addSep) {
                        ctx.strokeStyle = RED;
                        ctx.lineWidth = 2;
                        ctx.beginPath();
                        ctx.moveTo(cx, metaY + 2);
                        ctx.lineTo(cx, metaY + Math.round(24 * scale));
                        ctx.stroke();
                        cx += Math.round(26 * scale);
                    }
                };
                drawMetaItem(dateStr, true);
                drawMetaItem(timeStr, true);
                drawMetaItem(fullVenue, false);
                ctx.restore();

                // Speaker (& optional Chairperson) row pinned nicely above footer
                const footerReserve = Math.round(Math.max(96, 118 * scale));
                const personY = Math.min(metaY + Math.round(92 * scale), H - footerReserve - Math.round(145 * scale));
                const drawMinimalPerson = (px, maxTextW, roleLabel, nameVal, desigVal, photoImg) => {
                    const avR = Math.round(Math.max(36, 52 * scale));
                    drawCircularAvatar(px + avR, personY + avR + 4, avR, '#FFFFFF', NAVY, photoImg, Math.max(3, Math.round(4.5 * scale)));
                    const tx = px + avR * 2 + Math.round(24 * scale);
                    ctx.save();
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'top';
                    ctx.fillStyle = '#334155';
                    ctx.font = `500 ${Math.round(18 * scale)}px "Plus Jakarta Sans", sans-serif`;
                    ctx.fillText(roleLabel, tx, personY);

                    let nameSz = Math.round((hasChairperson ? 30 : 36) * scale);
                    let nLines = [];
                    for (; nameSz >= Math.round(20 * scale); nameSz -= 2) {
                        ctx.font = `700 ${nameSz}px "Playfair Display", Georgia, serif`;
                        nLines = getWrappedLines(ctx, nameVal, maxTextW, 2);
                        if (nLines.length <= 2) break;
                    }
                    ctx.fillStyle = RED;
                    ctx.font = `700 ${nameSz}px "Playfair Display", Georgia, serif`;
                    const nh = drawWrappedLines(ctx, nLines, tx, personY + Math.round(24 * scale), Math.round(nameSz * 1.15));

                    if (desigVal) {
                        ctx.fillStyle = '#1E293B';
                        ctx.font = `500 ${Math.round(17.5 * scale)}px "Plus Jakarta Sans", sans-serif`;
                        const dLines = getWrappedLines(ctx, desigVal, maxTextW, 3);
                        drawWrappedLines(ctx, dLines, tx, personY + Math.round(28 * scale) + nh, Math.round(23 * scale));
                    }
                    ctx.restore();
                };

                const spName = fields.speakerName.value.trim() || 'Speaker Name';
                const spDesig = fields.speakerDesignation.value.trim();

                if (hasChairperson) {
                    const colSpan = Math.round((W - padX * 2) / 2);
                    const avOffset = Math.round(Math.max(36, 52 * scale) * 2 + 28 * scale);
                    drawMinimalPerson(padX, colSpan - avOffset - 20, 'Speaker', spName, spDesig, speakerPhotoImg);
                    const chName = (fields.chairpersonName ? fields.chairpersonName.value.trim() : '') || 'Chairperson Name';
                    const chDesig = fields.chairpersonDesignation ? fields.chairpersonDesignation.value.trim() : '';
                    drawMinimalPerson(Math.round(W / 2) + Math.round(18 * scale), colSpan - avOffset - 20, 'Chairperson', chName, chDesig, null);
                } else {
                    drawMinimalPerson(padX, W - padX * 2 - Math.round(160 * scale), 'Speaker', spName, spDesig, speakerPhotoImg);
                }

                // Legal footer pinned cleanly at true bottom edge
                drawLegalFooterFull(W, H, '#334155', '#64748B', padX, scale);
            }

            function drawDcmCalendarClockIcon(x, y, size, color) {
                ctx.save();
                ctx.strokeStyle = color;
                ctx.fillStyle = color;
                ctx.lineWidth = Math.max(2.2, size * 0.055);
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';

                const padTop = size * 0.16;
                const boxW = size * 0.86;
                const boxH = size * 0.78;
                drawRoundedRect(x, y + padTop, boxW, boxH, size * 0.10);
                ctx.stroke();

                // Header line
                const hdrY = y + padTop + boxH * 0.24;
                ctx.beginPath();
                ctx.moveTo(x, hdrY);
                ctx.lineTo(x + boxW, hdrY);
                ctx.stroke();

                // Top rings
                [0.24, 0.56].forEach((rx) => {
                    ctx.beginPath();
                    ctx.moveTo(x + boxW * rx, y + size * 0.04);
                    ctx.lineTo(x + boxW * rx, y + padTop + size * 0.06);
                    ctx.stroke();
                });

                // Dots inside left part of calendar
                const dotCols = [0.20, 0.42];
                const dotRows = [0.46, 0.64, 0.82];
                dotRows.forEach((ry) => {
                    dotCols.forEach((cx) => {
                        ctx.beginPath();
                        ctx.arc(x + boxW * cx, y + padTop + boxH * ry, size * 0.032, 0, Math.PI * 2);
                        ctx.fill();
                    });
                });

                // Small overlapping clock circle at bottom-right
                const ccx = x + boxW * 0.82;
                const ccy = y + padTop + boxH * 0.80;
                const cr = size * 0.24;
                ctx.beginPath();
                ctx.arc(ccx, ccy, cr, 0, Math.PI * 2);
                ctx.fillStyle = '#E8EFF7';
                ctx.fill();
                ctx.strokeStyle = color;
                ctx.stroke();

                ctx.beginPath();
                ctx.moveTo(ccx, ccy - cr * 0.48);
                ctx.lineTo(ccx, ccy);
                ctx.lineTo(ccx + cr * 0.42, ccy + cr * 0.12);
                ctx.stroke();
                ctx.restore();
            }

            function drawDcmPillPulseLine(pillX, pillY, pillW, pillH, label, W, blueColor, redColor, scale) {
                ctx.save();
                // Rounded pill border
                const r = pillH / 2;
                ctx.beginPath();
                ctx.moveTo(pillX + r, pillY);
                ctx.lineTo(pillX + pillW - r, pillY);
                ctx.arc(pillX + pillW - r, pillY + r, r, -Math.PI / 2, Math.PI / 2);
                ctx.lineTo(pillX + r, pillY + pillH);
                ctx.arc(pillX + r, pillY + r, r, Math.PI / 2, -Math.PI / 2);
                ctx.closePath();
                ctx.strokeStyle = redColor;
                ctx.lineWidth = Math.max(2, 2.8 * scale);
                ctx.stroke();

                // Label inside pill
                ctx.fillStyle = blueColor;
                ctx.font = `800 ${Math.round(31 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.fillText(label, pillX + pillW / 2, pillY + pillH / 2 + Math.round(1.5 * scale));

                // Red line with ECG pulse extending to right edge
                const lineY = pillY + pillH / 2;
                const startX = pillX + pillW;
                const pulseX = W - Math.round(162 * scale);

                ctx.beginPath();
                ctx.strokeStyle = redColor;
                ctx.lineWidth = Math.max(1.8, 2.4 * scale);
                ctx.lineCap = 'round';
                ctx.lineJoin = 'round';
                ctx.moveTo(startX, lineY);
                ctx.lineTo(pulseX - 18 * scale, lineY);
                ctx.lineTo(pulseX - 10 * scale, lineY - 12 * scale);
                ctx.lineTo(pulseX - 2 * scale, lineY + 12 * scale);
                ctx.lineTo(pulseX + 8 * scale, lineY - 22 * scale);
                ctx.lineTo(pulseX + 18 * scale, lineY + 16 * scale);
                ctx.lineTo(pulseX + 26 * scale, lineY - 6 * scale);
                ctx.lineTo(pulseX + 32 * scale, lineY);
                ctx.lineTo(W, lineY);
                ctx.stroke();
                ctx.restore();
            }

            function formatOrdinalDayMonth(rawDate) {
                const text = String(rawDate || '').trim();
                const m = text.match(/^(\d{1,2})\s+([A-Za-z]+)\s+(\d{4})$/);
                if (m) {
                    const dayNum = parseInt(m[1], 10);
                    const sfx = (dayNum % 10 === 1 && dayNum !== 11) ? 'ST'
                        : (dayNum % 10 === 2 && dayNum !== 12) ? 'ND'
                        : (dayNum % 10 === 3 && dayNum !== 13) ? 'RD' : 'TH';
                    return { year: m[3], dayMonth: `${dayNum}${sfx} ${m[2].toUpperCase()}` };
                }
                const yr = text.match(/\b(20\d{2})\b/);
                if (yr) {
                    return { year: yr[1], dayMonth: text.replace(yr[1], '').trim().toUpperCase() || text.toUpperCase() };
                }
                return { year: '2026', dayMonth: text.toUpperCase() || '30TH NOVEMBER' };
            }

            function drawDcmSkyPulseCard(W, H, mt) {
                const BLUE = '#0B4F9E';
                const RED = '#C81E1E';
                const DARK = '#2B2B2B';
                const scale = Math.min(W / 1080, H / 1080);
                const padX = Math.round(W * 0.068);
                const hasChairperson = Boolean(mt.requires_chairperson);

                // Soft pastel blush-pink to pale ice-blue diagonal gradient
                const bg = ctx.createLinearGradient(0, 0, W, H * 0.92);
                bg.addColorStop(0, '#F1E4EE');
                bg.addColorStop(0.32, '#EAE6F0');
                bg.addColorStop(0.65, '#E4ECF5');
                bg.addColorStop(1, '#DCE8F4');
                ctx.fillStyle = bg;
                ctx.fillRect(0, 0, W, H);

                // Subtle soft triangular tint glow at bottom-left like PDF
                ctx.save();
                const cornerGlow = ctx.createRadialGradient(0, H * 0.12, 20, 0, H * 0.12, W * 0.55);
                cornerGlow.addColorStop(0, 'rgba(236, 205, 224, 0.55)');
                cornerGlow.addColorStop(1, 'rgba(236, 205, 224, 0)');
                ctx.fillStyle = cornerGlow;
                ctx.fillRect(0, 0, W, H);

                // Faint dot grid behind top-left logo
                ctx.fillStyle = 'rgba(148, 163, 184, 0.30)';
                const dotGap = Math.round(28 * scale);
                for (let row = 0; row < 4; row++) {
                    for (let col = 0; col < 5; col++) {
                        ctx.beginPath();
                        ctx.arc(padX + Math.round(42 * scale) + col * dotGap, Math.round(36 * scale) + row * dotGap, Math.max(1.8, 2.8 * scale), 0, Math.PI * 2);
                        ctx.fill();
                    }
                }
                ctx.restore();

                // Top-left CPD Gurukul logo
                const topLogoY = Math.round(H * 0.036);
                ctx.save();
                if (cpdLogoLoaded && cpdLogoImg.width > 0) {
                    const cpdH = Math.round(Math.max(40, 56 * scale));
                    const cpdW = Math.round(cpdH * (cpdLogoImg.width / cpdLogoImg.height));
                    ctx.drawImage(cpdLogoImg, padX - Math.round(24 * scale), topLogoY, cpdW, cpdH);
                } else {
                    ctx.fillStyle = '#1D327A';
                    ctx.font = `900 ${Math.round(34 * scale)}px "Montserrat", sans-serif`;
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'top';
                    ctx.fillText('CPD', padX - Math.round(16 * scale), topLogoY);
                    ctx.fillRect(padX - Math.round(16 * scale), topLogoY + Math.round(36 * scale), Math.round(92 * scale), Math.round(19 * scale));
                    ctx.fillStyle = '#FFFFFF';
                    ctx.font = `800 ${Math.round(13 * scale)}px "Montserrat", sans-serif`;
                    ctx.fillText('GURUKUL', padX - Math.round(8 * scale), topLogoY + Math.round(40 * scale));
                }

                // Top-right Evonile logo
                const rightEdge = W - Math.round(W * 0.042);
                if (evonileLogoLoaded && evonileLogoImg.width > 0) {
                    const evH = Math.round(Math.max(42, 62 * scale));
                    const evW = Math.round(evH * (evonileLogoImg.width / evonileLogoImg.height));
                    ctx.drawImage(evonileLogoImg, rightEdge - evW, topLogoY - 6, evW, evH);
                } else {
                    ctx.fillStyle = '#0B165C';
                    ctx.font = `800 ${Math.round(30 * scale)}px "Plus Jakarta Sans", sans-serif`;
                    ctx.textAlign = 'right';
                    ctx.textBaseline = 'top';
                    ctx.fillText('Evonile', rightEdge, topLogoY + 6);
                }
                ctx.restore();

                // Hero Split Row
                const heroY = Math.round(H * 0.145);
                const dividerX = Math.round(W * 0.565);

                // Left column: Huge short code + thin red underline + 2-line title
                const rawCode = (mt.short_code || 'DCM').trim().toUpperCase();
                const heroSubRaw = (mt.hero_title || mt.name || 'DEPARTMENTAL CONNECT MEETING').trim().toUpperCase();
                ctx.save();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';

                let codeSize = rawCode.length <= 3 ? Math.round(156 * scale) : Math.round(122 * scale);
                const leftMaxW = dividerX - padX - Math.round(28 * scale);
                for (; codeSize >= Math.round(64 * scale); codeSize -= 6) {
                    ctx.font = `900 ${codeSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    if (ctx.measureText(rawCode).width <= leftMaxW) break;
                }
                ctx.fillStyle = BLUE;
                ctx.font = `900 ${codeSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                ctx.fillText(rawCode, padX + Math.round(48 * scale), heroY);

                // Thin red accent line under code
                const redLineY = heroY + Math.round(codeSize * 0.88);
                ctx.fillStyle = RED;
                ctx.fillRect(padX + Math.round(52 * scale), redLineY, Math.min(leftMaxW - 20, Math.round(405 * scale)), Math.max(2, Math.round(3.2 * scale)));

                // 2-line bold uppercase title
                let subSize = Math.round(42 * scale);
                let subLines = [];
                for (; subSize >= Math.round(24 * scale); subSize -= 2) {
                    ctx.font = `900 ${subSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    subLines = getWrappedLines(ctx, heroSubRaw, leftMaxW - 10, 2);
                    if (subLines.length <= 2) break;
                }
                ctx.fillStyle = BLUE;
                ctx.font = `900 ${subSize}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                drawWrappedLines(ctx, subLines, padX + Math.round(52 * scale), redLineY + Math.round(14 * scale), Math.round(subSize * 1.05));

                // Vertical divider between hero columns
                ctx.strokeStyle = BLUE;
                ctx.lineWidth = Math.max(1.5, 2.2 * scale);
                ctx.beginPath();
                ctx.moveTo(dividerX, heroY + Math.round(14 * scale));
                ctx.lineTo(dividerX, heroY + Math.round(238 * scale));
                ctx.stroke();

                // Right column: Calendar icon + Year / Date / Time / Venue
                const rx = dividerX + Math.round(28 * scale);
                const rMaxW = Math.max(140, W - rx - padX + 10);
                const dm = formatOrdinalDayMonth(fields.eventDate.value.trim() || '30 November 2026');

                drawDcmCalendarClockIcon(rx, heroY + Math.round(12 * scale), Math.round(58 * scale), BLUE);
                ctx.fillStyle = BLUE;
                ctx.font = `900 ${Math.round(62 * scale)}px "Montserrat", sans-serif`;
                ctx.fillText(dm.year, rx + Math.round(70 * scale), heroY + Math.round(8 * scale), rMaxW - Math.round(70 * scale));

                ctx.font = `500 ${Math.round(28 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                ctx.fillText(dm.dayMonth, rx, heroY + Math.round(76 * scale), rMaxW);

                const rule1Y = heroY + Math.round(118 * scale);
                ctx.fillStyle = BLUE;
                ctx.fillRect(rx, rule1Y, Math.min(rMaxW, Math.round(268 * scale)), Math.max(1.5, 2 * scale));

                const timeVal = (fields.eventTime.value.trim() || '03:00 PM').toUpperCase();
                ctx.font = `800 ${Math.round(25 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                ctx.fillText(`TIME: ${timeVal}`, rx, rule1Y + Math.round(15 * scale), rMaxW);

                const rule2Y = rule1Y + Math.round(58 * scale);
                ctx.fillRect(rx, rule2Y, Math.min(rMaxW, Math.round(268 * scale)), Math.max(1.5, 2 * scale));

                const venueVal = (fields.venueName.value.trim() || 'ACCORD HOSPITAL').toUpperCase();
                const addrVal = fields.venueAddress.value.trim().toUpperCase();
                const fullVenue = addrVal ? `VENUE: ${venueVal}, ${addrVal}` : `VENUE: ${venueVal}`;
                ctx.font = `800 ${Math.round(22 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                const vLines = getWrappedLines(ctx, fullVenue, rMaxW, 2);
                drawWrappedLines(ctx, vLines, rx, rule2Y + Math.round(14 * scale), Math.round(26 * scale));
                ctx.restore();

                // SPEAKER Pill + ECG Pulse Section
                const pillX = padX + Math.round(38 * scale);
                const spPillY = Math.round(H * 0.44);
                const pillH = Math.round(56 * scale);
                drawDcmPillPulseLine(pillX, spPillY, Math.round(240 * scale), pillH, 'SPEAKER', W, BLUE, RED, scale);

                const spName = fields.speakerName.value.trim() || 'Dr. Speaker Name';
                const spDesig = fields.speakerDesignation.value.trim();
                const spBodyY = spPillY + pillH + Math.round(30 * scale);
                const textLeftX = pillX + Math.round(44 * scale);

                ctx.save();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';

                if (hasChairperson) {
                    const colW = Math.round((W - textLeftX - padX) / 2) - Math.round(20 * scale);
                    const chName = (fields.chairpersonName ? fields.chairpersonName.value.trim() : '') || 'Chairperson Name';
                    const chDesig = fields.chairpersonDesignation ? fields.chairpersonDesignation.value.trim() : '';

                    ctx.fillStyle = DARK;
                    ctx.font = `800 ${Math.round(34 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const sLines = getWrappedLines(ctx, spName, colW, 2);
                    const sh = drawWrappedLines(ctx, sLines, textLeftX, spBodyY, Math.round(38 * scale));
                    if (spDesig) {
                        ctx.fillStyle = '#334155';
                        ctx.font = `500 ${Math.round(22 * scale)}px "Plus Jakarta Sans", sans-serif`;
                        const dLines = getWrappedLines(ctx, spDesig, colW, 3);
                        drawWrappedLines(ctx, dLines, textLeftX, spBodyY + sh + Math.round(8 * scale), Math.round(28 * scale));
                    }

                    const cx2 = textLeftX + colW + Math.round(36 * scale);
                    ctx.fillStyle = BLUE;
                    ctx.font = `700 ${Math.round(14 * scale)}px "Montserrat", sans-serif`;
                    drawTrackedText(ctx, 'CHAIRPERSON', cx2, spBodyY - Math.round(18 * scale), 2 * scale);

                    ctx.fillStyle = DARK;
                    ctx.font = `800 ${Math.round(34 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const cLines = getWrappedLines(ctx, chName, colW, 2);
                    const ch = drawWrappedLines(ctx, cLines, cx2, spBodyY + Math.round(4 * scale), Math.round(38 * scale));
                    if (chDesig) {
                        ctx.fillStyle = '#334155';
                        ctx.font = `500 ${Math.round(22 * scale)}px "Plus Jakarta Sans", sans-serif`;
                        const cdLines = getWrappedLines(ctx, chDesig, colW, 3);
                        drawWrappedLines(ctx, cdLines, cx2, spBodyY + ch + Math.round(12 * scale), Math.round(28 * scale));
                    }
                } else {
                    let spTextX = textLeftX;
                    let spMaxW = W - textLeftX - padX;
                    if (speakerPhotoImg) {
                        const avR = Math.round(52 * scale);
                        drawCircularAvatar(textLeftX + avR, spBodyY + avR, avR, BLUE, '#FFFFFF', speakerPhotoImg, Math.max(3, Math.round(4.5 * scale)));
                        spTextX = textLeftX + avR * 2 + Math.round(26 * scale);
                        spMaxW = W - spTextX - padX;
                    }

                    ctx.fillStyle = DARK;
                    ctx.font = `800 ${Math.round(40 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const sLines = getWrappedLines(ctx, spName, spMaxW, 2);
                    const sh = drawWrappedLines(ctx, sLines, spTextX, spBodyY, Math.round(45 * scale));

                    if (spDesig) {
                        ctx.fillStyle = '#334155';
                        ctx.font = `500 ${Math.round(25 * scale)}px "Plus Jakarta Sans", sans-serif`;
                        const dLines = getWrappedLines(ctx, spDesig, spMaxW, 3);
                        drawWrappedLines(ctx, dLines, spTextX, spBodyY + sh + Math.round(10 * scale), Math.round(32 * scale));
                    }
                }
                ctx.restore();

                // TOPIC Pill + ECG Pulse Section
                const tpPillY = Math.round(H * 0.67);
                drawDcmPillPulseLine(pillX, tpPillY, Math.round(190 * scale), pillH, 'TOPIC', W, BLUE, RED, scale);

                const tpBodyY = tpPillY + pillH + Math.round(28 * scale);
                const tpMaxW = W - textLeftX - padX;
                const topicRaw = fields.speakerTopic.value.trim() || 'Breaking the Resistance: Individualising Therapy in Difficult-to-Control Hypertension';
                const colonIdx = topicRaw.indexOf(':');

                ctx.save();
                ctx.textAlign = 'left';
                ctx.textBaseline = 'top';
                if (colonIdx > 0 && colonIdx < topicRaw.length - 1) {
                    const lead = topicRaw.slice(0, colonIdx + 1).trim();
                    const rest = topicRaw.slice(colonIdx + 1).trim();

                    ctx.fillStyle = DARK;
                    ctx.font = `800 ${Math.round(35 * scale)}px "Montserrat", "Plus Jakarta Sans", sans-serif`;
                    const lLines = getWrappedLines(ctx, lead, tpMaxW, 2);
                    const lh = drawWrappedLines(ctx, lLines, textLeftX, tpBodyY, Math.round(40 * scale));

                    ctx.fillStyle = '#334155';
                    ctx.font = `500 ${Math.round(31 * scale)}px "Plus Jakarta Sans", sans-serif`;
                    const rLines = getWrappedLines(ctx, rest, tpMaxW, 3);
                    drawWrappedLines(ctx, rLines, textLeftX, tpBodyY + lh + Math.round(8 * scale), Math.round(38 * scale));
                } else {
                    ctx.fillStyle = DARK;
                    ctx.font = `700 ${Math.round(33 * scale)}px "Plus Jakarta Sans", sans-serif`;
                    const tLines = getWrappedLines(ctx, topicRaw, tpMaxW, 4);
                    drawWrappedLines(ctx, tLines, textLeftX, tpBodyY, Math.round(40 * scale));
                }
                ctx.restore();

                // Legal disclaimer footer at bottom
                drawLegalFooterFull(W, H, '#475569', null, Math.round(W * 0.046), scale * 0.88);
            }

            function renderInvitationCard(W = canvas.width, H = canvas.height, isExport = false) {
                if (!isExport) {
                    syncCanvasPreviewSize();
                    W = canvas.width;
                    H = canvas.height;
                }

                const mt = getSelectedMeetingType();
                const templateKey = mt.background_template || 'classic_crimson';

                ctx.save();
                if (templateKey === 'midnight_wave') {
                    // Full-bleed responsive layout (no letterboxing)
                    drawMidnightWaveCard(W, H, mt);
                } else if (templateKey === 'minimal_navy_arc') {
                    // Full-bleed responsive layout (no letterboxing)
                    drawMinimalNavyArcCard(W, H, mt);
                } else if (templateKey === 'dcm_sky_pulse') {
                    // Full-bleed responsive layout (no letterboxing)
                    drawDcmSkyPulseCard(W, H, mt);
                } else {
                    // Classic Crimson: white full-bleed background + centered crisp 1080 layout
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fillRect(0, 0, W, H);
                    const scale = Math.min(W / CARD_LOGICAL_SIZE, H / CARD_LOGICAL_SIZE);
                    const offsetX = (W - CARD_LOGICAL_SIZE * scale) / 2;
                    const offsetY = (H - CARD_LOGICAL_SIZE * scale) / 2;
                    ctx.translate(offsetX, offsetY);
                    ctx.scale(scale, scale);
                    drawClassicCrimsonCard(CARD_LOGICAL_SIZE, CARD_LOGICAL_SIZE, mt);
                }
                ctx.restore();

                if (!isExport && !captionManuallyEdited) {
                    fields.captionText.value = buildAutoCaption();
                }
            }

            function estimateDataUrlBytes(dataUrl) {
                const base64 = (dataUrl || '').split(',')[1] || '';
                const padding = base64.endsWith('==') ? 2 : (base64.endsWith('=') ? 1 : 0);
                return Math.floor((base64.length * 3) / 4) - padding;
            }

            function renderExportCanvas(maxEdge) {
                const { width: baseW, height: baseH } = getCardDimensions();
                const ratio = baseW / baseH;
                const outW = ratio >= 1 ? maxEdge : Math.round(maxEdge * ratio);
                const outH = ratio >= 1 ? Math.round(maxEdge / ratio) : maxEdge;

                const exportCanvas = document.createElement('canvas');
                exportCanvas.width = outW;
                exportCanvas.height = outH;
                const exportCtx = exportCanvas.getContext('2d');
                exportCtx.imageSmoothingEnabled = true;
                exportCtx.imageSmoothingQuality = 'high';

                const prevCtx = ctx;
                ctx = exportCtx;
                try {
                    renderInvitationCard(outW, outH, true);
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