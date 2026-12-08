@extends('layouts.unit-director')

@php
    $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

    // Frontend preview data for the Director directories.
    $offices = [
        [
            'code' => 'ACCA',
            'logo' => 'images/offices/ACCA Logo.png',
            'color' => '#F59E0B',
            'head' => 'Fernando J. Mercado',
            'staff' => [
                ['name' => 'Fernando J. Mercado', 'role' => 'Office Head', 'facilitated' => 2, 'participated' => 1, 'organized' => 3, 'speaker' => 0],
            ],
        ],
        [
            'code' => 'ACES',
            'logo' => 'images/offices/ACES Logo.png',
            'color' => '#10B981',
            'head' => 'Mark Anthony S. Joven',
            'staff' => [],
        ],
        [
            'code' => 'ACLG',
            'logo' => 'images/offices/ACLG Logo.png',
            'color' => '#EF4444',
            'head' => 'Jasmine Rose L. Aquino',
            'staff' => [],
        ],
        [
            'code' => 'APC',
            'logo' => 'images/offices/APC Logo.png',
            'color' => '#06B6D4',
            'head' => 'Joshua Emmanuel R. Cruz',
            'staff' => [],
        ],
        [
            'code' => 'CCES',
            'logo' => 'images/offices/CCES Logo.png',
            'color' => '#8B5CF6',
            'head' => 'Allan Christopher M. Torres',
            'staff' => [],
        ],
        [
            'code' => 'ALTEC',
            'logo' => 'images/offices/ALTEC Logo.png',
            'color' => '#F97316',
            'head' => 'Michael Angelo G. Perez',
            'staff' => [],
        ],
    ];

    $trainingPool = [
        ['title' => 'Livelihood Program Design Workshop', 'category' => 'Peace Education & Advocacy', 'nature' => 'External', 'scope' => 'Regional', 'venue' => 'Community Learning Center'],
        ['title' => 'Leadership for Multi-Center Teams', 'category' => 'Cultural Heritage & Arts', 'nature' => 'Internal', 'scope' => 'Regional', 'venue' => 'Community Learning Center'],
        ['title' => 'Digital Records and Analytics Training', 'category' => 'Leadership & Governance', 'nature' => 'External', 'scope' => 'Regional', 'venue' => 'Computer Laboratory 2'],
        ['title' => 'Volunteer Coordination Fundamentals', 'category' => 'Other', 'nature' => 'Internal', 'scope' => 'Local', 'venue' => 'Community Learning Center'],
        ['title' => 'Stakeholder Engagement Simulation', 'category' => 'Project Management', 'nature' => 'External', 'scope' => 'Regional', 'venue' => 'SDU Function Room'],
        ['title' => 'Program Evaluation in Practice', 'category' => 'Environmental Stewardship', 'nature' => 'Internal', 'scope' => 'Regional', 'venue' => 'SDU Conference Hall'],
        ['title' => 'Data Privacy Orientation', 'category' => 'Leadership & Governance', 'nature' => 'Internal', 'scope' => 'Regional', 'venue' => 'SDU Training Room'],
        ['title' => 'Green Office Practices Seminar', 'category' => 'Environmental Stewardship', 'nature' => 'External', 'scope' => 'Regional', 'venue' => 'SDU Function Room'],
    ];

    $trainingDates = ['Jun 3, 2026', 'Jul 10, 2024', 'Aug 17, 2025', 'Sep 24, 2026', 'Oct 4, 2024', 'Nov 11, 2025', 'Feb 5, 2026'];
    $trainingRoles = ['Documenter', 'Organizer', 'Facilitator', 'Participant', 'Speaker'];

    foreach ($offices as $officeIndex => &$office) {
        foreach ($office['staff'] as &$staffMember) {
            $staffMember['total'] = $staffMember['facilitated']
                + $staffMember['participated']
                + $staffMember['organized']
                + $staffMember['speaker'];
        }
        unset($staffMember);

        $office['trainings'] = [];

        if ($office['staff'] !== []) {
            $training = $trainingPool[$officeIndex % count($trainingPool)];
            $member = $office['staff'][0];

            $office['trainings'][] = $training + [
                'staff' => $member['name'],
                'date' => $trainingDates[$officeIndex % count($trainingDates)],
                'role' => $trainingRoles[$officeIndex % count($trainingRoles)],
            ];
        }
    }
    unset($office);
