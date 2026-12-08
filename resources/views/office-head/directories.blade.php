@extends('layouts.office-head')

@php
    $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));
    $displayName = auth()->user()?->name ?? 'Carlos Miguel V. Tingson';

    $academicYears = ['2025-2026', '2026-2027', '2024-2025'];

    $staffDirectory = [
        [
            'name' => $displayName,
            'role' => 'Office Head',
            'total' => 6,
            'facilitated' => 0,
            'participated' => 0,
            'organized' => 3,
            'speaker' => 0,
        ],
        [
            'name' => 'Elena Mae R. Castro',
            'role' => 'Staff',
            'total' => 3,
            'facilitated' => 0,
            'participated' => 0,
            'organized' => 2,
            'speaker' => 0,
        ],
        [
            'name' => 'Gabriel H. Luna',
            'role' => 'Staff',
            'total' => 5,
            'facilitated' => 2,
            'participated' => 0,
            'organized' => 0,
            'speaker' => 0,
        ],
    ];

    $trainingDetails = [
        'Livelihood Program Design Workshop' => [
            'role' => 'Documenter',
            'category' => 'Peace Education & Advocacy',
            'nature' => 'External',
            'date' => 'Jun 3, 2026',
            'venue' => 'Community Learning Center',
            'scope' => '',
            'office' => $officeCode,
            'certificates' => [
                'Livelihood_Program_Design_Workshop_Proof_1_CompletionProof.pdf',
                'Livelihood_Program_Design_Workshop_Proof_2_Certificate.pdf',
                'Livelihood_Program_Design_Workshop_Proof_3_AttendanceSheet.jpg',
            ],
        ],
        'Leadership for Multi-Center Teams' => [
            'role' => 'Organizer',
            'category' => 'Cultural Heritage & Arts',
            'nature' => 'Internal',
            'date' => 'Jul 10, 2024',
            'venue' => 'Community Learning Center',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Leadership_for_Multi-Center_Teams_Proof_1_Certificate.pdf',
            ],
        ],
        'Digital Records and Analytics Training' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Mar 21, 2026',
            'venue' => 'Computer Laboratory 2',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Digital_Records_and_Analytics_Training_Proof_1_Certificate.pdf',
            ],
        ],
        'Volunteer Coordination Fundamentals' => [
            'role' => 'Organizer',
            'category' => 'Environmental Stewardship',
            'nature' => 'External',
            'date' => 'Sep 24, 2026',
            'venue' => 'Community Learning Center',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Volunteer_Coordination_Fundamentals_Proof_1_Certificate.pdf',
            ],
        ],
        'Stakeholder Engagement Simulation' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Apr 23, 2026',
            'venue' => 'SDU Function Room',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Stakeholder_Engagement_Simulation_Proof_1_Certificate.pdf',
            ],
        ],
        'Program Evaluation in Practice' => [
            'role' => 'Organizer',
            'category' => 'Leadership & Governance',
            'nature' => 'Internal',
            'date' => 'Nov 11, 2025',
            'venue' => 'SDU Conference Hall',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Program_Evaluation_in_Practice_Proof_1_Certificate.pdf',
            ],
        ],
        'Office Records Management Basics' => [
            'role' => 'Organizer',
            'category' => 'Leadership & Governance',
            'nature' => 'Internal',
            'date' => 'Feb 26, 2026',
            'venue' => 'SDU Training Room',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Office_Records_Management_Basics_Proof_1_Certificate.pdf',
            ],
        ],
        'Green Office Practices Seminar' => [
            'role' => 'Organizer',
            'category' => 'Environmental Stewardship',
            'nature' => 'External',
            'date' => 'Mar 13, 2026',
            'venue' => 'SDU Function Room',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Green_Office_Practices_Seminar_Proof_1_Certificate.pdf',
            ],
        ],
        'Effective Communication Workshop' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Apr 17, 2026',
            'venue' => 'SDU Conference Hall',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Effective_Communication_Workshop_Proof_1_Certificate.pdf',
            ],
        ],
        'Data Privacy Orientation' => [
            'role' => 'Facilitator',
            'category' => 'Leadership & Governance',
            'nature' => 'Internal',
            'date' => 'Feb 05, 2026',
            'venue' => 'SDU Conference Hall',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Data_Privacy_Orientation_Proof_1_Certificate.pdf',
            ],
        ],
        'Cybersecurity Awareness Session' => [
            'role' => 'Facilitator',
            'category' => 'Environmental Stewardship',
            'nature' => 'Internal',
            'date' => 'Mar 11, 2026',
            'venue' => 'Computer Laboratory 1',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Cybersecurity_Awareness_Session_Proof_1_Certificate.pdf',
            ],
        ],
        'Student Services Forum' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Mar 27, 2026',
            'venue' => 'SDU Function Room',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Student_Services_Forum_Proof_1_Certificate.pdf',
            ],
        ],
        'Records Digitization Workshop' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'Apr 15, 2026',
            'venue' => 'Computer Laboratory 2',
            'scope' => 'Local',
            'office' => $officeCode,
            'certificates' => [
                'Records_Digitization_Workshop_Proof_1_Certificate.pdf',
            ],
        ],
        'Annual Planning Retreat' => [
            'role' => 'Documenter',
            'category' => 'Other',
            'nature' => 'Internal',
            'date' => 'May 08, 2026',
            'venue' => 'SDU Training Room',
            'scope' => 'Regional',
            'office' => $officeCode,
            'certificates' => [
                'Annual_Planning_Retreat_Proof_1_Certificate.pdf',
            ],
        ],
    ];

    $staffDetails = [
        $displayName => [
            'defaultEvent' => 'Leadership for Multi-Center Teams',
            'roles' => [
                ['role' => 'Facilitator', 'count' => 0, 'events' => []],
                ['role' => 'Participant', 'count' => 0, 'events' => []],
                ['role' => 'Organizer', 'count' => 3, 'events' => [
                    'Leadership for Multi-Center Teams',
                    'Volunteer Coordination Fundamentals',
                    'Program Evaluation in Practice',
                ]],
                ['role' => 'Speaker', 'count' => 0, 'events' => []],
            ],
            'categories' => [
                ['category' => 'Cultural Heritage & Arts', 'count' => 1, 'events' => ['Leadership for Multi-Center Teams']],
                ['category' => 'Environmental Stewardship', 'count' => 1, 'events' => ['Volunteer Coordination Fundamentals']],
                ['category' => 'Leadership & Governance', 'count' => 1, 'events' => ['Program Evaluation in Practice']],
                ['category' => 'Other', 'count' => 1, 'events' => ['Digital Records and Analytics Training']],
            ],
            'trainings' => [
                ['title' => 'Livelihood Program Design Workshop', 'role' => 'Documenter'],
                ['title' => 'Leadership for Multi-Center Teams', 'role' => 'Organizer'],
                ['title' => 'Digital Records and Analytics Training', 'role' => 'Documenter'],
                ['title' => 'Volunteer Coordination Fundamentals', 'role' => 'Organizer'],
                ['title' => 'Stakeholder Engagement Simulation', 'role' => 'Documenter'],
                ['title' => 'Program Evaluation in Practice', 'role' => 'Organizer'],
            ],
        ],
        'Elena Mae R. Castro' => [
            'defaultEvent' => 'Office Records Management Basics',
            'roles' => [
                ['role' => 'Facilitator', 'count' => 0, 'events' => []],
                ['role' => 'Participant', 'count' => 0, 'events' => []],
                ['role' => 'Organizer', 'count' => 2, 'events' => [
                    'Office Records Management Basics',
                    'Green Office Practices Seminar',
                ]],
                ['role' => 'Speaker', 'count' => 0, 'events' => []],
            ],
            'categories' => [
                ['category' => 'Cultural Heritage & Arts', 'count' => 0, 'events' => []],
                ['category' => 'Environmental Stewardship', 'count' => 1, 'events' => ['Green Office Practices Seminar']],
                ['category' => 'Leadership & Governance', 'count' => 1, 'events' => ['Office Records Management Basics']],
                ['category' => 'Other', 'count' => 1, 'events' => ['Effective Communication Workshop']],
            ],
            'trainings' => [
                ['title' => 'Office Records Management Basics', 'role' => 'Organizer'],
                ['title' => 'Green Office Practices Seminar', 'role' => 'Organizer'],
                ['title' => 'Effective Communication Workshop', 'role' => 'Documenter'],
            ],
        ],
        'Gabriel H. Luna' => [
            'defaultEvent' => 'Data Privacy Orientation',
            'roles' => [
                ['role' => 'Facilitator', 'count' => 2, 'events' => [
                    'Data Privacy Orientation',
                    'Cybersecurity Awareness Session',
                ]],
                ['role' => 'Participant', 'count' => 0, 'events' => []],
                ['role' => 'Organizer', 'count' => 0, 'events' => []],
                ['role' => 'Speaker', 'count' => 0, 'events' => []],
            ],
            'categories' => [
                ['category' => 'Cultural Heritage & Arts', 'count' => 0, 'events' => []],
                ['category' => 'Environmental Stewardship', 'count' => 1, 'events' => ['Cybersecurity Awareness Session']],
                ['category' => 'Leadership & Governance', 'count' => 1, 'events' => ['Data Privacy Orientation']],
                ['category' => 'Other', 'count' => 3, 'events' => [
                    'Student Services Forum',
                    'Records Digitization Workshop',
                    'Annual Planning Retreat',
                ]],
            ],
            'trainings' => [
                ['title' => 'Data Privacy Orientation', 'role' => 'Facilitator'],
                ['title' => 'Cybersecurity Awareness Session', 'role' => 'Facilitator'],
                ['title' => 'Student Services Forum', 'role' => 'Documenter'],
                ['title' => 'Records Digitization Workshop', 'role' => 'Documenter'],
                ['title' => 'Annual Planning Retreat', 'role' => 'Documenter'],
            ],
        ],
    ];

    // Role badge colors (shared by PHP markup and the JS-rendered details panel).
    $roleChipClasses = [
        'Facilitator' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
        'Participant' => 'bg-sky-50 text-sky-700 ring-sky-200',
        'Organizer' => 'bg-violet-50 text-violet-700 ring-violet-200',
        'Speaker' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'Documenter' => 'bg-slate-100 text-slate-700 ring-slate-200',
    ];
    $defaultChip = 'bg-slate-100 text-slate-700 ring-slate-200';
