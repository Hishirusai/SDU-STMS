@extends('layouts.office-head')

@section('title', 'Reports | SDU-STMS')

@push('styles')
    <style>
        .report-row:hover {
            background-color: #FAFBFF;
        }

        #reportTableBody {
            scrollbar-width: thin;
        }

        @media (prefers-reduced-motion: reduce) {
            [data-modal],
            [data-modal-panel] {
                transition: none !important;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));
        $displayName = auth()->user()?->name ?? 'Carlos Miguel V. Tingson';

        $reports = [
            [
                'date' => 'May 4, 2026',
                'time' => '8:50 AM',
                'action' => 'Exported report',
                'type' => 'exported-report',
                'details' => 'Printed ' . $officeCode . ' staff directory (Academic Year 2025-2026).',
            ],
            [
                'date' => 'May 3, 2026',
                'time' => '3:15 PM',
                'action' => 'Exported report',
                'type' => 'exported-report',
                'details' => 'Exported ' . $officeCode . ' directory CSV with 1st Semester (Aug - Dec) filter.',
            ],
            [
                'date' => 'May 2, 2026',
                'time' => '10:22 AM',
                'action' => 'Removed staff (directory)',
                'type' => 'removed-staff',
                'details' => 'Removed provisional ' . $officeCode . ' directory entry after HR clearance (prototype).',
            ],
            [
                'date' => 'May 1, 2026',
                'time' => '2:08 PM',
                'action' => 'Exported report',
                'type' => 'exported-report',
                'details' => 'Exported staff participation summary for ' . $officeCode . ' internal planning.',
            ],
            [
                'date' => 'Apr 30, 2026',
                'time' => '9:41 AM',
                'action' => 'Exported report',
                'type' => 'exported-report',
                'details' => 'Printed staff detail report for Gabriel H. Luna (roles & categories).',
            ],
            [
                'date' => 'Apr 28, 2026',
                'time' => '4:55 PM',
                'action' => 'Removed staff (directory)',
                'type' => 'removed-staff',
                'details' => 'Removed duplicate ' . $officeCode . ' listing created during account migration test.',
            ],
            [
                'date' => 'Apr 24, 2026',
                'time' => '11:12 AM',
                'action' => 'Exported report',
                'type' => 'exported-report',
                'details' => 'Exported competencies coverage report for ' . $officeCode . ' staff.',
            ],
            [
                'date' => 'Apr 21, 2026',
                'time' => '1:36 PM',
                'action' => 'Exported report',
                'type' => 'exported-report',
                'details' => 'Printed training participation history for Elena Mae R. Castro.',
            ],
            [
                'date' => 'Apr 18, 2026',
                'time' => '9:05 AM',
                'action' => 'Removed staff (directory)',
                'type' => 'removed-staff',
                'details' => 'Removed inactive directory record after office transfer confirmation.',
            ],
        ];

        $badgeClasses = static fn (string $type): string => $type === 'removed-staff'
            ? 'bg-[#DBEAFE] text-[#1D4ED8] ring-[#3B82F6]/20'
            : 'bg-[#EDE9FE] text-[#6D28D9] ring-[#8B5CF6]/20';
    @endphp

    <!-- Header -->
    <header class="bg-[#F4F7FE] pb-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex w-full min-w-0 items-start gap-3 pr-14 sm:w-auto sm:flex-1">
                <x-office-head-sidebar toggle-only />

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        Office Head Reports
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        History of actions you performed for {{ $officeCode }} (exports, directory changes). Separate from the Director's global report log.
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

    <!-- Main content -->
    <main class="flex-1 px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <section aria-labelledby="report-history-heading">
            <article class="w-full rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
                <div class="min-w-0">
                    <h2 id="report-history-heading" class="text-[18px] font-bold leading-tight text-[#1B2559]">
                        Report Action History
                    </h2>
                    <p class="mt-1 text-xs leading-snug text-slate-500">
                        Exported {{ $officeCode }} reports and directory updates initiated from your Office Head pages.
                    </p>
                </div>

                <!-- Controls -->
                <div class="no-print mt-4 flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
                    <div class="flex flex-wrap items-center gap-3">
                        <p id="reportCount" class="shrink-0 text-[12px] font-bold text-[#1B2559]">
                            {{ count($reports) }} report(s)
                        </p>

                        <div class="flex flex-wrap items-center gap-2">
                            <label for="reportFilter" class="text-[12px] font-bold text-[#1B2559]">Filter:</label>
                            <select
                                id="reportFilter"
                                class="h-9 min-w-40 rounded-lg border border-[#1A237E] bg-white px-3 text-[11px]
                                       font-semibold text-[#1B2559] shadow-sm focus:outline-none
                                       focus-visible:ring-2 focus-visible:ring-[#4318FF]/30"
                            >
                                <option value="all">All Actions</option>
                                <option value="exported-report">Exported Report</option>
                                <option value="removed-staff">Removed Staff (Directory)</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 xl:justify-end">
                        <button
                            type="button"
                            id="exportReportButton"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5
                                   text-[12px] font-bold text-white shadow-sm transition hover:bg-[#059669]
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                        >
                            <i data-lucide="download" class="h-4 w-4" aria-hidden="true"></i>
                            Export CSV
                        </button>

                        <button
                            type="button"
                            id="printReportButton"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-slate-200
                                   bg-slate-100 px-3.5 text-[12px] font-semibold text-slate-700 shadow-sm transition-all
                                   duration-150 hover:-translate-y-0.5 hover:bg-slate-200 hover:shadow-md
                                   focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400/40"
                        >
                            <i data-lucide="printer" class="h-4 w-4" aria-hidden="true"></i>
                            Print
                        </button>

                        <button
                            type="button"
                            id="openRecycleBinButton"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-violet-200
                                   bg-violet-50 px-3.5 text-[12px] font-semibold text-violet-800 shadow-sm transition
                                   hover:bg-violet-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-500/30"
                        >
                            <i data-lucide="archive" class="h-4 w-4" aria-hidden="true"></i>
                            Recycle Bin
                        </button>

                        <button
                            type="button"
                            data-modal-open="clearReportModal"
                            class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg border border-red-200
                                   bg-white px-3.5 text-[12px] font-semibold text-red-700 shadow-sm transition
                                   hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30
                                   xl:ml-2"
                        >
                            <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                            Clear Report Section
                        </button>
                    </div>
                </div>

                <!-- Report table -->
                <div class="mt-4 overflow-hidden rounded-lg border border-slate-200">
                    <div class="max-h-[460px] overflow-x-auto overflow-y-auto">
                        <table class="w-full min-w-[980px] border-collapse text-left">
                            <thead class="sticky top-0 z-10 bg-[#F4F7FE]">
                                <tr>
                                    <th scope="col" class="h-8 w-[11%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date</th>
                                    <th scope="col" class="h-8 w-[9%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Time</th>
                                    <th scope="col" class="h-8 w-[20%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                                    <th scope="col" class="h-8 w-[38%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Details</th>
                                    <th scope="col" class="h-8 w-[22%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Performed by</th>
                                </tr>
                            </thead>
                            <tbody id="reportTableBody">
                                @foreach ($reports as $report)
                                    <tr
                                        data-report-row
                                        data-action-type="{{ $report['type'] }}"
                                        class="report-row border-t border-slate-100 transition-colors"
                                    >
                                        <td class="px-3 py-3.5 text-[11px] font-semibold leading-[16px] text-[#1B2559]">
                                            {{ $report['date'] }}
                                        </td>
                                        <td class="px-3 py-3.5 text-[11px] leading-[16px] text-slate-500">
                                            {{ $report['time'] }}
                                        </td>
                                        <td class="px-3 py-3.5">
                                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-wide ring-1 ring-inset {{ $badgeClasses($report['type']) }}">
                                                {{ $report['action'] }}
                                            </span>
                                        </td>
                                        <td class="px-3 py-3.5 text-[11px] leading-[16px] text-slate-600">
                                            {{ $report['details'] }}
                                        </td>
                                        <td class="px-3 py-3.5 text-[11px] leading-[16px] text-[#1B2559]">
                                            <span class="font-semibold">{{ $displayName }}</span>
                                            <span class="text-slate-500"> (Office Head, {{ $officeCode }})</span>
                                        </td>
                                    </tr>
                                @endforeach

                                <tr id="reportEmptyRow" class="hidden">
                                    <td colspan="5" class="px-3 py-10 text-center text-[12px] text-slate-500">
                                        No report actions recorded yet.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </article>
        </section>
    </main>

    <!-- Recycle Bin modal -->
    <div
        id="recycleBinModal"
        data-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="recycleBinTitle"
        aria-describedby="recycleBinDescription"
        aria-hidden="true"
        class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            data-modal-panel
            class="max-h-[90vh] w-full max-w-4xl scale-95 overflow-y-auto rounded-2xl border-[4px] border-[#1A237E] bg-white p-5 shadow-2xl transition-transform duration-200 sm:p-7"
        >
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <h2 id="recycleBinTitle" class="text-[26px] font-bold leading-tight text-[#111827]">
                        Recycle Bin (data)
                    </h2>
                    <p id="recycleBinDescription" class="mt-2 max-w-3xl text-[13px] leading-snug text-slate-500">
                        Cleared report records appear here. Restore within
                        <strong class="font-bold text-[#1B2559]">30 days</strong> of deletion.
                        Entries can be recovered where supported, or removed permanently.
                    </p>
                </div>
                <button
                    type="button"
                    data-modal-close
                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-[#1B2559]
                           transition hover:bg-slate-100 focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    aria-label="Close recycle bin"
                >
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <label for="recycleBinFilter" class="text-[12px] font-bold text-[#1B2559]">Filter:</label>
                    <select
                        id="recycleBinFilter"
                        class="h-10 w-48 rounded-lg border border-[#1A237E] bg-white px-3 text-[11px]
                               font-semibold text-[#1B2559] focus:outline-none
                               focus-visible:ring-2 focus-visible:ring-[#4318FF]/30"
                    >
                        <option value="all">All actions</option>
                        <option value="exported-report">Exported Report</option>
                        <option value="removed-staff">Removed Staff (Directory)</option>
                    </select>
                </div>

                <div class="ml-auto flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#4318FF] px-3
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#3510D6]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4318FF]/40"
                    >
                        <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                        Restore
                    </button>

                    <button
                        type="button"
                        class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#EF4444] px-3
                               text-[11px] font-bold text-white shadow-sm transition hover:bg-[#DC2626]
                               focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500/30"
                    >
                        <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                        Delete all
                    </button>
                </div>
            </div>

            <p class="mt-4 text-[11px] font-bold text-[#1B2559]">Total Items: 0</p>

            <div class="mt-2 overflow-x-auto rounded-lg border border-slate-200">
                <table class="w-full min-w-[560px] border-collapse text-left">
                    <thead class="bg-[#F4F7FE]">
                        <tr>
                            <th scope="col" class="h-9 w-[30%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Date Removed</th>
                            <th scope="col" class="h-9 w-[25%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Action</th>
                            <th scope="col" class="h-9 w-[30%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Detail</th>
                            <th scope="col" class="h-9 w-[15%] px-3 text-[10px] font-bold uppercase tracking-wider text-[#1B2559]">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="4" class="px-3 py-6 text-center text-[12px] text-slate-500">
                                Recycle bin is empty
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Clear report section modal -->
    <div
        id="clearReportModal"
        data-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="clearReportTitle"
        aria-hidden="true"
        class="no-print pointer-events-none fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 opacity-0 transition-opacity duration-200"
    >
        <div
            data-modal-panel
            class="w-full max-w-[460px] scale-95 rounded-2xl border-[4px] border-[#1A237E] bg-white p-6 shadow-xl transition-transform duration-200"
        >
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#FEF2F2] text-[#DC2626]">
                    <i data-lucide="trash-2" class="h-5 w-5" aria-hidden="true"></i>
                </span>
                <div class="min-w-0">
                    <h2 id="clearReportTitle" class="text-xl font-bold text-[#1B2559]">
                        Clear report section?
                    </h2>
                    <p class="mt-1 text-sm leading-snug text-slate-600">
                        This will clear the visible report action history from this page. Cleared records move to the recycle bin.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <button
                    type="button"
                    data-modal-close
                    class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#707EAE] px-4
                           text-[11px] font-semibold text-white shadow-sm transition hover:bg-[#5f6c99]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#707EAE]/40"
                >
                    <i data-lucide="x" class="h-4 w-4" aria-hidden="true"></i>
                    Cancel
                </button>
                <button
                    type="button"
                    id="confirmClearReportButton"
                    class="inline-flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#EF4444] px-4
                           text-[11px] font-bold text-white shadow-sm transition hover:bg-[#DC2626]
                           focus:outline-none focus-visible:ring-2 focus-visible:ring-[#EF4444]/40"
                >
                    <i data-lucide="trash-2" class="h-4 w-4" aria-hidden="true"></i>
                    Clear section
                </button>
            </div>
        </div>
    </div>

    <!-- Frontend-only feedback toast -->
    <div
        id="reportToast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 right-4 z-[60] hidden max-w-[360px]"
    >
        <div class="flex items-start gap-2.5 rounded-xl border border-[#10B981]/40 bg-white px-4 py-3 shadow-lg">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-[#ECFDF5] text-[#10B981]">
                <i data-lucide="check" class="h-4 w-4" aria-hidden="true"></i>
            </span>
            <p id="reportToastText" class="text-[12px] font-semibold leading-snug text-[#1B2559]"></p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const rows = [...document.querySelectorAll('[data-report-row]')];
            const filter = document.getElementById('reportFilter');
            const countLabel = document.getElementById('reportCount');
            const emptyRow = document.getElementById('reportEmptyRow');
            const toast = document.getElementById('reportToast');
            const toastText = document.getElementById('reportToastText');
            const clearModal = document.getElementById('clearReportModal');
            const recycleModal = document.getElementById('recycleBinModal');
            let lastOpener = null;
            let toastTimer = null;

            const showToast = (message) => {
                if (!toast || !toastText) return;

                toastText.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 3600);
            };

            const openModal = (target, opener) => {
                if (!target) return;

                lastOpener = opener || null;
                target.classList.remove('opacity-0', 'pointer-events-none');
                target.querySelector('[data-modal-panel]')?.classList.replace('scale-95', 'scale-100');
                target.setAttribute('aria-hidden', 'false');
                document.body.classList.add('scroll-locked');
                target.querySelector('[data-modal-close]')?.focus();
            };

            const closeModal = (target) => {
                if (!target) return;

                target.classList.add('opacity-0', 'pointer-events-none');
                target.querySelector('[data-modal-panel]')?.classList.replace('scale-100', 'scale-95');
                target.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('scroll-locked');
                lastOpener?.focus();
            };

            const visibleRows = () => rows.filter((row) => !row.classList.contains('hidden'));

            const refreshCount = () => {
                const count = visibleRows().length;
                if (countLabel) countLabel.textContent = `${count} report(s)`;
                emptyRow?.classList.toggle('hidden', count !== 0);
            };

            filter?.addEventListener('change', () => {
                const value = filter.value;

                rows.forEach((row) => {
                    row.classList.toggle('hidden', value !== 'all' && row.dataset.actionType !== value);
                });

                refreshCount();
            });

            // Open the modals.
            document.querySelectorAll('[data-modal-open="clearReportModal"]').forEach((button) => {
                button.addEventListener('click', () => openModal(clearModal, button));
            });

            document.getElementById('openRecycleBinButton')?.addEventListener('click', (event) => {
                openModal(recycleModal, event.currentTarget);
            });

            // Close buttons + backdrop + Escape for both modals.
            [clearModal, recycleModal].forEach((modal) => {
                modal?.querySelectorAll('[data-modal-close]').forEach((button) => {
                    button.addEventListener('click', () => closeModal(modal));
                });

                modal?.addEventListener('click', (event) => {
                    const panel = modal.querySelector('[data-modal-panel]');
                    if (panel && !panel.contains(event.target)) {
                        closeModal(modal);
                    }
                });
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;

                [clearModal, recycleModal].forEach((modal) => {
                    if (modal && modal.getAttribute('aria-hidden') === 'false') {
                        closeModal(modal);
                    }
                });
            });

            // Clear the section (frontend only).
            document.getElementById('confirmClearReportButton')?.addEventListener('click', () => {
                rows.forEach((row) => row.remove());
                rows.length = 0;
                closeModal(clearModal);
                refreshCount();
                showToast('Report section cleared. Records moved to the recycle bin.');
            });

            // Print.
            document.getElementById('printReportButton')?.addEventListener('click', () => {
                window.print();
            });

            // Export CSV of the visible rows.
            document.getElementById('exportReportButton')?.addEventListener('click', () => {
                const header = ['Date', 'Time', 'Action', 'Details', 'Performed By'];
                const escapeCell = (value) => `"${String(value ?? '').replace(/"/g, '""')}"`;

                const dataRows = visibleRows().map((row) => {
                    const cells = [...row.querySelectorAll('td')].map((cell) => cell.textContent.trim().replace(/\s+/g, ' '));
                    return cells.map(escapeCell).join(',');
                });

                const csv = [header.map(escapeCell).join(','), ...dataRows].join('\r\n');
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');

                link.href = url;
                link.download = 'office-head-report-actions.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);

                showToast('Report action history exported as CSV.');
            });

            refreshCount();
        });
    </script>
@endpush
