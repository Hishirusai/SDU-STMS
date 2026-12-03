@extends('layouts.staff')

@section('title', 'Staff Dashboard | SDU-STMS')

@push('styles')
    <style>
        .dashboard-scroll {
            scrollbar-width: thin;
            scrollbar-color: #9ca3af #f1f3f9;
        }

        .dashboard-scroll::-webkit-scrollbar {
            width: 7px;
        }

        .dashboard-scroll::-webkit-scrollbar-track {
            border-radius: 9999px;
            background: #f1f3f9;
        }

        .dashboard-scroll::-webkit-scrollbar-thumb {
            border-radius: 9999px;
            background: #9ca3af;
        }

        /* ------------------------------------------------------------------
           Event cards
           Resting state is identical to the prototype; hover only adds a
           small lift, a slightly deeper border and a soft shadow.
         ------------------------------------------------------------------ */
        .event-card {
            transition: transform 180ms ease,
                        box-shadow 180ms ease,
                        border-color 180ms ease;
        }

        @media (hover: hover) and (pointer: fine) {
            .event-card:hover {
                transform: translateY(-2px);
                border-color: #2A35A8;
                box-shadow: 0 12px 24px -12px rgba(26, 35, 126, 0.45);
            }
        }

        .event-card:active {
            transform: translateY(0);
        }

        /* Dropdowns: subtle border response on hover. */
        select {
            transition: border-color 180ms ease, box-shadow 180ms ease;
        }

        @media (hover: hover) and (pointer: fine) {
            select:hover {
                border-color: #2A35A8;
            }
        }

        /* ------------------------------------------------------------------
           Event modal hover feedback
           The modal appears instantly (no entrance fade/scale); only the
           panel's border/shadow and the close button react to hover.
         ------------------------------------------------------------------ */
        .modal-panel {
            transition: box-shadow 200ms ease, border-color 200ms ease;
        }

        @media (hover: hover) and (pointer: fine) {
            .modal-panel:hover {
                border-color: #2A35A8;
                box-shadow: 0 30px 64px -18px rgba(0, 0, 0, 0.55);
            }
        }

        /* Close button: navy on hover with a soft pop. */
        .event-modal-close {
            transform-origin: center;
            transition: color 180ms ease, transform 180ms ease;
        }

        .event-modal-close:hover {
            color: #1A237E;
            transform: scale(1.15);
        }

        .event-modal-close:active {
            transform: scale(0.92);
        }

        /* Modal close icon matches the prototype's bolder x. */
        .event-modal-close svg {
            stroke-width: 3;
        }

        @media (prefers-reduced-motion: reduce) {
            .event-card,
            .modal-panel,
            .event-modal-close,
            select {
                transition: none;
            }

            .event-card:hover,
            .event-card:active,
            .event-modal-close:hover,
            .event-modal-close:active {
                transform: none;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

        $primaryStats = [
            ['prefix' => 'Upcoming', 'label' => 'Trainings', 'icon' => 'clipboard-list', 'color' => '#06B6D4'],
            ['prefix' => 'Incoming', 'label' => 'Trainings', 'icon' => 'layout-grid', 'color' => '#F59E0B'],
            ['prefix' => 'View', 'label' => 'My Competencies', 'icon' => 'users', 'color' => '#10B981', 'url' => route('staff.my-competencies')],
            ['prefix' => 'Record Type', 'label' => 'Attended', 'icon' => 'clipboard-list', 'color' => '#3B82F6'],
            ['prefix' => 'Record Type', 'label' => 'Conducted', 'icon' => 'clipboard-list', 'color' => '#6366F1'],
        ];

        /*
        | Each event card opens a frontend-only modal. `modal` is the modal key
        | and `modal_title` is its heading. When the backend is wired up, pass
        | the role's events (event, venue, date, action) to the modal.
        */
        $secondaryStats = [
            [
                'prefix' => 'Participating',
                'label' => 'Events',
                'icon' => 'clipboard-list',
                'color' => '#3B82F6',
                'modal' => 'participant',
                'modal_title' => 'Participant Events',
            ],
            [
                'prefix' => 'Facilitating',
                'label' => 'Events',
                'icon' => 'file-text',
                'color' => '#F59E0B',
                'modal' => 'facilitating',
                'modal_title' => 'Facilitating Events',
            ],
            [
                'prefix' => 'Organizing',
                'label' => 'Events',
                'icon' => 'layout-grid',
                'color' => '#06B6D4',
                'modal' => 'organizing',
                'modal_title' => 'Organizing Events',
            ],
            [
                'prefix' => 'Speaking',
                'label' => 'Events',
                'icon' => 'users',
                'color' => '#6366F1',
                'modal' => 'speaking',
                'modal_title' => 'Speaking Events',
            ],
        ];

        $breakdownLegend = [
            ['label' => 'Participant', 'color' => '#3B82F6'],
            ['label' => 'Facilitator', 'color' => '#10B981'],
            ['label' => 'Organizer', 'color' => '#F59E0B'],
            ['label' => 'Speaker', 'color' => '#8B5CF6'],
        ];

        /*
        | Frontend-only event rows per role. Each entry supports:
        |   title    (required) event name
        |   category (optional) small subtitle under the title
        |   venue
        |   date
        |   url      (optional) defaults to the My Trainings page
        | Empty arrays keep the "No events found for this role" state. Fill
        | these in when the real event data is available.
        */
        $modalEvents = [
            'participant' => [],
            'facilitating' => [],
            'organizing' => [],
            'speaking' => [],
        ];
    @endphp

            <!-- Header -->
            <header class="sticky top-0 z-20 bg-[#F4F7FE] pb-0">
                <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">

                    <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1 sm:pr-0">
                        <x-staff-sidebar toggle-only />

                        <div class="min-w-0">
                            <h1
                                id="welcomeHeading"
                                data-authenticated-name="{{ auth()->user()?->name ?? '' }}"
                                class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]"
                            >
                                Welcome, {{ auth()->user()?->name ?? 'Staff Member' }}!
                            </h1>
                            <p class="mt-1 text-[14px] font-bold leading-snug text-[#1B2559]">
                                Your training dashboard — track your roles, upcoming events, and engagement.
                            </p>
                        </div>
                    </div>

                    <div class="ml-auto flex shrink-0 items-center gap-2 sm:mr-11">
                        <div class="relative">
                            <label for="academicYear" class="sr-only">Academic year</label>

                            <select
                                id="academicYear"
                                class="h-9 w-[185px] appearance-none rounded-lg border border-[#1A237E] bg-white
                                       pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                       focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                                @foreach ($academicYears as $year)
                                    <option value="{{ $year }}" @selected($loop->first)>
                                        Academic Year {{ $year }}
                                    </option>
                                @endforeach
                            </select>

                            <i
                                data-lucide="chevron-down"
                                class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                            ></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Dashboard content -->
            <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">

                <!-- Primary statistics -->
                <section aria-labelledby="primary-stats-heading">
                    <h2 id="primary-stats-heading" class="sr-only">Training overview</h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
                        @foreach ($primaryStats as $stat)
                            @php
                                $cardUrl = $stat['url'] ?? null;
                                $cardTag = $cardUrl ? 'a' : 'article';
                            @endphp

                            <{{ $cardTag }}
                                @if ($cardUrl)
                                    href="{{ $cardUrl }}"
                                    aria-label="View My Competencies"
                                @endif
                                @class([
                                    'flex min-w-0 items-center justify-between gap-3.5 rounded-xl border-[4px] border-[#1A237E] bg-white px-5 py-3 shadow-sm',
                                    'event-card cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30' => $cardUrl,
                                ])
                            >
                                <div class="flex min-w-0 items-center gap-3.5">
                                    <span
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white"
                                        style="background-color: {{ $stat['color'] }}"
                                    >
                                        <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5"></i>
                                    </span>

                                    <div class="min-w-0">
                                        <p class="text-[11px] font-semibold leading-tight text-[#1B2559]">
                                            {{ $stat['prefix'] }}
                                        </p>
                                        <p class="text-[16px] font-bold leading-tight text-[#1B2559]">
                                            {{ $stat['label'] }}
                                        </p>
                                    </div>
                                </div>

                                <p
                                    class="shrink-0 text-[30px] font-bold leading-none"
                                    style="color: {{ $stat['color'] }}"
                                    title="No records yet"
                                >
                                    0
                                </p>
                            </{{ $cardTag }}>
                        @endforeach
                    </div>
                </section>

                <!-- Secondary statistics -->
                <section class="mt-6" aria-labelledby="secondary-stats-heading">
                    <h2 id="secondary-stats-heading" class="sr-only">Event participation overview</h2>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        @foreach ($secondaryStats as $stat)
                            <article
                                role="button"
                                tabindex="0"
                                data-event-modal="eventModal-{{ $stat['modal'] }}"
                                aria-haspopup="dialog"
                                aria-controls="eventModal-{{ $stat['modal'] }}"
                                aria-label="Open {{ $stat['modal_title'] }}"
                                class="event-card flex min-w-0 cursor-pointer items-center justify-between gap-3.5 rounded-xl
                                       border-[4px] border-[#1A237E] bg-white px-5 py-3 shadow-sm
                                       focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
                            >
                                <div class="flex min-w-0 items-center gap-3.5">
                                    <span
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white"
                                        style="background-color: {{ $stat['color'] }}"
                                    >
                                        <i data-lucide="{{ $stat['icon'] }}" class="h-5 w-5"></i>
                                    </span>

                                    <div class="min-w-0">
                                        <p class="text-[11px] font-semibold leading-tight text-[#1B2559]">
                                            {{ $stat['prefix'] }}
                                        </p>
                                        <p class="text-[16px] font-bold leading-tight text-[#1B2559]">
                                            {{ $stat['label'] }}
                                        </p>
                                    </div>
                                </div>

                                <p
                                    class="shrink-0 text-[30px] font-bold leading-none"
                                    style="color: {{ $stat['color'] }}"
                                    title="No records yet"
                                >
                                    0
                                </p>
                            </article>
                        @endforeach
                    </div>
                </section>

                <!-- Training Breakdown and Needs Attention -->
                <section class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2" aria-label="Training insights">

                    <!-- Training Breakdown -->
                    <article class="rounded-xl border-[4px] border-[#1A237E] bg-white px-5 pb-8 pt-4 shadow-sm">
                        <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Training Breakdown
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            Your training engagement by role, category, and period.
                        </p>

                        <div class="mt-8 flex flex-wrap items-center gap-x-3 gap-y-2">
                            <label for="breakdownCategory" class="text-xs font-bold text-[#1B2559]">
                                Category:
                            </label>

                            <div class="relative">
                                <select
                                    id="breakdownCategory"
                                    class="h-[30px] w-[200px] appearance-none rounded border border-slate-300 bg-white
                                           pl-2 pr-7 text-xs text-[#1B2559] shadow-sm transition
                                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    <option value="">All Categories</option>
                                </select>

                                <i
                                    data-lucide="chevron-down"
                                    class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"
                                ></i>
                            </div>

                            <label for="breakdownPeriod" class="ml-2 text-xs font-bold text-[#1B2559]">
                                Period:
                            </label>

                            <div class="relative">
                                <select
                                    id="breakdownPeriod"
                                    class="h-[30px] w-[114px] appearance-none rounded border border-slate-300 bg-white
                                           pl-2 pr-7 text-xs text-[#1B2559] shadow-sm transition
                                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    <option value="full-year">Full Year</option>
                                    <option value="first-semester">1st Half</option>
                                    <option value="second-semester">2nd Half</option>
                                </select>

                                <i
                                    data-lucide="chevron-down"
                                    class="pointer-events-none absolute right-2 top-1/2 h-3 w-3 -translate-y-1/2 text-[#1B2559]"
                                ></i>
                            </div>
                        </div>

                        <div class="mt-3 h-5 w-full rounded-full bg-[#F59E0B]" aria-hidden="true"></div>

                        <div class="mt-3.5 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
                            @foreach ($breakdownLegend as $item)
                                <div class="flex min-w-0 items-center gap-2 text-xs font-semibold text-[#1B2559]">
                                    <span
                                        class="h-2.5 w-2.5 shrink-0 rounded-full"
                                        style="background-color: {{ $item['color'] }}"
                                    ></span>
                                    <span class="truncate">
                                        <span class="font-bold">{{ $item['label'] }}:</span> 0
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    <!-- Needs Attention -->
                    <article class="flex flex-col rounded-xl border-[4px] border-[#1A237E] bg-white px-5 pb-4 pt-4 shadow-sm">
                        <h2 class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Needs Attention
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            Action items and reminders for you
                        </p>

                        <div class="dashboard-scroll mt-4 max-h-[124px] flex-1 overflow-y-auto pr-1">
                            <div class="space-y-2" aria-hidden="true">
                                @for ($i = 0; $i < 3; $i++)
                                    <div class="rounded border-l-4 border-[#3B82F6] bg-[#E0E7FF] px-3 py-2.5">
                                        <div class="h-2.5 w-24 rounded bg-[#8FA2E8]"></div>
                                        <div class="mt-2 h-2 w-44 rounded bg-[#B9C5EF]"></div>
                                    </div>
                                @endfor
                        </div>

                            <span class="sr-only">No items need attention.</span>
                        </div>
                    </article>
                </section>

                <!-- Training Category Coverage -->
                <section class="mt-6" aria-labelledby="coverage-heading">
                    <article class="rounded-xl border-[4px] border-[#1A237E] bg-white px-5 pb-5 pt-4 shadow-sm">
                        <h2 id="coverage-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                            Training Category Coverage
                        </h2>
                        <p class="mt-1 text-xs leading-snug text-slate-500">
                            Your competency areas and coverage.
                        </p>

                        <div class="dashboard-scroll mt-4 max-h-[204px] overflow-y-auto pr-1">
                             <div class="space-y-2" aria-hidden="true">
                                <div class="rounded border-l-4 border-[#F59E0B] bg-[#FEF3C7] px-3 py-2.5">
                                    <div class="h-2.5 w-40 rounded bg-[#E3B94F]"></div>
                                    <div class="mt-2 h-2 w-20 rounded bg-[#EFD88F]"></div>
                                </div>

                                <div class="rounded border-l-4 border-[#F59E0B] bg-[#FEF3C7] px-3 py-2.5">
                                    <div class="h-2.5 w-36 rounded bg-[#E3B94F]"></div>
                                    <div class="mt-2 h-2 w-24 rounded bg-[#EFD88F]"></div>
                                </div>

                                <div class="rounded border-l-4 border-[#3B82F6] bg-[#E0E7FF] px-3 py-2.5">
                                    <div class="h-2.5 w-48 rounded bg-[#8FA2E8]"></div>
                                    <div class="mt-2 h-2 w-24 rounded bg-[#B9C5EF]"></div>
                                </div>

                                <div class="rounded border-l-4 border-[#F59E0B] bg-[#FEF3C7] px-3 py-2.5">
                                    <div class="h-2.5 w-44 rounded bg-[#E3B94F]"></div>
                                    <div class="mt-2 h-2 w-20 rounded bg-[#EFD88F]"></div>
                                </div>
                            </div>

                            <span class="sr-only">No coverage data yet.</span>
                        </div>
                    </article>
                </section>

            </main>

    <!--
        Event modals (frontend-only).
        Each secondary stat card opens its role's modal. Rows come from
        $modalEvents; each row's View More links to the My Trainings page.
        An empty role shows the "No events found for this role" state.
    -->
    @foreach ($secondaryStats as $stat)
        <div
            id="eventModal-{{ $stat['modal'] }}"
            data-modal
            class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        >
            <div class="flex min-h-full items-center justify-center">
                <div
                    class="modal-panel w-full max-w-[720px] rounded-xl border-[4px] border-[#1A237E] bg-white shadow-2xl focus:outline-none"
                    role="dialog"
                    aria-modal="true"
                    aria-labelledby="eventModalTitle-{{ $stat['modal'] }}"
                    tabindex="-1"
                >
                    <div class="p-6">
                        <div class="flex items-center justify-between gap-4">
                            <h2
                                id="eventModalTitle-{{ $stat['modal'] }}"
                                class="text-[21px] font-bold text-black"
                            >
                                {{ $stat['modal_title'] }}
                            </h2>

                            <button
                                type="button"
                                data-modal-close
                                class="event-modal-close flex h-4 w-4 shrink-0 cursor-pointer items-center justify-center
                                       text-[#1B2559] focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#1A237E]/40"
                                aria-label="Close {{ $stat['modal_title'] }}"
                            >
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>

                        <div class="mt-4 overflow-x-auto rounded-lg border border-[#F4F7FE]">
                            <table class="w-full">
                                <thead class="bg-[#F4F7FE]">
                                    <tr>
                                        <th scope="col" class="h-9 px-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Event</th>
                                        <th scope="col" class="h-9 px-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                                        <th scope="col" class="h-9 px-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                        <th scope="col" class="h-9 px-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($modalEvents[$stat['modal']] ?? [] as $event)
                                        <tr class="border-t border-[#F4F7FE]">
                                            <td class="px-3 py-3">
                                                <p class="text-[13px] font-bold leading-[1.125rem] text-[#1B2559]">
                                                    {{ $event['title'] }}
                                                </p>

                                                @if (! empty($event['category']))
                                                    <p class="text-[11px] leading-[16px] text-slate-500">
                                                        {{ $event['category'] }}
                                                    </p>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-[13px] leading-[1.125rem] text-[#1B2559]">
                                                {{ $event['venue'] }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-3 text-[13px] leading-[1.125rem] text-[#1B2559]">
                                                {{ $event['date'] }}
                                            </td>
                                            <td class="px-3 py-3">
                                                <a
                                                    href="{{ $event['url'] ?? route('staff.my-trainings') }}"
                                                    class="inline-flex items-center justify-center whitespace-nowrap rounded
                                                           bg-[#4318FF] px-3.5 py-1.5 text-[11px] font-bold leading-none
                                                           text-white shadow-sm transition hover:bg-[#3510D6]
                                                           focus:outline-none focus-visible:ring-2
                                                           focus-visible:ring-[#4318FF]/40"
                                                >
                                                    View More
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-3.5 text-center text-[13px] leading-[1.125rem] text-[#1B2559]">
                                                No events found for this role
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const welcomeHeading = document.getElementById('welcomeHeading');

            if (welcomeHeading && !welcomeHeading.dataset.authenticatedName) {
                try {
                    const displayName = sessionStorage.getItem('sdu-stms:display-name');

                    if (displayName) {
                        welcomeHeading.textContent = `Welcome, ${displayName}`;
                    }
                } catch {
                    // Keep the default heading when browser storage is unavailable.
                }
            }

            const modalCards = [...document.querySelectorAll('[data-event-modal]')];
            const modals = [...document.querySelectorAll('[data-modal]')];
            let activeModal = null;
            let modalTrigger = null;

            const openModal = (modal, trigger) => {
                if (!modal) {
                    return;
                }

                if (activeModal && activeModal !== modal) {
                    closeModal(activeModal);
                }

                modalTrigger = trigger || document.activeElement;
                activeModal = modal;
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');

                const focusTarget = modal.querySelector('[role="dialog"]') || modal;
                focusTarget.focus();
            };

            const closeModal = (modal) => {
                if (!modal) {
                    return;
                }

                modal.classList.add('hidden');

                if (activeModal === modal) {
                    activeModal = null;
                    document.body.classList.remove('overflow-hidden');

                    if (modalTrigger && document.contains(modalTrigger)) {
                        modalTrigger.focus();
                    }

                    modalTrigger = null;
                }
            };

            // Event cards open their matching modal (mouse + keyboard).
            modalCards.forEach((card) => {
                const modal = document.getElementById(card.dataset.eventModal);

                if (!modal) {
                    return;
                }

                const open = () => openModal(modal, card);

                card.addEventListener('click', open);
                card.addEventListener('keydown', (event) => {
                    if (event.key === 'Enter' || event.key === ' ') {
                        event.preventDefault();
                        open();
                    }
                });
            });

            modals.forEach((modal) => {
                const panel = modal.querySelector('[role="dialog"]');

                // Close button.
                modal.querySelectorAll('[data-modal-close]').forEach((element) => {
                    element.addEventListener('click', () => closeModal(modal));
                });

                // Backdrop click (anywhere outside the white panel).
                modal.addEventListener('click', (event) => {
                    if (panel && !panel.contains(event.target)) {
                        closeModal(modal);
                    }
                });

                // Keep Tab focus inside the open dialog.
                modal.addEventListener('keydown', (event) => {
                    if (event.key !== 'Tab') {
                        return;
                    }

                    const focusable = [...modal.querySelectorAll(
                        'a[href], button:not([disabled]), input:not([disabled]), ' +
                        'select:not([disabled]), textarea:not([disabled]), ' +
                        '[tabindex]:not([tabindex="-1"])'
                    )].filter((element) => element.getClientRects().length > 0);

                    if (focusable.length === 0) {
                        return;
                    }

                    const first = focusable[0];
                    const last = focusable[focusable.length - 1];

                    if (event.shiftKey && (document.activeElement === first || document.activeElement === panel)) {
                        event.preventDefault();
                        last.focus();
                    } else if (!event.shiftKey && document.activeElement === last) {
                        event.preventDefault();
                        first.focus();
                    }
                });
            });

            window.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && activeModal) {
                    closeModal(activeModal);
                }
            });
        });
    </script>
@endpush