@endphp

@section('title', 'Directories | SDU-STMS')

@push('styles')
    @vite('resources/css/office-head/directories.css')
@endpush

@section('content')
    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-office-head-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Directories
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        {{ $officeCode }} staff records and training history for your unit (same layout as Director directories, scoped to your office).
                    </p>
                </div>
            </div>

            <div class="ml-auto flex w-full shrink-0 flex-wrap items-center justify-end gap-2 sm:mr-11 lg:w-auto">
                <button
                    type="button"
                    data-send-notification-open
                    aria-haspopup="dialog"
                    class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#64748B] px-3.5 text-[11px]
                           font-bold text-white shadow-sm transition hover:bg-[#475569] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#64748B]/40"
                >
                    <i data-lucide="send" class="h-4 w-4" aria-hidden="true"></i>
                    Send Notification
                    <i data-lucide="chevron-down" class="h-3.5 w-3.5"></i>
                </button>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-10 pt-6 sm:px-6 lg:px-8">
        <div id="directoryView">
            <section aria-labelledby="directory-heading">
                <article class="print-card rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 id="directory-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                                {{ $officeCode }} Staff Directory
                            </h2>
                            <p class="mt-1 text-[12px] leading-snug text-[#1B2559]">
                                Staff list follows the global period filter. Use View Staff Info for details.
                            </p>
                        </div>

                        <div class="no-print flex flex-wrap items-center gap-2">
                            <div class="relative">
                                <label for="directoryAcademicYear" class="sr-only">Academic year</label>

                                <select
                                    id="directoryAcademicYear"
                                    class="h-9 w-[210px] appearance-none rounded-lg border border-[#1A237E] bg-white
                                           pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                           focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                >
                                    <option value="full-year" selected>Full Year</option>
                                    <option value="first">1st Semester (Aug - Dec)</option>
                                    <option value="second">2nd Semester (Jan - May)</option>
                                </select>

                                <i
                                    data-lucide="chevron-down"
                                    class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                                ></i>
                            </div>

                            <button
                                type="button"
                                id="directoryPrintExportButton"
                                aria-haspopup="dialog"
                                aria-controls="directoryPrintExportModal"
                                aria-expanded="false"
                                class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                       font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                            >
                                <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                                Print / Export
                            </button>
                        </div>
                    </div>

                    <div
                        id="directoryPrintExportModal"
                        class="no-print fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="directoryPrintExportTitle"
                        aria-describedby="directoryPrintExportDescription"
                        aria-hidden="true"
                    >
                        <div
                            data-directory-export-panel
                            tabindex="-1"
                            class="w-full max-w-sm rounded-2xl border-[3px] border-[#1A237E] bg-white p-5 shadow-2xl"
                        >
                            <div class="flex items-start justify-between gap-4">
                                <div class="min-w-0">
                                    <h2 id="directoryPrintExportTitle" class="text-[16px] font-bold text-[#1B2559]">
                                        Print / Export Directory
                                    </h2>
                                    <p id="directoryPrintExportDescription" class="mt-2 text-[12px] leading-snug text-slate-600">
                                        Print or export your {{ $officeCode }} directory for
                                        <strong id="directoryExportPeriod" class="font-semibold text-[#1B2559]">Full Year</strong>.
                                    </p>
                                </div>
                                <button
                                    type="button"
                                    data-directory-export-close
                                    aria-label="Close print and export dialog"
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-500
                                           transition-colors hover:bg-slate-100 hover:text-slate-700 focus:outline-none
                                           focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                >
                                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                                </button>
                            </div>

                            <div class="mt-3 inline-flex items-center gap-2 rounded-md border border-blue-100 bg-blue-50 px-2.5 py-1.5">
                                <i data-lucide="building-2" class="h-3.5 w-3.5 text-[#4318FF]" aria-hidden="true"></i>
                                <span class="text-[11px] font-bold text-[#1B2559]">{{ $officeCode }}</span>
                                <span class="text-[10px] text-slate-500">Current office</span>
                            </div>

                            <div class="mt-5 flex flex-wrap justify-end gap-2">
                                <button
                                    type="button"
                                    data-directory-export-close
                                    class="inline-flex h-8 items-center justify-center rounded-md border border-slate-300
                                           bg-white px-3 text-[11px] font-semibold text-slate-700 transition
                                           hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400/40"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="button"
                                    id="directoryPrintButton"
                                    class="inline-flex h-8 items-center justify-center gap-1.5 rounded-md bg-[#4318FF] px-3
                                           text-[11px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                >
                                    <i data-lucide="printer" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    Print
                                </button>
                                <button
                                    type="button"
                                    id="directoryExportButton"
                                    class="inline-flex h-8 items-center justify-center gap-1.5 rounded-md bg-[#10B981] px-3
                                           text-[11px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                                >
                                    <i data-lucide="download" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                    Export Excel
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 overflow-hidden rounded-lg border border-slate-200">
                        <div class="border-b border-slate-200 px-4 py-3 text-[13px] font-bold text-[#1B2559]">
                            Office Head: {{ $displayName }} ({{ $officeCode }})<span class="mx-1.5 text-slate-400" aria-hidden="true">•</span>Staff: {{ count($staffDirectory) }}
                        </div>

                        <div class="overflow-x-auto">
                            <table class="print-table w-full min-w-[820px] border-collapse text-left">
                                <thead class="bg-[#F4F7FE]">
                                    <tr>
                                        <th scope="col" class="h-9 w-[25%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Name</th>
                                        <th scope="col" class="h-9 w-[15%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Total Trainings</th>
                                        <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Faci</th>
                                        <th scope="col" class="h-9 w-[8%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Parti</th>
                                        <th scope="col" class="h-9 w-[11%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Organize</th>
                                        <th scope="col" class="h-9 w-[10%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Speaker</th>
                                        <th scope="col" class="h-9 w-[13%] px-4 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($staffDirectory as $staffIndex => $staff)
                                        <tr
                                            data-directory-row
                                            data-name="{{ $staff['name'] }}"
                                            data-role="{{ $staff['role'] }}"
                                            data-total="{{ $staff['total'] }}"
                                            data-facilitated="{{ $staff['facilitated'] }}"
                                            data-participated="{{ $staff['participated'] }}"
                                            data-organized="{{ $staff['organized'] }}"
                                            data-speaker="{{ $staff['speaker'] }}"
                                            class="border-t border-slate-200"
                                        >
                                            <td class="px-4 py-3.5 text-[12px] font-bold text-[#1B2559]">
                                                {{ $staff['name'] }}
                                            </td>
                                            <td data-cell="total" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['total'] }}
                                            </td>
                                            <td data-cell="facilitated" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['facilitated'] }}
                                            </td>
                                            <td data-cell="participated" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['participated'] }}
                                            </td>
                                            <td data-cell="organized" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['organized'] }}
                                            </td>
                                            <td data-cell="speaker" class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['speaker'] }}
                                            </td>
                                            <td class="px-4 py-3.5">
                                                <button
                                                    type="button"
                                                    data-staff-info-open
                                                    data-staff-index="{{ $staffIndex }}"
                                                    aria-controls="staffDetailView"
                                                    class="inline-flex h-7 items-center justify-center gap-1 rounded-md bg-[#4318FF] px-2.5
                                                           text-[10px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                >
                                                    <i data-lucide="eye" class="h-3 w-3" aria-hidden="true"></i>
                                                    View Staff Info
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </article>
            </section>
        </div>

        {{-- ============================ STAFF DETAIL VIEW ============================ --}}
        <div id="staffDetailView" class="hidden">
            <div class="no-print mb-3">
                <button
                    type="button"
                    id="backToDirectoryButton"
                    class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-[#1A237E] bg-white
                           px-3.5 text-[11px] font-bold text-[#1A237E] shadow-sm transition hover:bg-[#F4F7FE]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30"
                >
                    <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
                    Back to Directory
                </button>
            </div>

            @foreach ($staffDirectory as $staffIndex => $staff)
                @php
                    $detail = $staffDetails[$staff['name']] ?? [
                        'defaultEvent' => null,
                        'roles' => [],
                        'categories' => [],
                        'trainings' => [],
                    ];

                    $nameParts = array_values(array_filter(preg_split('/\s+/', trim($staff['name']))));
                    $initials = strtoupper(
                        mb_substr($nameParts[0] ?? '?', 0, 1)
                        . (count($nameParts) > 1 ? mb_substr(end($nameParts), 0, 1) : '')
                    );

                    $stats = [
                        ['key' => 'total', 'label' => 'Total trainings', 'value' => $staff['total'], 'primary' => true],
                        ['key' => 'Facilitator', 'label' => 'Facilitated', 'value' => $staff['facilitated'], 'primary' => false],
                        ['key' => 'Participant', 'label' => 'Participated', 'value' => $staff['participated'], 'primary' => false],
                        ['key' => 'Organizer', 'label' => 'Organized', 'value' => $staff['organized'], 'primary' => false],
                        ['key' => 'Speaker', 'label' => 'Speaker', 'value' => $staff['speaker'], 'primary' => false],
                    ];

                    // Newest first, with each training's full info attached.
                    $trainings = collect($detail['trainings'])
                        ->map(fn ($t) => $t + ['info' => $trainingDetails[$t['title']] ?? []])
                        ->sortByDesc(fn ($t) => strtotime($t['info']['date'] ?? '') ?: 0)
                        ->values();

                    $roleCounts = $trainings->countBy('role');

                    $breakdowns = [
                        'roles' => [
                            'tab' => 'By role',
                            'hint' => 'How this person took part. Select an event to open it in Joined trainings.',
                            'accent' => 'border-l-[#10B981]',
                            'items' => collect($detail['roles'])->map(fn ($r) => ['name' => $r['role'], 'count' => $r['count'], 'events' => $r['events']])->all(),
                        ],
                        'categories' => [
                            'tab' => 'By category',
                            'hint' => 'The topics covered. Select an event to open it in Joined trainings.',
                            'accent' => 'border-l-[#8B5CF6]',
                            'items' => collect($detail['categories'])->map(fn ($c) => ['name' => $c['category'], 'count' => $c['count'], 'events' => $c['events']])->all(),
                        ],
                    ];

                    $tabs = [
                        ['key' => 'trainings', 'label' => 'Joined trainings', 'count' => $trainings->count()],
                        ['key' => 'roles', 'label' => 'By role', 'count' => null],
                        ['key' => 'categories', 'label' => 'By category', 'count' => null],
                    ];
                @endphp

                <section
                    data-staff-detail="{{ $staffIndex }}"
                    class="hidden"
                    aria-label="{{ $staff['name'] }} staff information"
                >
                    <article class="print-card rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
                        {{-- Profile header --}}
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div class="flex min-w-0 items-center gap-4">
                                <div
                                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#1A237E] text-[18px] font-bold text-white"
                                    aria-hidden="true"
                                >
                                    {{ $initials }}
                                </div>

                                <div class="min-w-0">
                                    <h2 class="text-[26px] font-bold leading-tight text-[#1B2559]">
                                        {{ $staff['name'] }}
                                    </h2>
                                    <p class="mt-1 flex flex-wrap items-center gap-2 text-[12px] text-slate-500">
                                        <span class="rounded-full bg-[#EEF2FF] px-2.5 py-0.5 text-[10px] font-bold text-[#1A237E]">
                                            {{ $staff['role'] }}
                                        </span>
                                        <span>{{ $officeCode }} Office</span>
                                    </p>
                                </div>
                            </div>

                            <div class="no-print flex flex-wrap items-center gap-2">
                                <div class="relative">
                                    <label for="staffYear-{{ $staffIndex }}" class="sr-only">Period for {{ $staff['name'] }}</label>

                                    <select
                                        id="staffYear-{{ $staffIndex }}"
                                        data-period-select
                                        class="h-9 w-[210px] appearance-none rounded-lg border border-[#1A237E] bg-white
                                               pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                               focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                    >
                                        <option value="full-year" selected>Full Year</option>
                                        <option value="first">1st Semester (Aug - Dec)</option>
                                        <option value="second">2nd Semester (Jan - May)</option>
                                    </select>

                                    <i
                                        data-lucide="chevron-down"
                                        class="pointer-events-none absolute right-2.5 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-[#1B2559]"
                                    ></i>
                                </div>

                                <button
                                    type="button"
                                    data-print-staff-info
                                    class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                           font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                           focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                                >
                                    <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                                    Print / Export Staff Info
                                </button>
                            </div>
                        </div>

                        {{-- Summary stats --}}
                        <dl class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                            @foreach ($stats as $stat)
                                <div
                                    class="rounded-lg border px-4 py-3 {{ $stat['primary'] ? 'border-[#1A237E] bg-[#1A237E] text-white' : 'border-slate-200 bg-[#F8FAFF] text-[#1B2559]' }} {{ $loop->first ? 'col-span-2 sm:col-span-3 lg:col-span-1' : '' }}"
                                >
                                    <dt class="text-[11px] font-semibold {{ $stat['primary'] ? 'text-white/80' : 'text-slate-500' }}">
                                        {{ $stat['label'] }}
                                    </dt>
                                    <dd data-stat="{{ $stat['key'] }}" data-primary="{{ $stat['primary'] ? 'true' : 'false' }}" class="mt-0.5 text-[24px] font-bold leading-none {{ (! $stat['primary'] && (int) $stat['value'] === 0) ? 'text-slate-400' : '' }}">
                                        {{ $stat['value'] }}
                                    </dd>
                                </div>
                            @endforeach
                        </dl>

                        {{-- Tabs --}}
                        <div class="no-print mt-6 border-b border-slate-200">
                            <div role="tablist" aria-label="Staff information sections" class="-mb-px flex gap-1 overflow-x-auto">
                                @foreach ($tabs as $tab)
                                    <button
                                        type="button"
                                        role="tab"
                                        id="tabbtn-{{ $tab['key'] }}-{{ $staffIndex }}"
                                        data-tab-btn
                                        data-tab-target="tab-{{ $tab['key'] }}-{{ $staffIndex }}"
                                        aria-controls="tab-{{ $tab['key'] }}-{{ $staffIndex }}"
                                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                        tabindex="{{ $loop->first ? '0' : '-1' }}"
                                        class="tab-btn {{ $loop->first ? 'is-active' : '' }} flex shrink-0 items-center gap-2 px-4 py-2.5 text-[12px] font-bold
                                               focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#4318FF]/40"
                                    >
                                        {{ $tab['label'] }}
                                        @if ($tab['count'] !== null)
                                            <span data-tab-count class="rounded-full bg-[#EEF2FF] px-2 py-0.5 text-[10px] font-bold text-[#1A237E]">{{ $tab['count'] }}</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- ============ TAB 1: JOINED TRAININGS ============ --}}
                        <div
                            id="tab-trainings-{{ $staffIndex }}"
                            role="tabpanel"
                            aria-labelledby="tabbtn-trainings-{{ $staffIndex }}"
                            data-tab-panel
                            class="mt-4"
                        >
                            <p class="mb-3 hidden text-[13px] font-bold text-[#1B2559] print:block">Joined trainings</p>

                            @if ($trainings->isEmpty())
                                <div class="rounded-lg border border-dashed border-slate-300 px-4 py-10 text-center">
                                    <p class="text-[12px] font-bold text-[#1B2559]">No trainings recorded</p>
                                    <p class="mt-1 text-[11px] text-slate-500">Trainings this person joins will appear here.</p>
                                </div>
                            @else
                                <div class="no-print mb-3 flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter by role">
                                        @if ($roleCounts->count() > 1)
                                            <button
                                                type="button"
                                                data-filter=""
                                                aria-pressed="true"
                                                class="chip-btn is-active inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1
                                                       text-[11px] font-bold text-[#1B2559] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                            >
                                                All
                                                <span data-chip-count class="rounded-full bg-[#EEF2FF] px-1.5 text-[10px] text-[#1A237E]">{{ $trainings->count() }}</span>
                                            </button>

                                            @foreach ($roleCounts as $roleName => $roleTotal)
                                                <button
                                                    type="button"
                                                    data-filter="{{ $roleName }}"
                                                    aria-pressed="false"
                                                    class="chip-btn inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-3 py-1
                                                           text-[11px] font-bold text-[#1B2559] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                >
                                                    {{ $roleName }}
                                                    <span data-chip-count class="rounded-full bg-[#EEF2FF] px-1.5 text-[10px] text-[#1A237E]">{{ $roleTotal }}</span>
                                                </button>
                                            @endforeach
                                        @else
                                            <p class="text-[11px] text-slate-500">Newest first. Select a training to see its details and certificates.</p>
                                        @endif
                                    </div>

                                    <button
                                        type="button"
                                        data-toggle-all
                                        class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-[11px] font-bold text-[#4318FF] transition
                                               hover:bg-[#EEF2FF] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                    >
                                        <i data-lucide="chevrons-up-down" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        <span data-toggle-all-label>Expand all</span>
                                    </button>
                                </div>

                                @if ($roleCounts->count() > 1)
                                    <p class="no-print mb-3 text-[11px] text-slate-500">Newest first. Select a training to see its details and certificates.</p>
                                @endif

                                <div
                                    data-period-empty
                                    class="hidden rounded-lg border border-dashed border-slate-300 px-4 py-10 text-center"
                                >
                                    <p class="text-[12px] font-bold text-[#1B2559]">No trainings in this period</p>
                                    <p class="mt-1 text-[11px] text-slate-500">Choose another period to see this person's trainings.</p>
                                </div>

                                <ul class="space-y-2">
                                    @foreach ($trainings as $training)
                                        @php
                                            $info = $training['info'];
                                            $chip = $roleChipClasses[$training['role']] ?? $defaultChip;
                                            $panelId = 'training-panel-'.$staffIndex.'-'.$loop->index;
                                            $month = ! empty($info['date']) ? (int) date('n', strtotime($info['date'])) : 0;
                                            $fields = [
                                                ['icon' => 'calendar', 'label' => 'Date', 'value' => $info['date'] ?? ''],
                                                ['icon' => 'map-pin', 'label' => 'Venue', 'value' => $info['venue'] ?? ''],
                                                ['icon' => 'tag', 'label' => 'Category', 'value' => $info['category'] ?? ''],
                                                ['icon' => 'users', 'label' => 'Nature', 'value' => $info['nature'] ?? ''],
                                                ['icon' => 'globe', 'label' => 'Scope', 'value' => $info['scope'] ?? ''],
                                            ];
                                            $certificates = $info['certificates'] ?? [];
                                        @endphp

                                        <li
                                            data-training-item
                                            data-title="{{ $training['title'] }}"
                                            data-role="{{ $training['role'] }}"
                                            data-month="{{ $month }}"
                                            class="acc-item overflow-hidden rounded-lg border border-slate-200 bg-white"
                                        >
                                            <button
                                                type="button"
                                                data-training-toggle
                                                aria-expanded="false"
                                                aria-controls="{{ $panelId }}"
                                                class="flex w-full items-center gap-3 px-4 py-3 text-left transition hover:bg-[#F8FAFF]
                                                       focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#4318FF]/40"
                                            >
                                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#F4F7FE] text-[#1A237E]" aria-hidden="true">
                                                    <i data-lucide="graduation-cap" class="h-4 w-4"></i>
                                                </span>

                                                <span class="min-w-0 flex-1">
                                                    <span class="block text-[13px] font-bold leading-snug text-[#1B2559] sm:truncate">{{ $training['title'] }}</span>
                                                    <span class="mt-0.5 block text-[11px] text-slate-500">
                                                        {{ $info['date'] ?? '—' }}
                                                        @if (! empty($info['venue']))
                                                            <span class="mx-1 text-slate-300" aria-hidden="true">•</span>{{ $info['venue'] }}
                                                        @endif
                                                    </span>
                                                </span>

                                                <span class="hidden shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-bold ring-1 ring-inset sm:inline-block {{ $chip }}">
                                                    {{ $training['role'] }}
                                                </span>

                                                <i
                                                    data-lucide="chevron-down"
                                                    data-chevron
                                                    class="h-4 w-4 shrink-0 text-slate-400 transition-transform"
                                                    aria-hidden="true"
                                                ></i>
                                            </button>

                                            <div
                                                id="{{ $panelId }}"
                                                data-training-panel
                                                class="hidden border-t border-slate-100 bg-[#FAFBFF] px-4 py-4"
                                            >
                                                <span class="mb-3 inline-block rounded-full px-2.5 py-0.5 text-[10px] font-bold ring-1 ring-inset sm:hidden {{ $chip }}">
                                                    {{ $training['role'] }}
                                                </span>

                                                <dl class="grid grid-cols-1 gap-2 sm:grid-cols-2 lg:grid-cols-3">
                                                    @foreach ($fields as $field)
                                                        <div class="flex items-start gap-2.5 rounded-md border border-slate-200 bg-white px-3 py-2.5">
                                                            <i data-lucide="{{ $field['icon'] }}" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-slate-400" aria-hidden="true"></i>
                                                            <div class="min-w-0">
                                                                <dt class="text-[10px] font-semibold text-slate-500">{{ $field['label'] }}</dt>
                                                                <dd class="mt-0.5 break-words text-[11.5px] font-bold text-[#1B2559]">{{ $field['value'] !== '' ? $field['value'] : '—' }}</dd>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </dl>

                                                <div class="mt-4">
                                                    <p class="flex items-center gap-2 text-[11px] font-bold text-[#1B2559]">
                                                        Certificates
                                                        <span class="rounded-full bg-[#EEF2FF] px-2 py-0.5 text-[10px] text-[#1A237E]">{{ count($certificates) }}</span>
                                                    </p>

                                                    @if (count($certificates))
                                                        <ul class="mt-2 grid grid-cols-1 gap-1.5 lg:grid-cols-2">
                                                            @foreach ($certificates as $certificate)
                                                                <li class="flex items-start gap-2 rounded-md border border-slate-200 bg-white px-2.5 py-2">
                                                                    <i
                                                                        data-lucide="{{ preg_match('/\.(png|jpe?g|gif|webp)$/i', $certificate) ? 'image' : 'file-text' }}"
                                                                        class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#4318FF]"
                                                                        aria-hidden="true"
                                                                    ></i>
                                                                    <span class="break-all text-[10.5px] text-slate-700">{{ $certificate }}</span>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p class="mt-2 rounded-md border border-dashed border-slate-300 px-3 py-3 text-center text-[11px] text-slate-500">
                                                            No certificates uploaded.
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>

                        {{-- ============ TAB 2 & 3: BY ROLE / BY CATEGORY ============ --}}
                        @foreach ($breakdowns as $key => $breakdown)
                            <div
                                id="tab-{{ $key }}-{{ $staffIndex }}"
                                role="tabpanel"
                                aria-labelledby="tabbtn-{{ $key }}-{{ $staffIndex }}"
                                data-tab-panel
                                class="mt-4 hidden"
                            >
                                <p class="mb-3 hidden text-[13px] font-bold text-[#1B2559] print:block">{{ $breakdown['tab'] }}</p>
                                <p class="no-print mb-3 text-[11px] text-slate-500">{{ $breakdown['hint'] }}</p>

                                <div class="space-y-2">
                                    @foreach ($breakdown['items'] as $item)
                                        @php
                                            $panelId = $key.'-panel-'.$staffIndex.'-'.$loop->index;
                                            $hasEvents = $item['count'] > 0;
                                        @endphp

                                        <div class="overflow-hidden rounded-lg border border-slate-200 border-l-[3px] {{ $hasEvents ? $breakdown['accent'] : 'border-l-slate-200' }}">
                                            <button
                                                type="button"
                                                data-view-events
                                                @if ($hasEvents)
                                                    aria-controls="{{ $panelId }}"
                                                    aria-expanded="false"
                                                @else
                                                    disabled
                                                    aria-disabled="true"
                                                @endif
                                                class="flex w-full items-center gap-3 px-4 py-2.5 text-left transition
                                                       {{ $hasEvents ? 'hover:bg-[#F8FAFF]' : 'cursor-default opacity-60' }}
                                                       focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#4318FF]/40"
                                            >
                                                <span class="min-w-0 flex-1 text-[12px] font-bold text-[#1B2559]">{{ $item['name'] }}</span>

                                                <span data-breakdown-count class="rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $hasEvents ? 'bg-[#EEF2FF] text-[#1A237E]' : 'bg-slate-100 text-slate-400' }}">
                                                    {{ $item['count'] }} {{ $item['count'] === 1 ? 'event' : 'events' }}
                                                </span>

                                                @if ($hasEvents)
                                                    <i data-lucide="chevron-down" data-chevron class="h-4 w-4 shrink-0 text-slate-400 transition-transform" aria-hidden="true"></i>
                                                @else
                                                    <span class="w-4 shrink-0"></span>
                                                @endif
                                            </button>

                                            @if ($hasEvents)
                                                <div
                                                    id="{{ $panelId }}"
                                                    data-events-panel-item
                                                    class="hidden border-t border-slate-100 bg-[#FAFBFF]"
                                                >
                                                    <ul class="divide-y divide-slate-100">
                                                        @foreach ($item['events'] as $eventTitle)
                                                            <li data-event-month="{{ ! empty($trainingDetails[$eventTitle]['date']) ? (int) date('n', strtotime($trainingDetails[$eventTitle]['date'])) : 0 }}">
                                                                <button
                                                                    type="button"
                                                                    data-goto-training="{{ $eventTitle }}"
                                                                    class="goto-item group flex w-full items-center gap-3 px-4 py-2.5 text-left text-[11.5px] text-[#1B2559]
                                                                           focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#4318FF]/40"
                                                                >
                                                                    <span class="min-w-0 flex-1 font-semibold group-hover:underline">{{ $eventTitle }}</span>
                                                                    <span class="shrink-0 text-[10.5px] text-slate-500">{{ $trainingDetails[$eventTitle]['date'] ?? '' }}</span>
                                                                    <i data-lucide="arrow-right" class="no-print h-3.5 w-3.5 shrink-0 text-[#4318FF]" aria-hidden="true"></i>
                                                                </button>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </article>
                </section>
            @endforeach
        </div>
    </main>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const directoryView = document.getElementById('directoryView');
            const staffDetailView = document.getElementById('staffDetailView');
            const detailSections = [...document.querySelectorAll('[data-staff-detail]')];
            const staffInfoButtons = [...document.querySelectorAll('[data-staff-info-open]')];
            const backToDirectoryButton = document.getElementById('backToDirectoryButton');
            const directoryPeriod = document.getElementById('directoryAcademicYear');

            let activeStaffButton = null;

            /* ---------- Trainings accordion ---------- */
            const setTrainingOpen = (item, open) => {
                const toggle = item.querySelector('[data-training-toggle]');
                const panel = item.querySelector('[data-training-panel]');

                if (!toggle || !panel) return;

                const wasOpen = !panel.classList.contains('hidden');

                toggle.setAttribute('aria-expanded', String(open));
                panel.classList.toggle('hidden', !open);
                item.classList.toggle('is-open', open);
                toggle.querySelector('[data-chevron]')?.classList.toggle('rotate-180', open);

                if (open && !wasOpen) {
                    panel.classList.remove('panel-in');
                    void panel.offsetWidth; // restart the animation
                    panel.classList.add('panel-in');
                }
            };

            const visibleItems = (section) =>
                [...section.querySelectorAll('[data-training-item]')].filter((item) => !item.classList.contains('hidden'));

            const syncToggleAll = (section) => {
                const button = section.querySelector('[data-toggle-all]');
                const label = section.querySelector('[data-toggle-all-label]');
                const items = visibleItems(section);

                if (!button || !label) return;

                const allOpen = items.length > 0 && items.every((item) => item.classList.contains('is-open'));

                label.textContent = allOpen ? 'Collapse all' : 'Expand all';
                button.dataset.state = allOpen ? 'open' : 'closed';
            };

            /* ---------- Period + role filtering ---------- */
            // Semesters follow the school calendar: 1st = Aug-Dec, 2nd = Jan-May.
            const inPeriod = (month, period) => {
                if (period === 'first') return month >= 8 && month <= 12;
                if (period === 'second') return month >= 1 && month <= 5;
                return true;
            };

            const refreshSection = (section) => {
                const period = section.dataset.period || 'full-year';
                const role = section.dataset.role || '';
                const items = [...section.querySelectorAll('[data-training-item]')];
                const inRange = items.filter((item) => inPeriod(Number(item.dataset.month), period));
                const counts = {};

                inRange.forEach((item) => {
                    counts[item.dataset.role] = (counts[item.dataset.role] || 0) + 1;
                });

                // A role filter with nothing left in this period falls back to All.
                const activeRole = role === '' || counts[role] ? role : '';
                section.dataset.role = activeRole;

                items.forEach((item) => {
                    const show = inRange.includes(item) && (activeRole === '' || item.dataset.role === activeRole);

                    item.classList.toggle('hidden', !show);
                    if (!show) setTrainingOpen(item, false);
                });

                section.querySelector('[data-period-empty]')?.classList.toggle('hidden', inRange.length > 0);

                // Role chips
                section.querySelectorAll('[data-filter]').forEach((chip) => {
                    const key = chip.dataset.filter;
                    const total = key === '' ? inRange.length : (counts[key] || 0);
                    const active = key === activeRole;

                    chip.classList.toggle('is-active', active);
                    chip.setAttribute('aria-pressed', String(active));
                    chip.disabled = total === 0 && key !== '';
                    chip.classList.toggle('opacity-50', chip.disabled);

                    const badge = chip.querySelector('[data-chip-count]');
                    if (badge) badge.textContent = total;
                });

                // Tab count + summary tiles follow the period
                const tabCount = section.querySelector('[data-tab-count]');
                if (tabCount) tabCount.textContent = inRange.length;

                section.querySelectorAll('[data-stat]').forEach((stat) => {
                    const key = stat.dataset.stat;
                    const value = key === 'total' ? inRange.length : (counts[key] || 0);

                    stat.textContent = value;

                    if (stat.dataset.primary !== 'true') {
                        stat.classList.toggle('text-slate-400', value === 0);
                    }
                });

                // By role / By category lists
                section.querySelectorAll('[data-view-events][aria-controls]').forEach((button) => {
                    const panel = document.getElementById(button.getAttribute('aria-controls'));

                    if (!panel) return;

                    let visible = 0;

                    panel.querySelectorAll('[data-event-month]').forEach((entry) => {
                        const show = inPeriod(Number(entry.dataset.eventMonth), period);

                        entry.classList.toggle('hidden', !show);
                        if (show) visible += 1;
                    });

                    const pill = button.querySelector('[data-breakdown-count]');
                    if (pill) pill.textContent = `${visible} ${visible === 1 ? 'event' : 'events'}`;

                    button.disabled = visible === 0;
                    button.classList.toggle('opacity-60', visible === 0);
                    button.classList.toggle('cursor-default', visible === 0);

                    if (visible === 0) setBreakdownOpen(button, false);
                });

                syncToggleAll(section);
            };

            const applyFilter = (section, role) => {
                section.dataset.role = role;
                refreshSection(section);
            };

            /* ---------- Tabs ---------- */
            const activateTab = (section, button, focus = false) => {
                section.querySelectorAll('[data-tab-btn]').forEach((candidate) => {
                    const active = candidate === button;

                    candidate.classList.toggle('is-active', active);
                    candidate.setAttribute('aria-selected', String(active));
                    candidate.setAttribute('tabindex', active ? '0' : '-1');
                });

                section.querySelectorAll('[data-tab-panel]').forEach((panel) => {
                    panel.classList.toggle('hidden', panel.id !== button.dataset.tabTarget);
                });

                if (focus) button.focus();
            };

            /* ---------- Breakdown rows (roles / categories) ---------- */
            const setBreakdownOpen = (button, open) => {
                const panel = document.getElementById(button.getAttribute('aria-controls'));

                if (!panel) return;

                panel.classList.toggle('hidden', !open);
                button.setAttribute('aria-expanded', String(open));
                button.querySelector('[data-chevron]')?.classList.toggle('rotate-180', open);
            };

            /* ---------- Jump from a role/category event to its training ---------- */
            const gotoTraining = (section, title) => {
                const tab = section.querySelector('[data-tab-btn][data-tab-target^="tab-trainings-"]');
                const target = [...section.querySelectorAll('[data-training-item]')].find((item) => item.dataset.title === title);

                if (!tab || !target) return;

                activateTab(section, tab);
                applyFilter(section, '');

                section.querySelectorAll('[data-training-item]').forEach((item) => setTrainingOpen(item, item === target));
                syncToggleAll(section);

                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                target.classList.remove('flash');
                void target.offsetWidth;
                target.classList.add('flash');
                target.querySelector('[data-training-toggle]')?.focus({ preventScroll: true });
            };

            /* ---------- Reset when opening a staff member ---------- */
            const resetSection = (section) => {
                const firstTab = section.querySelector('[data-tab-btn]');

                if (firstTab) activateTab(section, firstTab);

                section.querySelectorAll('[data-training-item]').forEach((item) => {
                    item.classList.remove('flash');
                    setTrainingOpen(item, false);
                });

                section.querySelectorAll('[data-view-events][aria-controls]').forEach((button) => setBreakdownOpen(button, false));

                // Start from the period chosen on the directory page.
                const startPeriod = directoryPeriod?.value || 'full-year';
                const periodSelect = section.querySelector('[data-period-select]');
                if (periodSelect) periodSelect.value = startPeriod;
                section.dataset.period = startPeriod;

                applyFilter(section, '');
            };

            /* ---------- View switching ---------- */
            const showStaffDetail = (button) => {
                const index = button.dataset.staffIndex;
                const section = detailSections.find((candidate) => candidate.dataset.staffDetail === index);

                if (!section) return;

                activeStaffButton = button;

                directoryView?.classList.add('hidden');
                staffDetailView?.classList.remove('hidden');

                detailSections.forEach((candidate) => {
                    candidate.classList.toggle('hidden', candidate !== section);
                });

                resetSection(section);
                backToDirectoryButton?.focus({ preventScroll: true });
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            const showDirectory = () => {
                staffDetailView?.classList.add('hidden');
                directoryView?.classList.remove('hidden');

                if (activeStaffButton && document.contains(activeStaffButton)) {
                    activeStaffButton.focus({ preventScroll: true });
                    activeStaffButton.scrollIntoView({ block: 'center', behavior: 'smooth' });
                }
            };

            staffInfoButtons.forEach((button) => {
                button.addEventListener('click', () => showStaffDetail(button));
            });

            /* ---------- Directory table follows the period filter ---------- */
            const roleToColumn = {
                Facilitator: 'facilitated',
                Participant: 'participated',
                Organizer: 'organized',
                Speaker: 'speaker',
            };

            const refreshDirectory = () => {
                const period = directoryPeriod?.value || 'full-year';

                document.querySelectorAll('[data-directory-row]').forEach((row) => {
                    const opener = row.querySelector('[data-staff-info-open]');
                    const section = detailSections.find((candidate) => candidate.dataset.staffDetail === opener?.dataset.staffIndex);

                    if (!section) return;

                    const totals = { total: 0, facilitated: 0, participated: 0, organized: 0, speaker: 0 };

                    section.querySelectorAll('[data-training-item]').forEach((item) => {
                        if (!inPeriod(Number(item.dataset.month), period)) return;

                        totals.total += 1;

                        const column = roleToColumn[item.dataset.role];
                        if (column) totals[column] += 1;
                    });

                    Object.entries(totals).forEach(([column, value]) => {
                        const cell = row.querySelector(`[data-cell="${column}"]`);

                        if (cell) cell.textContent = value;
                        row.dataset[column] = value; // keeps directory exports in sync
                    });
                });
            };

            directoryPeriod?.addEventListener('change', refreshDirectory);
            refreshDirectory();

            backToDirectoryButton?.addEventListener('click', showDirectory);

            /* ---------- Per-section interactions ---------- */
            detailSections.forEach((section) => {
                section.addEventListener('click', (event) => {
                    const tabButton = event.target.closest('[data-tab-btn]');

                    if (tabButton) {
                        activateTab(section, tabButton);
                        return;
                    }

                    const filterChip = event.target.closest('[data-filter]');

                    if (filterChip) {
                        applyFilter(section, filterChip.dataset.filter);
                        return;
                    }

                    const toggleAll = event.target.closest('[data-toggle-all]');

                    if (toggleAll) {
                        const open = toggleAll.dataset.state !== 'open';

                        visibleItems(section).forEach((item) => setTrainingOpen(item, open));
                        syncToggleAll(section);
                        return;
                    }

                    const trainingToggle = event.target.closest('[data-training-toggle]');

                    if (trainingToggle) {
                        const item = trainingToggle.closest('[data-training-item]');
                        const open = !item.classList.contains('is-open');

                        // Opening one closes the others, so the list stays easy to scan.
                        if (open) {
                            section.querySelectorAll('[data-training-item].is-open').forEach((other) => {
                                if (other !== item) setTrainingOpen(other, false);
                            });
                        }

                        setTrainingOpen(item, open);
                        syncToggleAll(section);

                        if (open) {
                            requestAnimationFrame(() => {
                                const rect = item.getBoundingClientRect();

                                if (rect.bottom > window.innerHeight - 24) {
                                    item.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                                }
                            });
                        }

                        return;
                    }

                    const viewEvents = event.target.closest('[data-view-events]');

                    if (viewEvents) {
                        if (viewEvents.disabled) return;

                        setBreakdownOpen(viewEvents, viewEvents.getAttribute('aria-expanded') !== 'true');
                        return;
                    }

                    const gotoButton = event.target.closest('[data-goto-training]');

                    if (gotoButton) {
                        gotoTraining(section, gotoButton.dataset.gotoTraining || '');
                    }
                });

                // Period dropdown (Full Year / 1st Semester / 2nd Semester)
                section.addEventListener('change', (event) => {
                    const select = event.target.closest('[data-period-select]');

                    if (!select) return;

                    section.dataset.period = select.value;
                    refreshSection(section);
                });

                // Arrow-key navigation between tabs
                section.addEventListener('keydown', (event) => {
                    const current = event.target.closest('[data-tab-btn]');

                    if (!current || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;

                    const tabs = [...section.querySelectorAll('[data-tab-btn]')];
                    const index = tabs.indexOf(current);
                    let next = index;

                    if (event.key === 'ArrowRight') next = (index + 1) % tabs.length;
                    if (event.key === 'ArrowLeft') next = (index - 1 + tabs.length) % tabs.length;
                    if (event.key === 'Home') next = 0;
                    if (event.key === 'End') next = tabs.length - 1;

                    event.preventDefault();
                    activateTab(section, tabs[next], true);
                });
            });

            /* ---------- Print / export ---------- */
            document.querySelectorAll('[data-print-staff-info]').forEach((button) => {
                button.addEventListener('click', () => window.print());
            });

            const exportModal = document.getElementById('directoryPrintExportModal');
            const exportModalButton = document.getElementById('directoryPrintExportButton');
            const exportPeriodLabel = document.getElementById('directoryExportPeriod');
            const exportModalCloseButtons = exportModal?.querySelectorAll('[data-directory-export-close]') ?? [];
            let exportModalOpener = null;

            const closeDirectoryExportModal = () => {
                if (!exportModal) return;

                exportModal.classList.add('hidden');
                exportModal.classList.remove('flex');
                exportModal.setAttribute('aria-hidden', 'true');
                exportModalButton?.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
                exportModalOpener?.focus();
            };

            exportModalButton?.addEventListener('click', () => {
                if (!exportModal) return;

                exportModalOpener = exportModalButton;
                exportPeriodLabel.textContent = directoryPeriod?.selectedOptions[0]?.textContent?.trim() || 'Full Year';
                exportModal.classList.remove('hidden');
                exportModal.classList.add('flex');
                exportModal.setAttribute('aria-hidden', 'false');
                exportModalButton.setAttribute('aria-expanded', 'true');
                document.body.classList.add('overflow-hidden');
                exportModal.querySelector('[data-directory-export-close]')?.focus();
            });

            exportModalCloseButtons.forEach((button) => {
                button.addEventListener('click', closeDirectoryExportModal);
            });

            exportModal?.addEventListener('click', (event) => {
                if (event.target === exportModal) closeDirectoryExportModal();
            });

            exportModal?.addEventListener('keydown', (event) => {
                if (event.key !== 'Tab') return;

                const focusableButtons = [...exportModal.querySelectorAll('button:not([disabled])')];
                const firstButton = focusableButtons[0];
                const lastButton = focusableButtons[focusableButtons.length - 1];

                if (!firstButton || !lastButton) return;

                if (event.shiftKey && document.activeElement === firstButton) {
                    event.preventDefault();
                    lastButton.focus();
                } else if (!event.shiftKey && document.activeElement === lastButton) {
                    event.preventDefault();
                    firstButton.focus();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && exportModal?.getAttribute('aria-hidden') === 'false') {
                    closeDirectoryExportModal();
                }
            });

            document.getElementById('directoryPrintButton')?.addEventListener('click', () => {
                closeDirectoryExportModal();
                window.print();
            });

            document.getElementById('directoryExportButton')?.addEventListener('click', () => {
                closeDirectoryExportModal();

                const rows = [...document.querySelectorAll('[data-directory-row]')];
                const header = ['Name', 'Total Trainings', 'Facilitated', 'Participated', 'Organized', 'Speaker'];
                const bodyRows = rows.map((row) => [
                    row.dataset.name,
                    row.dataset.total,
                    row.dataset.facilitated,
                    row.dataset.participated,
                    row.dataset.organized,
                    row.dataset.speaker,
                ]);
                const escapeCell = (value) => String(value ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;');
                const period = directoryPeriod?.selectedOptions[0]?.textContent?.trim() || 'Full Year';
                const html = `
                    <html xmlns:x="urn:schemas-microsoft-com:office:excel">
                    <head><meta charset="utf-8"></head>
                    <body>
                        <h2>{{ $officeCode }} Staff Directory</h2>
                        <p>Academic period: ${escapeCell(period)}</p>
                        <table border="1">
                            <thead><tr>${header.map((cell) => `<th>${escapeCell(cell)}</th>`).join('')}</tr></thead>
                            <tbody>${bodyRows.map((row) => `<tr>${row.map((cell) => `<td>${escapeCell(cell)}</td>`).join('')}</tr>`).join('')}</tbody>
                        </table>
                    </body>
                    </html>`;

                const blob = new Blob([html], { type: 'application/vnd.ms-excel;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = '{{ $officeCode }}-staff-directory.xls';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            });
        });
    </script>
@endpush