@endphp

@section('title', 'Directories | SDU-STMS')

@push('styles')
    @vite('resources/css/unit-director/directories.css')
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-unit-director-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Directories
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Browse offices, staff, and detailed training records.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <article id="directoryCard" class="rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="directory-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                        Office Directories
                    </h2>
                    <p class="mt-1 text-[12px] leading-snug text-slate-500">
                        Select an office card to view office head and staff records.
                    </p>
                </div>

                <div class="no-print flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <label for="directoryAcademicYear" class="sr-only">Academic year</label>

                        <select
                            id="directoryAcademicYear"
                            class="h-9 w-[185px] max-w-full appearance-none rounded-lg border border-[#1A237E] bg-white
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

                    <button
                        type="button"
                        id="directoryExportOpen"
                        aria-haspopup="dialog"
                        aria-controls="directoryExportModal"
                        class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                               font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                        Print / Export
                    </button>
                </div>
            </div>

            <!-- Office filters -->
            <div class="directory-office-grid mt-4" role="group" aria-label="Offices">
                @foreach ($offices as $office)
                    <button
                        type="button"
                        data-office-tab="{{ $office['code'] }}"
                        aria-controls="officePanel-{{ $office['code'] }}"
                        aria-pressed="false"
                        class="directory-office-card flex min-h-[88px] items-center gap-2 rounded-xl
                               px-3 py-2.5 text-left shadow-sm focus:outline-none sm:min-h-[104px] sm:gap-3
                               sm:px-4 sm:py-3.5 focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                        style="--office-color: {{ $office['color'] }}"
                    >
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-slate-100 bg-slate-50 p-1.5 sm:h-14 sm:w-14 sm:p-2">
                            <img
                                src="{{ asset($office['logo']) }}"
                                alt=""
                                class="h-full w-full object-contain"
                                loading="lazy"
                            >
                        </span>
                        <span class="flex min-w-0 flex-1 flex-col items-start">
                            <span class="text-[15px] font-extrabold uppercase leading-tight tracking-wide">
                                {{ $office['code'] }}
                            </span>
                            <span class="directory-office-subtitle mt-1 text-[15px] font-semibold leading-tight text-slate-500">
                                Office staff
                            </span>
                        </span>
                        <span class="directory-office-count flex h-9 min-w-9 shrink-0 items-center justify-center rounded-full bg-slate-100 px-2 text-[15px] font-bold leading-none text-[#1B2559] sm:h-10 sm:min-w-10 sm:px-2.5">
                                {{ count($office['staff']) }}
                        </span>
                    </button>
                @endforeach
            </div>

            <section id="officePanelPrompt" class="mt-4" aria-label="Office records">
                <div class="overflow-hidden rounded-lg border border-slate-200">
                    <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold leading-snug text-[#1B2559]">
                        Office Head: -
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[880px] border-collapse text-left">
                            <thead class="bg-[#F4F7FE]">
                                <tr>
                                    <th scope="col" class="h-9 w-[24%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                    <th scope="col" class="h-9 w-[14%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Total Trainings</th>
                                    <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Facilitated</th>
                                    <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Participated</th>
                                    <th scope="col" class="h-9 w-[10%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Organized</th>
                                    <th scope="col" class="h-9 w-[9%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Speaker</th>
                                    <th scope="col" class="h-9 w-[27%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-[12px] text-slate-500">
                                        Select an office card above to view staff records.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold leading-snug text-[#1B2559]">
                        Office Training Details
                    </div>
                    <div class="overflow-x-auto">
                        <div class="directory-scroll max-h-[320px] overflow-y-auto">
                            <table class="w-full min-w-[1000px] border-collapse text-left">
                                <thead>
                                    <tr>
                                        <th scope="col" class="sticky top-0 z-10 w-[16%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Staff</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[22%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training / Event</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[10%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[10%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[16%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[8%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Nature</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[8%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Scope</th>
                                        <th scope="col" class="sticky top-0 z-10 w-[14%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="8" class="px-4 py-8 text-center text-[12px] text-slate-500">
                                            Select an office card above to view training details.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Office records -->
            @foreach ($offices as $office)
                <section
                    id="officePanel-{{ $office['code'] }}"
                    data-office-panel="{{ $office['code'] }}"
                    role="region"
                    aria-label="{{ $office['code'] }} office records"
                    class="hidden mt-4"
                >
                    <!-- Staff records -->
                    <div class="overflow-hidden rounded-lg border border-slate-200">
                        <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold leading-snug text-[#1B2559]">
                            Office Head: {{ $office['head'] }} ({{ $office['code'] }})
                            <span class="mx-1.5 text-slate-400" aria-hidden="true">•</span>
                            Staff: {{ count($office['staff']) }}
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[880px] border-collapse text-left">
                                <thead class="bg-[#F4F7FE]">
                                    <tr>
                                        <th scope="col" class="h-9 w-[24%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                        <th scope="col" class="h-9 w-[14%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Total Trainings</th>
                                        <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Facilitated</th>
                                        <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Participated</th>
                                        <th scope="col" class="h-9 w-[10%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Organized</th>
                                        <th scope="col" class="h-9 w-[9%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Speaker</th>
                                        <th scope="col" class="h-9 w-[27%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($office['staff'] as $staff)
                                        <tr class="border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]">
                                            <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                                                {{ $staff['name'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['total'] }}</td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['facilitated'] }}</td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['participated'] }}</td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['organized'] }}</td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">{{ $staff['speaker'] }}</td>
                                            <td class="px-4 py-3.5">
                                                <div class="flex flex-nowrap items-center gap-1.5">
                                                    <button
                                                        type="button"
                                                        data-staff-info
                                                        data-office="{{ $office['code'] }}"
                                                        data-name="{{ $staff['name'] }}"
                                                        class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#4318FF] px-2.5
                                                               text-[10px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                    >
                                                        <i data-lucide="user-round" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                        View Staff Info
                                                    </button>

                                                    <button
                                                        type="button"
                                                        data-assign-training
                                                        data-office="{{ $office['code'] }}"
                                                        data-name="{{ $staff['name'] }}"
                                                        class="inline-flex h-8 items-center justify-center gap-1.5 whitespace-nowrap rounded-md bg-[#10B981] px-2.5
                                                               text-[10px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                                                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                                                    >
                                                        <i data-lucide="calendar-plus" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                                        Assign Training
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-8 text-center text-[12px] text-slate-500">
                                                No staff records for this office.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Office training details -->
                    <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                        <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold leading-snug text-[#1B2559]">
                            Office Training Details
                        </div>

                        <div class="overflow-x-auto">
                            <div class="directory-scroll max-h-[320px] overflow-y-auto">
                                <table class="w-full min-w-[1000px] border-collapse text-left">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="sticky top-0 z-10 w-[16%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Staff</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[22%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Training / Event</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[10%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[10%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[16%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[8%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Nature</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[8%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Scope</th>
                                            <th scope="col" class="sticky top-0 z-10 w-[14%] bg-[#F4F7FE] px-4 py-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Venue</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($office['trainings'] as $training)
                                            <tr class="border-t border-slate-200 transition-colors hover:bg-[#FAFBFF]">
                                                <td class="whitespace-nowrap px-4 py-3 text-[11px] font-bold text-[#1B2559]">{{ $training['staff'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['title'] }}</td>
                                                <td class="whitespace-nowrap px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['date'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['role'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['category'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['nature'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['scope'] }}</td>
                                                <td class="px-4 py-3 text-[11px] text-[#1B2559]">{{ $training['venue'] }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="px-4 py-8 text-center text-[12px] text-slate-500">
                                                    No training records for this office.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            @endforeach
        </article>
    </main>

    <!-- Staff info modal -->
    <div
        id="staffInfoModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[620px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="staffInfoTitle"
                tabindex="-1"
            >
                <div class="flex items-start justify-between gap-4 pr-10">
                    <div class="flex min-w-0 items-center gap-3">
                        <span
                            id="staffInfoInitials"
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#1A237E] text-[15px] font-bold text-white"
                            aria-hidden="true"
                        ></span>

                        <div class="min-w-0">
                            <h2 id="staffInfoTitle" class="text-[20px] font-bold leading-tight text-[#1B2559]">
                                Staff Information
                            </h2>
                            <p class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                                <span id="staffInfoRole" class="rounded-full bg-[#EEF2FF] px-2.5 py-0.5 text-[10px] font-bold text-[#1A237E]"></span>
                                <span id="staffInfoOffice"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <button
                    type="button"
                    data-modal-close
                    class="event-modal-close absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg
                           text-[#1B2559] transition hover:bg-[#F4F7FE] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close staff information"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <dl class="mt-5 grid grid-cols-2 gap-2 sm:grid-cols-5">
                    <div class="rounded-lg bg-[#F4F7FE] px-3 py-2.5">
                        <dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Total Trainings</dt>
                        <dd id="staffInfoTotal" class="mt-0.5 text-[20px] font-bold leading-none text-[#4318FF]">0</dd>
                    </div>
                    <div class="rounded-lg bg-[#F4F7FE] px-3 py-2.5">
                        <dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Facilitated</dt>
                        <dd id="staffInfoFacilitated" class="mt-0.5 text-[20px] font-bold leading-none text-[#1B2559]">0</dd>
                    </div>
                    <div class="rounded-lg bg-[#F4F7FE] px-3 py-2.5">
                        <dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Participated</dt>
                        <dd id="staffInfoParticipated" class="mt-0.5 text-[20px] font-bold leading-none text-[#1B2559]">0</dd>
                    </div>
                    <div class="rounded-lg bg-[#F4F7FE] px-3 py-2.5">
                        <dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Organized</dt>
                        <dd id="staffInfoOrganized" class="mt-0.5 text-[20px] font-bold leading-none text-[#1B2559]">0</dd>
                    </div>
                    <div class="rounded-lg bg-[#F4F7FE] px-3 py-2.5">
                        <dt class="text-[9px] font-bold uppercase tracking-wide text-slate-500">Speaker</dt>
                        <dd id="staffInfoSpeaker" class="mt-0.5 text-[20px] font-bold leading-none text-[#1B2559]">0</dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <h3 class="text-[12px] font-bold uppercase tracking-wide text-[#1B2559]">Training history</h3>
                    <ul id="staffInfoTrainings" class="mt-2 max-h-[220px] space-y-2 overflow-y-auto pr-1 directory-scroll"></ul>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        type="button"
                        data-modal-close
                        class="inline-flex h-9 items-center justify-center rounded-md border border-slate-300 bg-white px-4
                               text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-slate-400/40"
                    >
                        Close
                    </button>

                    <button
                        type="button"
                        id="staffInfoAssign"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#10B981] px-4
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="calendar-plus" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        Assign Training
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Assign training modal -->
    <div
        id="assignTrainingModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[560px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="assignTrainingTitle"
                tabindex="-1"
            >
                <h2 id="assignTrainingTitle" class="pr-10 text-[20px] font-bold leading-tight text-[#1B2559]">
                    Assign Training
                </h2>
                <p id="assignTrainingStaff" class="mt-1 text-[12px] font-bold text-slate-500"></p>

                <button
                    type="button"
                    data-modal-close
                    class="event-modal-close absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg
                           text-[#1B2559] transition hover:bg-[#F4F7FE] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close assign training"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <form id="assignTrainingForm" class="mt-5">
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="assignTrainingName" class="text-[11px] font-bold text-[#1B2559]">Training / Event</label>
                            <div class="relative mt-1.5">
                                <select
                                    id="assignTrainingName"
                                    class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-9
                                           text-[12px] text-[#1B2559] shadow-sm transition focus:border-[#1A237E]
                                           focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    @foreach ($trainingPool as $training)
                                        <option value="{{ $training['title'] }}">{{ $training['title'] }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"></i>
                            </div>
                        </div>

                        <div>
                            <label for="assignTrainingDate" class="text-[11px] font-bold text-[#1B2559]">Date</label>
                            <input
                                type="date"
                                id="assignTrainingDate"
                                required
                                class="mt-1.5 h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-[12px]
                                       text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                                       focus:ring-2 focus:ring-[#1A237E]/20"
                            >
                        </div>

                        <div>
                            <label for="assignTrainingRole" class="text-[11px] font-bold text-[#1B2559]">Role</label>
                            <div class="relative mt-1.5">
                                <select
                                    id="assignTrainingRole"
                                    class="h-10 w-full appearance-none rounded-lg border border-slate-300 bg-white pl-3 pr-9
                                           text-[12px] text-[#1B2559] shadow-sm transition focus:border-[#1A237E]
                                           focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    @foreach ($trainingRoles as $role)
                                        <option value="{{ $role }}">{{ $role }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#1B2559]"></i>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="assignTrainingNotes" class="text-[11px] font-bold text-[#1B2559]">
                                Notes <span class="font-normal text-slate-400">(optional)</span>
                            </label>
                            <textarea
                                id="assignTrainingNotes"
                                rows="3"
                                class="mt-1.5 w-full resize-y rounded-lg border border-slate-300 bg-white px-3 py-2 text-[12px]
                                       text-[#1B2559] shadow-sm transition focus:border-[#1A237E] focus:outline-none
                                       focus:ring-2 focus:ring-[#1A237E]/20"
                            ></textarea>
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end gap-2">
                        <button
                            type="button"
                            data-modal-close
                            class="inline-flex h-9 items-center justify-center rounded-md border border-slate-300 bg-white px-4
                                   text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-slate-400/40"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-md bg-[#10B981] px-4
                                   text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                   focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="calendar-check" class="h-3.5 w-3.5" aria-hidden="true"></i>
                            Assign Training
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Print / Export modal -->
    <div
        id="directoryExportModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="flex min-h-full items-center justify-center">
            <div
                class="modal-panel relative w-full max-w-[460px] rounded-xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl focus:outline-none sm:p-6"
                role="dialog"
                aria-modal="true"
                aria-labelledby="directoryExportTitle"
                tabindex="-1"
            >
                <h2 id="directoryExportTitle" class="pr-10 text-[20px] font-bold leading-tight text-[#1B2559]">
                    Print / Export
                </h2>
                <p class="mt-1 text-[12px] leading-snug text-slate-500">
                    Print the selected office directory or export its staff records as a CSV file.
                </p>

                <button
                    type="button"
                    data-modal-close
                    class="event-modal-close absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-lg
                           text-[#1B2559] transition hover:bg-[#F4F7FE] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#1A237E]/40 sm:right-4 sm:top-4"
                    aria-label="Close print and export"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>

                <div class="mt-5 grid gap-2">
                    <button
                        type="button"
                        id="directoryExportPrint"
                        class="flex h-10 items-center justify-center gap-2 rounded-lg bg-[#4318FF] px-4 text-[12px]
                               font-bold text-white shadow-sm transition hover:bg-[#3510D6] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    >
                        <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                        Print selected office
                    </button>

                    <button
                        type="button"
                        id="directoryExportCsv"
                        class="flex h-10 items-center justify-center gap-2 rounded-lg bg-[#10B981] px-4 text-[12px]
                               font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                    >
                        <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                        Export staff records (CSV)
                    </button>

                    <button
                        type="button"
                        data-modal-close
                        class="flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-4
                               text-[11px] font-bold text-slate-700 transition hover:bg-slate-50 focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-slate-400/40"
                    >
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Demo feedback toast -->
    <div
        id="directoryToast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 right-4 z-[60] hidden max-w-[320px] rounded-lg border border-[#10B981]
               bg-white px-4 py-3 text-[12px] font-bold text-[#1B2559] shadow-xl"
    ></div>
@endsection

@push('scripts')
    <script>
        (() => {
            const offices = @json($offices);
            const tabs = [...document.querySelectorAll('[data-office-tab]')];
            const panels = [...document.querySelectorAll('[data-office-panel]')];
            const promptPanel = document.getElementById('officePanelPrompt');
            const toast = document.getElementById('directoryToast');

            let activeOffice = null;
            let toastTimer = null;

            const showToast = (message) => {
                if (!toast) return;

                toast.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3200);
            };

            const selectOffice = (code, { focus = false } = {}) => {
                const tab = tabs.find((item) => item.dataset.officeTab === code);
                if (!tab) return;

                activeOffice = activeOffice === code ? null : code;

                tabs.forEach((item) => {
                    const active = activeOffice !== null && item.dataset.officeTab === activeOffice;

                    item.setAttribute('aria-pressed', String(active));
                });

                panels.forEach((panel) => {
                    panel.classList.toggle('hidden', activeOffice === null || panel.dataset.officePanel !== activeOffice);
                });
                promptPanel.classList.toggle('hidden', activeOffice !== null);

                if (focus) {
                    tab.focus({ preventScroll: true });
                }
            };

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => selectOffice(tab.dataset.officeTab));

                // Arrow-key navigation across the office cards.
                tab.addEventListener('keydown', (event) => {
                    const keys = ['ArrowRight', 'ArrowLeft', 'Home', 'End'];
                    if (!keys.includes(event.key)) return;

                    event.preventDefault();

                    let nextIndex = index;

                    if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                    if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                    if (event.key === 'Home') nextIndex = 0;
                    if (event.key === 'End') nextIndex = tabs.length - 1;

                    selectOffice(tabs[nextIndex].dataset.officeTab, { focus: true });
                });
            });

            // ----- Shared modal behavior -----
            const setupModal = (modal) => {
                if (!modal) return null;

                const panel = modal.querySelector('[role="dialog"]');
                let activeTrigger = null;

                const close = () => {
                    modal.classList.add('hidden');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('scroll-locked');

                    if (activeTrigger && document.contains(activeTrigger)) {
                        activeTrigger.focus({ preventScroll: true });
                    }

                    activeTrigger = null;
                };

                const open = (trigger) => {
                    activeTrigger = trigger || document.activeElement;

                    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                    document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);
                    document.body.classList.add('scroll-locked');

                    modal.classList.remove('hidden');
                    modal.setAttribute('aria-hidden', 'false');
                    panel?.focus({ preventScroll: true });
                };

                modal.querySelectorAll('[data-modal-close]').forEach((button) => {
                    button.addEventListener('click', close);
                });

                modal.addEventListener('click', (event) => {
                    if (panel && !panel.contains(event.target)) {
                        close();
                    }
                });

                modal.addEventListener('keydown', (event) => {
                    if (event.key !== 'Tab') return;

                    const focusable = [...modal.querySelectorAll(
                        'a[href], button:not([disabled]), input:not([disabled]), ' +
                        'select:not([disabled]), textarea:not([disabled]), ' +
                        '[tabindex]:not([tabindex="-1"])'
                    )].filter((element) => element.getClientRects().length > 0);

                    if (focusable.length === 0) return;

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

                window.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                        close();
                    }
                });

                return { open, close };
            };

            const staffInfoModal = setupModal(document.getElementById('staffInfoModal'));
            const assignModal = setupModal(document.getElementById('assignTrainingModal'));
            const exportModal = setupModal(document.getElementById('directoryExportModal'));

            // ----- Staff info -----
            const staffInfo = {
                initials: document.getElementById('staffInfoInitials'),
                title: document.getElementById('staffInfoTitle'),
                role: document.getElementById('staffInfoRole'),
                office: document.getElementById('staffInfoOffice'),
                total: document.getElementById('staffInfoTotal'),
                facilitated: document.getElementById('staffInfoFacilitated'),
                participated: document.getElementById('staffInfoParticipated'),
                organized: document.getElementById('staffInfoOrganized'),
                speaker: document.getElementById('staffInfoSpeaker'),
                trainings: document.getElementById('staffInfoTrainings'),
                assign: document.getElementById('staffInfoAssign'),
            };

            let infoSelection = null;

            const findStaff = (officeCode, name) => {
                const office = offices.find((item) => item.code === officeCode);
                const member = office?.staff.find((item) => item.name === name);

                return office && member ? { office, member } : null;
            };

            const openStaffInfo = (officeCode, name, trigger) => {
                const match = findStaff(officeCode, name);
                if (!match || !staffInfoModal) return;

                const { office, member } = match;
                const nameParts = member.name.split(/\s+/).filter(Boolean);
                const initials = (
                    (nameParts[0]?.[0] || '') + (nameParts.length > 1 ? nameParts[nameParts.length - 1][0] : '')
                ).toUpperCase();

                staffInfo.initials.textContent = initials;
                staffInfo.title.textContent = member.name;
                staffInfo.role.textContent = member.role;
                staffInfo.office.textContent = `${office.code} Office`;
                staffInfo.total.textContent = member.total;
                staffInfo.facilitated.textContent = member.facilitated;
                staffInfo.participated.textContent = member.participated;
                staffInfo.organized.textContent = member.organized;
                staffInfo.speaker.textContent = member.speaker;
                staffInfo.trainings.replaceChildren();

                const history = office.trainings.filter((training) => training.staff === member.name);

                if (history.length === 0) {
                    const empty = document.createElement('li');
                    empty.className = 'rounded-lg border border-dashed border-slate-300 px-3 py-4 text-center text-[11px] text-slate-500';
                    empty.textContent = 'No trainings recorded yet.';
                    staffInfo.trainings.append(empty);
                } else {
                    history.forEach((training) => {
                        const item = document.createElement('li');
                        item.className = 'rounded-lg border border-slate-200 bg-[#FAFBFF] px-3 py-2.5';

                        const title = document.createElement('p');
                        title.className = 'text-[12px] font-bold leading-snug text-[#1B2559]';
                        title.textContent = training.title;

                        const meta = document.createElement('p');
                        meta.className = 'mt-0.5 text-[10px] font-semibold uppercase tracking-wide text-slate-500';
                        meta.textContent = `${training.date} • ${training.role} • ${training.category}`;

                        item.append(title, meta);
                        staffInfo.trainings.append(item);
                    });
                }

                infoSelection = { officeCode: office.code, name: member.name };
                staffInfoModal.open(trigger);
            };

            document.querySelectorAll('[data-staff-info]').forEach((button) => {
                button.addEventListener('click', () => {
                    openStaffInfo(button.dataset.office, button.dataset.name, button);
                });
            });

            // ----- Assign training -----
            const assignForm = document.getElementById('assignTrainingForm');
            const assignStaff = document.getElementById('assignTrainingStaff');
            const assignDate = document.getElementById('assignTrainingDate');

            let assignSelection = null;

            const openAssign = (officeCode, name, trigger) => {
                const match = findStaff(officeCode, name);
                if (!match || !assignModal) return;

                assignSelection = { officeCode: match.office.code, name: match.member.name };
                assignStaff.textContent = `${match.member.name} • ${match.office.code} Office`;

                if (assignDate && !assignDate.value) {
                    assignDate.value = new Date().toISOString().slice(0, 10);
                }

                assignModal.open(trigger);
            };

            document.querySelectorAll('[data-assign-training]').forEach((button) => {
                button.addEventListener('click', () => {
                    openAssign(button.dataset.office, button.dataset.name, button);
                });
            });

            staffInfo.assign?.addEventListener('click', () => {
                if (!infoSelection) return;

                const { officeCode, name } = infoSelection;
                staffInfoModal?.close();
                openAssign(officeCode, name, document.getElementById('staffInfoAssign'));
            });

            assignForm?.addEventListener('submit', (event) => {
                event.preventDefault();

                const name = assignSelection?.name || 'staff member';
                assignModal?.close();
                showToast(`Training assigned to ${name}.`);

                if (assignDate) {
                    assignDate.value = '';
                }
            });

            // ----- Print / Export -----
            const exportOpen = document.getElementById('directoryExportOpen');

            exportOpen?.addEventListener('click', () => {
                exportModal?.open(exportOpen);
            });

            document.getElementById('directoryExportPrint')?.addEventListener('click', () => {
                exportModal?.close();
                window.print();
            });

            document.getElementById('directoryExportCsv')?.addEventListener('click', () => {
                const office = offices.find((item) => item.code === activeOffice);
                if (!office) return;

                const escapeValue = (value) => `"${String(value).replaceAll('"', '""')}"`;
                const csvRows = [
                    ['Name', 'Role', 'Total Trainings', 'Facilitated', 'Participated', 'Organized', 'Speaker'],
                    ...office.staff.map((member) => [
                        member.name,
                        member.role,
                        member.total,
                        member.facilitated,
                        member.participated,
                        member.organized,
                        member.speaker,
                    ]),
                ];

                const csv = csvRows.map((row) => row.map(escapeValue).join(',')).join('\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = `directory-${office.code}-staff.csv`;
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);

                exportModal?.close();
                showToast(`${office.code} staff records exported.`);
            });

        })();
    </script>
@endpush
