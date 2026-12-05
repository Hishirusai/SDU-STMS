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
@endphp

@section('title', 'Directories | SDU-STMS')

@push('styles')
    <style>
        .detail-scroll {
            scrollbar-width: thin;
            scrollbar-color: #9ca3af #f1f3f9;
        }

        .detail-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .detail-scroll::-webkit-scrollbar-track {
            border-radius: 9999px;
            background: #f1f3f9;
        }

        .detail-scroll::-webkit-scrollbar-thumb {
            border-radius: 9999px;
            background: #9ca3af;
        }

        @media print {
            #sidebar,
            #sidebarOverlay,
            header,
            .no-print,
            button[aria-label="Notifications"] {
                display: none !important;
            }

            body {
                background: #FFFFFF;
            }

            main {
                padding: 0 !important;
            }

            .print-card {
                border-width: 1px !important;
                box-shadow: none !important;
            }

            .print-table {
                min-width: 0 !important;
            }

            .detail-scroll {
                height: auto !important;
                max-height: none !important;
                overflow: visible !important;
            }

            [data-training-panel].hidden {
                display: block !important;
            }
        }
    </style>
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
                    <p class="mt-1 text-[14px] font-bold leading-snug text-[#1B2559]">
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

                            <button
                                type="button"
                                id="directoryPrintExportButton"
                                aria-haspopup="true"
                                aria-controls="directoryExportPanel"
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
                        id="directoryExportPanel"
                        class="no-print mt-4 hidden rounded-lg border border-slate-200 bg-[#FAFBFF] px-3 py-2.5"
                    >
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                type="button"
                                id="directoryPrintButton"
                                class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                       font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                            >
                                <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                                Print
                            </button>
                            <button
                                type="button"
                                id="directoryExportButton"
                                class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                                       font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                            >
                                <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                                Export CSV
                            </button>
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
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['total'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['facilitated'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['participated'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">
                                                {{ $staff['organized'] }}
                                            </td>
                                            <td class="px-4 py-3.5 text-[12px] text-[#1B2559]">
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
                    $defaultRoleMatch = collect($detail['roles'])->firstWhere('count', '>', 0);
                    $defaultRoleName = $defaultRoleMatch['role'] ?? null;
                    $defaultCategoryMatch = collect($detail['categories'])->firstWhere('count', '>', 0);
                    $defaultCategoryName = $defaultCategoryMatch['category'] ?? null;
                @endphp

                <section
                    data-staff-detail="{{ $staffIndex }}"
                    data-default-event="{{ $detail['defaultEvent'] ?? '' }}"
                    class="hidden"
                    aria-label="{{ $staff['name'] }} staff information"
                >
                    <article class="print-card rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <h2 class="text-[26px] font-bold leading-tight text-[#1B2559]">
                                    {{ $staff['name'] }}
                                </h2>
                                <p class="mt-1 text-[12px] text-slate-500">
                                    {{ $officeCode }} Office
                                </p>
                            </div>

                            <div class="no-print flex flex-wrap items-center gap-2">
                                <div class="relative">
                                    <label for="staffYear-{{ $staffIndex }}" class="sr-only">Period for {{ $staff['name'] }}</label>

                                    <select
                                        id="staffYear-{{ $staffIndex }}"
                                        class="h-9 w-[150px] appearance-none rounded-lg border border-[#1A237E] bg-white
                                               pl-3 pr-8 text-[11px] font-bold text-[#1B2559] shadow-sm transition
                                               focus:border-[#1A237E] focus:outline-none focus:ring-2 focus:ring-[#1A237E]/20"
                                    >
                                        <option value="full-year" selected>Full Year</option>
                                        @foreach ($academicYears as $year)
                                            <option value="{{ $year }}">Academic Year {{ $year }}</option>
                                        @endforeach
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

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[10px] text-[#1B2559] shadow-sm">
                                Total Trainings: <span class="font-bold">{{ $staff['total'] }}</span>
                            </span>
                            <span class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[10px] text-[#1B2559] shadow-sm">
                                Facilitated: <span class="font-bold">{{ $staff['facilitated'] }}</span>
                            </span>
                            <span class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[10px] text-[#1B2559] shadow-sm">
                                Participated: <span class="font-bold">{{ $staff['participated'] }}</span>
                            </span>
                            <span class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[10px] text-[#1B2559] shadow-sm">
                                Organized: <span class="font-bold">{{ $staff['organized'] }}</span>
                            </span>
                            <span class="rounded-full border border-slate-200 bg-white px-2.5 py-1 text-[10px] text-[#1B2559] shadow-sm">
                                Speaker: <span class="font-bold">{{ $staff['speaker'] }}</span>
                            </span>
                        </div>

                        <div class="mt-3 rounded-lg border border-slate-200 bg-[#F8FAFC] p-3">
                            <p class="text-[13px] font-bold text-[#1B2559]">
                                Selected Training/Event Details
                            </p>
                            <div
                                data-event-details
                                class="mt-2 rounded-md border border-dashed border-slate-300 bg-transparent p-2 text-[11px] leading-snug text-[#1B2559]"
                            ></div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2 xl:grid-cols-[1fr_1fr_1.15fr]">
                            <div class="flex min-w-0 flex-col overflow-hidden rounded-lg border border-slate-200 border-t-[3px] border-t-[#10B981]">
                                <h3 class="px-3 py-2 text-[12px] font-bold text-[#1B2559]">
                                    Participation Roles
                                </h3>

                                <div class="detail-scroll h-[172px] overflow-y-auto border-t border-slate-100">
                                    <table class="w-full table-fixed border-collapse text-left">
                                        <thead class="sticky top-0 z-10 bg-[#F8FAFF]">
                                            <tr>
                                                <th scope="col" class="w-[36%] px-3 py-1.5 text-[9px] font-bold uppercase tracking-wider text-[#1B2559]">Role</th>
                                                <th scope="col" class="w-[18%] px-3 py-1.5 text-[9px] font-bold uppercase tracking-wider text-[#1B2559]">Count</th>
                                                <th scope="col" class="w-[46%] px-3 py-1.5 text-[9px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($detail['roles'] as $role)
                                                @php
                                                    $rolePanelId = 'role-panel-'.$staffIndex.'-'.$loop->index;
                                                    $isDefaultRole = $defaultRoleName === $role['role'];
                                                @endphp
                                                <tr class="border-t border-slate-100">
                                                    <td class="px-3 py-1.5 text-[11px] text-slate-600">
                                                        {{ $role['role'] }}
                                                    </td>
                                                    <td class="px-3 py-1.5 text-[11px] font-semibold text-[#1B2559]">
                                                        {{ $role['count'] }}
                                                    </td>
                                                    <td class="px-3 py-1.5">
                                                        <button
                                                            type="button"
                                                            data-view-events
                                                            data-events-group="roles-{{ $staffIndex }}"
                                                            aria-controls="{{ $rolePanelId }}"
                                                            aria-expanded="{{ $isDefaultRole ? 'true' : 'false' }}"
                                                            class="inline-flex h-6 items-center justify-center gap-1 whitespace-nowrap rounded bg-[#4318FF] px-2
                                                                   text-[9px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                        >
                                                            <i data-lucide="eye" class="h-3 w-3" aria-hidden="true"></i>
                                                            View Events
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <div
                                        class="pointer-events-none sticky bottom-0 -mt-4 h-4 bg-gradient-to-t from-white via-white/70 to-transparent print:hidden"
                                        aria-hidden="true"
                                    ></div>
                                </div>

                                @foreach ($detail['roles'] as $role)
                                    @php
                                        $rolePanelId = 'role-panel-'.$staffIndex.'-'.$loop->index;
                                        $isDefaultRole = $defaultRoleName === $role['role'];
                                    @endphp
                                    <div
                                        id="{{ $rolePanelId }}"
                                        data-events-panel-item
                                        data-events-group="roles-{{ $staffIndex }}"
                                        data-default-open="{{ $isDefaultRole ? 'true' : 'false' }}"
                                        class="{{ $isDefaultRole ? '' : 'hidden' }} mx-3 mb-3 mt-2 rounded-md border border-[#10B981] bg-white p-2.5"
                                    >
                                        <p class="text-[11px] font-bold text-[#1B2559]">
                                            {{ $role['role'] }} events:
                                        </p>
                                        <ul class="mt-1 space-y-1">
                                            @forelse ($role['events'] as $eventTitle)
                                                <li>
                                                    <button
                                                        type="button"
                                                        data-event-title="{{ $eventTitle }}"
                                                        class="group flex items-start gap-1.5 text-left text-[10px] leading-snug text-[#1B2559]
                                                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                    >
                                                        <i data-lucide="circle" class="mt-1 h-1.5 w-1.5 shrink-0 fill-current text-[#1B2559]" aria-hidden="true"></i>
                                                        <span class="font-semibold group-hover:underline">{{ $eventTitle }}
                                                            <span class="font-normal text-slate-500">({{ $trainingDetails[$eventTitle]['date'] ?? '' }})</span>
                                                        </span>
                                                    </button>
                                                </li>
                                            @empty
                                                <li class="text-[10px] text-slate-500">No events recorded.</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex min-w-0 flex-col overflow-hidden rounded-lg border border-slate-200 border-t-[3px] border-t-[#8B5CF6]">
                                <h3 class="px-3 py-2 text-[12px] font-bold text-[#1B2559]">
                                    Event Categories
                                </h3>

                                <div class="detail-scroll h-[172px] overflow-y-auto border-t border-slate-100">
                                    <table class="w-full table-fixed border-collapse text-left">
                                        <thead class="sticky top-0 z-10 bg-[#F8FAFF]">
                                            <tr>
                                                <th scope="col" class="w-[44%] px-3 py-1.5 text-[9px] font-bold uppercase tracking-wider text-[#1B2559]">Category</th>
                                                <th scope="col" class="w-[14%] px-3 py-1.5 text-[9px] font-bold uppercase tracking-wider text-[#1B2559]">Count</th>
                                                <th scope="col" class="w-[42%] px-3 py-1.5 text-[9px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($detail['categories'] as $category)
                                                @php
                                                    $categoryPanelId = 'category-panel-'.$staffIndex.'-'.$loop->index;
                                                    $isDefaultCategory = $defaultCategoryName === $category['category'];
                                                @endphp
                                                <tr class="border-t border-slate-100">
                                                    <td class="px-3 py-1.5 text-[11px] leading-snug text-slate-600">
                                                        {{ $category['category'] }}
                                                    </td>
                                                    <td class="px-3 py-1.5 text-[11px] font-semibold text-[#1B2559]">
                                                        {{ $category['count'] }}
                                                    </td>
                                                    <td class="px-3 py-1.5">
                                                        <button
                                                            type="button"
                                                            data-view-events
                                                            data-events-group="categories-{{ $staffIndex }}"
                                                            aria-controls="{{ $categoryPanelId }}"
                                                            aria-expanded="{{ $isDefaultCategory ? 'true' : 'false' }}"
                                                            class="inline-flex h-6 items-center justify-center gap-1 whitespace-nowrap rounded bg-[#4318FF] px-2
                                                                   text-[9px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                                                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                        >
                                                            <i data-lucide="eye" class="h-3 w-3" aria-hidden="true"></i>
                                                            View Events
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <div
                                        class="pointer-events-none sticky bottom-0 -mt-4 h-4 bg-gradient-to-t from-white via-white/70 to-transparent print:hidden"
                                        aria-hidden="true"
                                    ></div>
                                </div>

                                @foreach ($detail['categories'] as $category)
                                    @php
                                        $categoryPanelId = 'category-panel-'.$staffIndex.'-'.$loop->index;
                                        $isDefaultCategory = $defaultCategoryName === $category['category'];
                                    @endphp
                                    <div
                                        id="{{ $categoryPanelId }}"
                                        data-events-panel-item
                                        data-events-group="categories-{{ $staffIndex }}"
                                        data-default-open="{{ $isDefaultCategory ? 'true' : 'false' }}"
                                        class="{{ $isDefaultCategory ? '' : 'hidden' }} mx-3 mb-3 mt-2 rounded-md border border-[#8B5CF6] bg-white p-2.5"
                                    >
                                        <p class="text-[11px] font-bold text-[#1B2559]">
                                            {{ $category['category'] }} events:
                                        </p>
                                        <ul class="mt-1 space-y-1">
                                            @forelse ($category['events'] as $eventTitle)
                                                <li>
                                                    <button
                                                        type="button"
                                                        data-event-title="{{ $eventTitle }}"
                                                        class="group flex items-start gap-1.5 text-left text-[10px] leading-snug text-[#1B2559]
                                                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                                                    >
                                                        <i data-lucide="circle" class="mt-1 h-1.5 w-1.5 shrink-0 fill-current text-[#1B2559]" aria-hidden="true"></i>
                                                        <span class="font-semibold group-hover:underline">{{ $eventTitle }}
                                                            <span class="font-normal text-slate-500">({{ $trainingDetails[$eventTitle]['date'] ?? '' }})</span>
                                                        </span>
                                                    </button>
                                                </li>
                                            @empty
                                                <li class="text-[10px] text-slate-500">No events recorded.</li>
                                            @endforelse
                                        </ul>
                                    </div>
                                @endforeach
                            </div>

                            <div class="flex min-w-0 flex-col overflow-hidden rounded-lg border border-slate-200 lg:col-span-2 xl:col-span-1">
                                <h3 class="px-3 py-2 text-[12px] font-bold text-[#1B2559]">
                                    Joined Trainings
                                </h3>

                                <div class="detail-scroll h-[236px] space-y-1.5 overflow-y-auto px-3 pb-3">
                                    @foreach ($detail['trainings'] as $training)
                                        @php
                                            $trainingDetail = $trainingDetails[$training['title']] ?? [];
                                        @endphp
                                        <div class="overflow-hidden rounded-md border border-slate-200">
                                            <button
                                                type="button"
                                                data-training-toggle
                                                aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                                aria-controls="training-panel-{{ $staffIndex }}-{{ $loop->index }}"
                                                class="flex w-full items-start gap-1.5 px-2.5 py-1.5 text-left text-[11px] font-bold leading-snug
                                                       text-[#1B2559] transition hover:bg-[#F8FAFF] focus:outline-none
                                                       focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#4318FF]/40"
                                            >
                                                <i
                                                    data-lucide="chevron-right"
                                                    class="mt-0.5 h-3 w-3 shrink-0 transition-transform {{ $loop->first ? 'rotate-90' : '' }}"
                                                    aria-hidden="true"
                                                ></i>
                                                <span>{{ $loop->iteration }}. {{ $training['title'] }} - {{ $training['role'] }}</span>
                                            </button>

                                            <div
                                                id="training-panel-{{ $staffIndex }}-{{ $loop->index }}"
                                                data-training-panel
                                                class="{{ $loop->first ? '' : 'hidden' }} px-2.5 pb-2 text-[10.5px] leading-snug text-[#1B2559]"
                                            >
                                                <p><span class="font-bold">Category:</span> {{ $trainingDetail['category'] ?? '—' }}</p>
                                                <p><span class="font-bold">Scope:</span> {{ $trainingDetail['scope'] ?? '' }}</p>
                                                <p><span class="font-bold">Nature:</span> {{ $trainingDetail['nature'] ?? '—' }}</p>
                                                <p><span class="font-bold">Date:</span> {{ $trainingDetail['date'] ?? '—' }}</p>
                                                <p><span class="font-bold">Venue:</span> {{ $trainingDetail['venue'] ?? '—' }}</p>
                                                <p class="mt-1 font-bold">Certificates:</p>
                                                <ul class="mt-0.5 space-y-0.5">
                                                    @forelse (($trainingDetail['certificates'] ?? []) as $certificate)
                                                        <li class="flex items-start gap-1.5">
                                                            <span aria-hidden="true" class="mt-[3px] h-1 w-1 shrink-0 rounded-full bg-slate-500"></span>
                                                            <span class="break-all">{{ $certificate }}</span>
                                                        </li>
                                                    @empty
                                                        <li class="text-slate-500">No certificates uploaded.</li>
                                                    @endforelse
                                                </ul>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </article>
                </section>
            @endforeach
        </div>
    </main>

    <script type="application/json" id="trainingDetailsData">{!! json_encode($trainingDetails, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const directoryView = document.getElementById('directoryView');
            const staffDetailView = document.getElementById('staffDetailView');
            const detailSections = [...document.querySelectorAll('[data-staff-detail]')];
            const staffInfoButtons = [...document.querySelectorAll('[data-staff-info-open]')];
            const backToDirectoryButton = document.getElementById('backToDirectoryButton');
            const trainingDetailsElement = document.getElementById('trainingDetailsData');
            const trainingDetails = trainingDetailsElement ? JSON.parse(trainingDetailsElement.textContent) : {};
            const initialDetails = new Map();

            let activeStaffButton = null;
            let activeDetailSection = null;

            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[character]));

            const refreshIcons = () => {
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            };

            const renderEventDetail = (detailsBox, title) => {
                const detail = trainingDetails[title];

                if (!detail) {
                    detailsBox.innerHTML = `
                        <p class="text-[11px] text-slate-500">No details available for this event.</p>`;
                    return;
                }

                const certificates = Array.isArray(detail.certificates) ? detail.certificates : [];

                const field = (label, value) => `
                    <div class="rounded-md border border-slate-200 bg-white px-3 py-2 text-[11px] leading-snug">
                        <span class="font-bold text-[#1B2559]">${escapeHtml(label)}:</span>
                        <span class="text-slate-700">${escapeHtml(value || '')}</span>
                    </div>`;

                detailsBox.innerHTML = `
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        ${field('Title', title)}
                        ${field('Date', detail.date)}
                        ${field('Office', detail.office)}
                        ${field('Participation Role', detail.role)}
                        ${field('Category', detail.category)}
                        ${field('Scope', detail.scope)}
                        ${field('Nature', detail.nature)}
                        ${field('Venue', detail.venue)}
                    </div>
                    <div class="mt-2 rounded-md border border-slate-200 bg-white px-3 py-2 text-[11px] leading-snug">
                        <p class="font-bold text-[#1B2559]">Certificates</p>
                        ${certificates.length
                            ? `<ul class="mt-1 space-y-0.5 text-slate-700">
                                ${certificates.map((certificate) => `
                                    <li class="flex items-start gap-1.5">
                                        <span aria-hidden="true" class="mt-[3px] h-1 w-1 shrink-0 rounded-full bg-slate-500"></span>
                                        <span class="break-all">${escapeHtml(certificate)}</span>
                                    </li>`).join('')}
                            </ul>`
                            : '<p class="mt-1 text-slate-500">No certificates uploaded.</p>'}
                    </div>`;

                refreshIcons();
            };

            const resetPanels = (section) => {
                section.querySelectorAll('[data-events-panel-item]').forEach((panel) => {
                    const isDefault = panel.dataset.defaultOpen === 'true';
                    panel.classList.toggle('hidden', !isDefault);

                    const button = section.querySelector(`[data-view-events][aria-controls="${panel.id}"]`);
                    button?.setAttribute('aria-expanded', String(isDefault));
                });
            };

            const resetTrainings = (section) => {
                [...section.querySelectorAll('[data-training-toggle]')].forEach((toggle, index) => {
                    const panel = toggle.parentElement.querySelector('[data-training-panel]');
                    const icon = toggle.querySelector('svg.lucide');
                    const open = index === 0;

                    toggle.setAttribute('aria-expanded', String(open));
                    panel?.classList.toggle('hidden', !open);
                    icon?.classList.toggle('rotate-90', open);
                });
            };

            const resetSection = (section) => {
                const detailsBox = section.querySelector('[data-event-details]');
                const initial = initialDetails.get(section);

                if (detailsBox && initial !== undefined) {
                    detailsBox.innerHTML = initial;
                }

                resetPanels(section);
                resetTrainings(section);
            };

            const showStaffDetail = (button) => {
                const index = button.dataset.staffIndex;
                const section = detailSections.find((candidate) => candidate.dataset.staffDetail === index);

                if (!section) return;

                activeStaffButton = button;
                activeDetailSection = section;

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
                activeDetailSection = null;

                if (activeStaffButton && document.contains(activeStaffButton)) {
                    activeStaffButton.focus({ preventScroll: true });
                    activeStaffButton.scrollIntoView({ block: 'center', behavior: 'smooth' });
                }
            };

            detailSections.forEach((section) => {
                const detailsBox = section.querySelector('[data-event-details]');
                const defaultEvent = section.dataset.defaultEvent;

                if (detailsBox && defaultEvent) {
                    renderEventDetail(detailsBox, defaultEvent);
                }

                if (detailsBox) {
                    initialDetails.set(section, detailsBox.innerHTML);
                }
            });

            staffInfoButtons.forEach((button) => {
                button.addEventListener('click', () => showStaffDetail(button));
            });

            backToDirectoryButton?.addEventListener('click', showDirectory);

            detailSections.forEach((section) => {
                const detailsBox = section.querySelector('[data-event-details]');

                if (!detailsBox) return;

                section.addEventListener('click', (event) => {
                    const trainingToggle = event.target.closest('[data-training-toggle]');

                    if (trainingToggle) {
                        const panel = trainingToggle.parentElement.querySelector('[data-training-panel]');
                        const icon = trainingToggle.querySelector('svg.lucide');
                        const expanded = trainingToggle.getAttribute('aria-expanded') === 'true';

                        trainingToggle.setAttribute('aria-expanded', String(!expanded));
                        panel?.classList.toggle('hidden', expanded);
                        icon?.classList.toggle('rotate-90', !expanded);
                        return;
                    }

                    const viewEventsButton = event.target.closest('[data-view-events]');

                    if (viewEventsButton) {
                        const panel = section.querySelector(`#${viewEventsButton.getAttribute('aria-controls')}`);
                        const group = viewEventsButton.dataset.eventsGroup;

                        if (!panel) return;

                        section.querySelectorAll(`[data-events-panel-item][data-events-group="${group}"]`).forEach((candidate) => {
                            const show = candidate === panel;

                            candidate.classList.toggle('hidden', !show);

                            const button = section.querySelector(`[data-view-events][aria-controls="${candidate.id}"]`);
                            button?.setAttribute('aria-expanded', String(show));
                        });

                        return;
                    }

                    const eventTitleButton = event.target.closest('[data-event-title]');

                    if (eventTitleButton) {
                        renderEventDetail(detailsBox, eventTitleButton.dataset.eventTitle || '');

                        if (window.matchMedia('(max-width: 1023px)').matches) {
                            detailsBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                });
            });

            document.querySelectorAll('[data-print-staff-info]').forEach((button) => {
                button.addEventListener('click', () => window.print());
            });

            const exportPanel = document.getElementById('directoryExportPanel');
            const exportPanelButton = document.getElementById('directoryPrintExportButton');

            exportPanelButton?.addEventListener('click', () => {
                const willShow = exportPanel?.classList.contains('hidden') ?? false;

                exportPanel?.classList.toggle('hidden');
                exportPanelButton.setAttribute('aria-expanded', String(willShow));
            });

            document.getElementById('directoryPrintButton')?.addEventListener('click', () => {
                exportPanel?.classList.add('hidden');
                exportPanelButton?.setAttribute('aria-expanded', 'false');
                window.print();
            });

            document.getElementById('directoryExportButton')?.addEventListener('click', () => {
                const rows = [...document.querySelectorAll('[data-directory-row]')];
                const header = ['Name', 'Total Trainings', 'Facilitated', 'Participated', 'Organized', 'Speaker'];

                const escapeCell = (value) => `"${String(value ?? '').replace(/"/g, '""')}"`;

                const lines = [
                    header,
                    ...rows.map((row) => [
                        row.dataset.name,
                        row.dataset.total,
                        row.dataset.facilitated,
                        row.dataset.participated,
                        row.dataset.organized,
                        row.dataset.speaker,
                    ]),
                ].map((line) => line.map(escapeCell).join(','));

                const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = '{{ $officeCode }}-staff-directory.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            });
        });
    </script>
@endpush
