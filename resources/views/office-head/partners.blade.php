@extends('layouts.office-head')

@php
    $officeCode = strtoupper((string) (auth()->user()?->office_code ?? 'ACCA'));

    $partnerTypes = [
        'Local Government',
        'National Government',
        'Academic Institution',
        'NGO',
        'Humanitarian',
        'Private Sector',
        'Other',
    ];

    // Frontend preview data only. Expiry dates are relative to today so the status labels stay meaningful.
    $partners = [
        [
            'id' => 1,
            'name' => 'Zamboanga City Disaster Risk Reduction Office',
            'type' => 'Local Government',
            'contact_name' => 'Engr. Maria L. Santos',
            'contact_email' => 'm.santos@zamboanga.gov.ph',
            'documents' => ['MOU_ZCDRRMO_2025.pdf'],
            'expires' => now()->subDays(95)->toDateString(),
        ],
        [
            'id' => 2,
            'name' => 'PeaceBuilders Community, Inc.',
            'type' => 'NGO',
            'contact_name' => 'Rev. Daniel R. Abubakar',
            'contact_email' => 'd.abubakar@peacebuilders.org',
            'documents' => ['MOU_PeaceBuilders_2024.pdf'],
            'expires' => now()->subDays(210)->toDateString(),
        ],
        [
            'id' => 3,
            'name' => 'Western Mindanao State University — Extension Office',
            'type' => 'Academic Institution',
            'contact_name' => 'Dr. Helen C. Rivera',
            'contact_email' => 'h.rivera@wmsu.edu.ph',
            'documents' => ['MOU_WMSU_Extension_2025.pdf'],
            'expires' => now()->addDays(56)->toDateString(),
        ],
        [
            'id' => 4,
            'name' => 'Philippine Red Cross — Zamboanga Chapter',
            'type' => 'Humanitarian',
            'contact_name' => 'Mr. Jose A. Lim',
            'contact_email' => 'j.lim@redcross.org.ph',
            'documents' => ['MOU_PRC_Zamboanga_2025.pdf'],
            'expires' => now()->subDays(30)->toDateString(),
        ],
        [
            'id' => 5,
            'name' => 'Department of Social Welfare and Development — FO IX',
            'type' => 'National Government',
            'contact_name' => 'Ms. Ana Belinda T. Gomez',
            'contact_email' => 'ab.gomez@dswd.gov.ph',
            'documents' => ['MOU_DSWD_FO9_2024.pdf'],
            'expires' => now()->subDays(260)->toDateString(),
        ],
    ];
@endphp

@section('title', 'Partners | SDU-STMS')

@push('styles')
    <style>
        /* Plain scoped CSS (pt-*) so this page does not depend on a Tailwind rebuild. */
        .pt-card-head { display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .pt-card-title { margin: 0; font-size: 18px; font-weight: 700; line-height: 1.2; color: #1B2559; }
        .pt-card-sub { margin: 4px 0 0; font-size: 12px; line-height: 1.4; color: #64748B; }

        /* Status filter tabs */
        .pt-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 18px; }
        .pt-tab {
            display: inline-flex; align-items: center; gap: 7px; height: 32px; padding: 0 12px;
            border: 1px solid #CBD5E1; border-radius: 9999px; background: #fff;
            font-size: 11px; font-weight: 700; color: #1B2559; cursor: pointer; transition: background .15s, border-color .15s;
        }
        .pt-tab:hover { background: #F8FAFF; border-color: #94A3B8; }
        .pt-tab[aria-pressed="true"] { background: #1A237E; border-color: #1A237E; color: #fff; }
        .pt-tab-count {
            display: inline-flex; align-items: center; justify-content: center; min-width: 20px; height: 18px; padding: 0 6px;
            border-radius: 9999px; background: #EEF2FF; font-size: 10px; font-weight: 700; color: #1A237E;
        }
        .pt-tab[aria-pressed="true"] .pt-tab-count { background: rgba(255, 255, 255, .2); color: #fff; }
        .pt-dot { width: 8px; height: 8px; border-radius: 9999px; }
        .pt-dot--active { background: #10B981; }
        .pt-dot--expiring { background: #F59E0B; }
        .pt-dot--expired { background: #EF4444; }

        /* Toolbar */
        .pt-toolbar { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 12px; }
        .pt-search { position: relative; flex: 1 1 240px; min-width: 200px; }
        .pt-search svg { position: absolute; left: 11px; top: 50%; width: 15px; height: 15px; transform: translateY(-50%); color: #94A3B8; pointer-events: none; }
        .pt-input, .pt-select, .pt-textarea {
            width: 100%; height: 38px; padding: 0 12px; border: 1px solid #CBD5E1; border-radius: 8px; background: #fff;
            font: inherit; font-size: 12px; color: #1B2559; box-shadow: 0 1px 2px rgba(0, 0, 0, .04); transition: border-color .15s, box-shadow .15s;
        }
        .pt-search .pt-input { padding-left: 34px; }
        .pt-input::placeholder { color: #94A3B8; }
        .pt-input:focus, .pt-select:focus { outline: none; border-color: #1A237E; box-shadow: 0 0 0 3px rgba(26, 35, 126, .15); }
        .pt-input[aria-invalid="true"], .pt-select[aria-invalid="true"] { border-color: #DC2626; background: #FEF2F2; }
        .pt-select-wrap { position: relative; flex: 0 0 auto; }
        .pt-toolbar .pt-select-wrap { width: 200px; }
        .pt-select { appearance: none; padding-right: 32px; font-weight: 600; }
        .pt-select-wrap svg { position: absolute; right: 11px; top: 50%; width: 14px; height: 14px; transform: translateY(-50%); color: #1B2559; pointer-events: none; }
        .pt-link-btn {
            display: none; align-items: center; gap: 5px; height: 32px; padding: 0 10px; border: 0; border-radius: 6px; background: transparent;
            font-size: 11px; font-weight: 700; color: #1A237E; cursor: pointer;
        }
        .pt-link-btn:hover { background: #EEF2FF; }
        .pt-link-btn.is-visible { display: inline-flex; }
        .pt-link-btn svg { width: 14px; height: 14px; }
        .pt-meta { margin: 10px 0 0; font-size: 11px; font-weight: 600; color: #1B2559; }

        /* Table */
        .pt-scroll {
            margin-top: 8px; max-height: 440px; overflow: auto; border: 1px solid #E2E8F0; border-radius: 10px;
            scrollbar-width: thin; scrollbar-color: #9ca3af #f1f3f9;
        }
        .pt-scroll::-webkit-scrollbar { width: 7px; height: 7px; }
        .pt-scroll::-webkit-scrollbar-track { border-radius: 9999px; background: #f1f3f9; }
        .pt-scroll::-webkit-scrollbar-thumb { border-radius: 9999px; background: #9ca3af; }
        .pt-table { width: 100%; min-width: 940px; border-collapse: collapse; text-align: left; }
        .pt-table thead th {
            position: sticky; top: 0; z-index: 2; padding: 0 16px; height: 40px; background: #F4F7FE; white-space: nowrap;
            font-size: 10px; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; color: #1B2559;
        }
        .pt-sort {
            display: inline-flex; align-items: center; gap: 5px; padding: 4px 0; border: 0; background: transparent;
            font: inherit; letter-spacing: inherit; text-transform: inherit; color: inherit; cursor: pointer;
        }
        .pt-sort svg { width: 12px; height: 12px; opacity: .35; transition: opacity .15s; }
        .pt-sort:hover svg, th[aria-sort="ascending"] .pt-sort svg, th[aria-sort="descending"] .pt-sort svg { opacity: 1; }
        .pt-table tbody tr { transition: background .15s; }
        .pt-table tbody tr + tr td { border-top: 1px solid #EEF2F7; }
        .pt-table tbody tr:hover { background: #F8FAFF; }
        .pt-table td { padding: 14px 16px; font-size: 12px; line-height: 1.35; color: #1B2559; vertical-align: middle; }
        .pt-org { padding: 0; border: 0; background: transparent; font: inherit; font-size: 12px; font-weight: 700; text-align: left; color: #1B2559; cursor: pointer; }
        .pt-org:hover { color: #1A237E; text-decoration: underline; }
        .pt-type { color: #475569; }
        .pt-contact-name { display: block; }
        .pt-contact-mail { display: block; margin-top: 1px; font-size: 10px; color: #64748B; word-break: break-all; }
        .pt-doc { display: inline-flex; align-items: center; gap: 6px; max-width: 100%; color: #1B2559; }
        .pt-doc svg { width: 14px; height: 14px; flex: none; color: #64748B; }
        .pt-doc span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .pt-more { margin-left: 4px; font-size: 10px; font-weight: 700; color: #1A237E; white-space: nowrap; }

        .pt-badge { display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 9999px; font-size: 10px; font-weight: 700; white-space: nowrap; }
        .pt-badge--active { background: #D1FAE5; color: #047857; }
        .pt-badge--expiring { background: #FEF3C7; color: #92400E; }
        .pt-badge--expired { background: #FEE2E2; color: #B91C1C; }
        .pt-badge .pt-dot { width: 6px; height: 6px; background: currentColor; }

        .pt-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 32px; padding: 0 14px;
            border: 1px solid transparent; border-radius: 6px; font-size: 11px; font-weight: 700; cursor: pointer; transition: background .15s;
        }
        .pt-btn svg { width: 14px; height: 14px; }
        .pt-btn--view { background: #4318FF; color: #fff; }
        .pt-btn--view:hover { background: #3311CC; }
        .pt-btn--primary { height: 36px; padding: 0 18px; background: #10B981; color: #fff; font-size: 12px; box-shadow: 0 1px 2px rgba(0, 0, 0, .1); }
        .pt-btn--primary:hover { background: #059669; }
        .pt-btn--ghost { height: 36px; padding: 0 16px; border-color: #CBD5E1; background: #fff; color: #1B2559; font-size: 12px; }
        .pt-btn--ghost:hover { background: #F8FAFC; }
        .pt-btn--danger { height: 36px; padding: 0 16px; background: #EF4444; color: #fff; font-size: 12px; }
        .pt-btn--danger:hover { background: #DC2626; }
        .pt-btn--danger-ghost { height: 36px; padding: 0 14px; border-color: #FCA5A5; background: #fff; color: #B91C1C; font-size: 12px; }
        .pt-btn--danger-ghost:hover { background: #FEF2F2; }
        .pt-btn:focus-visible, .pt-tab:focus-visible, .pt-org:focus-visible, .pt-sort:focus-visible, .pt-link-btn:focus-visible, .pt-close:focus-visible {
            outline: 2px solid rgba(26, 35, 126, .55); outline-offset: 2px;
        }
        .pt-action-cell { width: 1%; white-space: nowrap; }

        .pt-empty { padding: 44px 16px !important; text-align: center; }
        .pt-empty-icon { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 9999px; background: #F1F5F9; color: #64748B; }
        .pt-empty-icon svg { width: 20px; height: 20px; }
        .pt-empty-title { margin: 10px 0 0; font-size: 13px; font-weight: 700; color: #1B2559; }
        .pt-empty-text { margin: 3px 0 0; font-size: 11px; color: #64748B; }
        .pt-empty .pt-btn { margin-top: 12px; }

        /* Modals */
        .pt-center { display: flex; min-height: 100%; align-items: center; justify-content: center; }
        .pt-panel {
            width: 100%; background: #fff; color: #1B2559; border: 4px solid #1A237E; border-radius: 12px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, .35); outline: none;
        }
        .pt-panel--view { max-width: 600px; }
        .pt-panel--form { max-width: 620px; }
        .pt-body { padding: 24px; }
        .pt-modal-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; }
        .pt-modal-title { margin: 0; font-size: 22px; font-weight: 700; line-height: 1.25; color: #000; overflow-wrap: anywhere; }
        .pt-modal-sub { margin: 4px 0 0; font-size: 11px; color: #64748B; }
        .pt-chips { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 8px; }
        .pt-chip { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 9999px; background: #EEF2FF; font-size: 10px; font-weight: 700; color: #1A237E; }
        .pt-close {
            display: flex; align-items: center; justify-content: center; flex: none; width: 28px; height: 28px; margin-top: 2px;
            border: 0; border-radius: 6px; background: transparent; color: #1B2559; cursor: pointer;
        }
        .pt-close:hover { background: #F1F5F9; }
        .pt-close svg { width: 16px; height: 16px; }

        .pt-notice { display: flex; align-items: flex-start; gap: 8px; margin-top: 16px; padding: 10px 12px; border-radius: 8px; font-size: 11px; line-height: 1.4; font-weight: 600; }
        .pt-notice svg { width: 15px; height: 15px; flex: none; margin-top: 1px; }
        .pt-notice--active { background: #ECFDF5; color: #047857; }
        .pt-notice--expiring { background: #FFFBEB; color: #92400E; }
        .pt-notice--expired { background: #FEF2F2; color: #B91C1C; }

        .pt-section { margin-top: 16px; }
        .pt-section-title { margin: 0 0 6px; font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #64748B; }
        .pt-box { padding: 12px 14px; border: 1px solid #E2E8F0; border-radius: 8px; background: #F8FAFC; }
        .pt-box-name { margin: 0; font-size: 13px; font-weight: 700; }
        .pt-box-mail { display: inline-block; margin-top: 2px; font-size: 12px; color: #1A237E; text-decoration: none; word-break: break-all; }
        .pt-box-mail:hover { text-decoration: underline; }
        .pt-doc-list { display: grid; gap: 6px; margin: 0; padding: 0; list-style: none; }
        .pt-doc-row { display: flex; align-items: center; gap: 10px; padding: 8px 12px; border: 1px solid #E2E8F0; border-radius: 8px; background: #fff; }
        .pt-doc-row > svg { width: 16px; height: 16px; flex: none; color: #64748B; }
        .pt-doc-name { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 12px; font-weight: 600; }
        .pt-doc-btn { height: 28px; padding: 0 10px; border: 1px solid #CBD5E1; border-radius: 6px; background: #fff; font-size: 11px; font-weight: 700; color: #1A237E; cursor: pointer; }
        .pt-doc-btn:hover { background: #EEF2FF; }
        .pt-doc-remove { display: flex; align-items: center; justify-content: center; width: 24px; height: 24px; border: 0; border-radius: 6px; background: transparent; color: #64748B; cursor: pointer; }
        .pt-doc-remove:hover { background: #FEE2E2; color: #B91C1C; }
        .pt-doc-remove svg { width: 14px; height: 14px; }
        .pt-doc-empty { margin: 0; font-size: 11px; font-style: italic; color: #94A3B8; }

        .pt-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; margin-top: 20px; }
        .pt-foot[hidden], .pt-confirm[hidden] { display: none; }
        .pt-foot-right { display: flex; flex-wrap: wrap; gap: 10px; margin-left: auto; }
        .pt-confirm { margin-top: 16px; padding: 12px 14px; border: 1px solid #FCA5A5; border-radius: 8px; background: #FEF2F2; }
        .pt-confirm p { margin: 0; font-size: 12px; font-weight: 600; color: #7F1D1D; }
        .pt-confirm-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }

        /* Form */
        .pt-form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-top: 18px; }
        .pt-field--full { grid-column: 1 / -1; }
        .pt-label { display: block; margin-bottom: 5px; font-size: 11px; font-weight: 700; color: #1B2559; }
        .pt-req { color: #DC2626; }
        .pt-hint { margin: 4px 0 0; font-size: 10px; color: #64748B; }
        .pt-error { margin: 4px 0 0; font-size: 10px; font-weight: 700; color: #DC2626; }
        .pt-error[hidden] { display: none; }
        .pt-upload {
            display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 16px; border: 2px dashed #CBD5E1; border-radius: 8px;
            background: #F8FAFC; text-align: center; cursor: pointer; transition: background .15s, border-color .15s;
        }
        .pt-upload:hover, .pt-upload:focus-within { border-color: #1A237E; background: #F5F7FF; }
        .pt-upload svg { width: 20px; height: 20px; color: #1A237E; }
        .pt-upload strong { font-size: 12px; }
        .pt-upload span { font-size: 10px; color: #64748B; }
        .pt-upload input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
        #partnerFormDocs { margin-top: 8px; }

        .pt-toast {
            position: fixed; right: 16px; bottom: 16px; z-index: 60; display: none; max-width: 360px; align-items: flex-start; gap: 10px;
            padding: 12px 16px; border: 1px solid rgba(16, 185, 129, .4); border-radius: 12px; background: #fff; box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
            font-size: 12px; font-weight: 600; line-height: 1.4; color: #1B2559; pointer-events: none;
        }
        .pt-toast.is-visible { display: flex; }
        .pt-toast-icon { display: flex; align-items: center; justify-content: center; flex: none; width: 24px; height: 24px; border-radius: 9999px; background: #ECFDF5; color: #10B981; }
        .pt-toast-icon svg { width: 14px; height: 14px; }

        @media (max-width: 560px) {
            .pt-form-grid { grid-template-columns: 1fr; }
            .pt-body { padding: 18px; }
            .pt-toolbar .pt-select-wrap { width: 100%; }
        }

        @media (prefers-reduced-motion: reduce) {
            .pt-tab, .pt-btn, .pt-input, .pt-select, .pt-table tbody tr { transition: none; }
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
                        Partner Organizations
                    </h1>
                    <p class="mt-1 text-[14px] font-bold leading-snug text-[#1B2559]">
                        Manage partner institutions associated with your office; other offices remain view-only.
                    </p>
                </div>
            </div>

            <div class="ml-auto flex w-full shrink-0 flex-wrap items-center justify-end gap-2 sm:mr-11 lg:w-auto">
                <button
                    type="button"
                    id="addPartnerButton"
                    aria-haspopup="dialog"
                    class="flex h-9 items-center justify-center gap-1.5 rounded-lg bg-[#10B981] px-3.5 text-[11px]
                           font-bold text-white shadow-sm transition hover:bg-[#059669] focus:outline-none
                           focus-visible:ring-2 focus-visible:ring-[#10B981]/40"
                >
                    <i data-lucide="plus" class="h-4 w-4" aria-hidden="true"></i>
                    Add Partner
                </button>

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
        <section aria-labelledby="partners-heading">
            <article class="w-full rounded-xl border-[4px] border-[#1A237E] bg-white p-4 shadow-sm sm:p-6">
                <div class="pt-card-head">
                    <div>
                        <h2 id="partners-heading" class="pt-card-title">Partner directory</h2>
                        <p class="pt-card-sub">
                            Add and edit partner records associated with {{ $officeCode }}; records from other offices are view-only.
                        </p>
                    </div>
                </div>

                <!-- Status quick filters -->
                <div class="pt-tabs" role="group" aria-label="Filter by MOA/MOU status">
                    <button type="button" class="pt-tab" data-status-tab="all" aria-pressed="true">
                        All <span class="pt-tab-count" data-count="all">0</span>
                    </button>
                    <button type="button" class="pt-tab" data-status-tab="active" aria-pressed="false">
                        <span class="pt-dot pt-dot--active" aria-hidden="true"></span> Active
                        <span class="pt-tab-count" data-count="active">0</span>
                    </button>
                    <button type="button" class="pt-tab" data-status-tab="expiring" aria-pressed="false">
                        <span class="pt-dot pt-dot--expiring" aria-hidden="true"></span> Expiring soon
                        <span class="pt-tab-count" data-count="expiring">0</span>
                    </button>
                    <button type="button" class="pt-tab" data-status-tab="expired" aria-pressed="false">
                        <span class="pt-dot pt-dot--expired" aria-hidden="true"></span> Expired
                        <span class="pt-tab-count" data-count="expired">0</span>
                    </button>
                </div>

                <!-- Search and type filter -->
                <div class="pt-toolbar">
                    <div class="pt-search">
                        <label for="partnerSearch" class="sr-only">Search partners</label>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                        <input
                            type="search"
                            id="partnerSearch"
                            class="pt-input"
                            placeholder="Search by organization, contact, or document..."
                            autocomplete="off"
                        >
                    </div>

                    <div class="pt-select-wrap">
                        <label for="partnerTypeFilter" class="sr-only">Filter by type</label>
                        <select id="partnerTypeFilter" class="pt-select">
                            <option value="">All types</option>
                            @foreach ($partnerTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                    </div>

                    <button type="button" id="partnerClearFilters" class="pt-link-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        Clear filters
                    </button>
                </div>

                <p id="partnerCount" class="pt-meta" role="status" aria-live="polite"></p>

                <!-- Table -->
                <div class="pt-scroll" tabindex="0" role="region" aria-label="Partner organizations table">
                    <table class="pt-table">
                        <thead>
                            <tr>
                                <th scope="col" aria-sort="none" data-sort-th="name" style="width: 30%">
                                    <button type="button" class="pt-sort" data-sort="name">
                                        Organization
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></svg>
                                    </button>
                                </th>
                                <th scope="col" style="width: 12%">Type</th>
                                <th scope="col" style="width: 20%">Contact</th>
                                <th scope="col" style="width: 20%">MOA/MOU and related documents</th>
                                <th scope="col" aria-sort="none" data-sort-th="expires" style="width: 12%">
                                    <button type="button" class="pt-sort" data-sort="expires">
                                        Expiry
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></svg>
                                    </button>
                                </th>
                                <th scope="col" style="width: 6%">Action</th>
                            </tr>
                        </thead>
                        <tbody id="partnerBody"></tbody>
                    </table>
                </div>
            </article>
        </section>
    </main>

    <script type="application/json" id="partnerData">{!! json_encode($partners, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    <!-- View partner modal -->
    <div
        id="partnerViewModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="pt-center">
            <section class="pt-panel pt-panel--view" role="dialog" aria-modal="true" aria-labelledby="partnerViewTitle" tabindex="-1">
                <div class="pt-body">
                    <div class="pt-modal-head">
                        <div style="min-width:0">
                            <h2 id="partnerViewTitle" class="pt-modal-title"></h2>
                            <div class="pt-chips">
                                <span id="partnerViewType" class="pt-chip"></span>
                                <span id="partnerViewBadge"></span>
                            </div>
                        </div>
                        <button type="button" class="pt-close" data-view-close aria-label="Close partner details">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div id="partnerViewNotice"></div>

                    <div class="pt-section">
                        <h3 class="pt-section-title">Contact person</h3>
                        <div class="pt-box">
                            <p id="partnerViewContact" class="pt-box-name"></p>
                            <a id="partnerViewEmail" class="pt-box-mail" href="#"></a>
                        </div>
                    </div>

                    <div class="pt-section">
                        <h3 class="pt-section-title">MOA/MOU and related documents</h3>
                        <ul id="partnerViewDocs" class="pt-doc-list"></ul>
                    </div>

                    <div id="partnerViewConfirm" class="pt-confirm" hidden>
                        <p id="partnerViewConfirmText"></p>
                        <div class="pt-confirm-actions">
                            <button type="button" class="pt-btn pt-btn--danger" id="partnerConfirmRemove">Remove partner</button>
                            <button type="button" class="pt-btn pt-btn--ghost" id="partnerCancelRemove">Keep partner</button>
                        </div>
                    </div>

                    <div class="pt-foot" id="partnerViewFoot">
                        <button type="button" class="pt-btn pt-btn--danger-ghost" id="partnerRemoveButton">Remove</button>
                        <div class="pt-foot-right">
                            <button type="button" class="pt-btn pt-btn--ghost" data-view-close>Close</button>
                            <button type="button" class="pt-btn pt-btn--primary" id="partnerEditButton">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                Edit partner
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Add / edit partner modal -->
    <div
        id="partnerFormModal"
        class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 p-4 sm:p-6"
        aria-hidden="true"
    >
        <div class="pt-center">
            <section class="pt-panel pt-panel--form" role="dialog" aria-modal="true" aria-labelledby="partnerFormTitle" tabindex="-1">
                <form id="partnerForm" class="pt-body" novalidate>
                    <div class="pt-modal-head">
                        <div style="min-width:0">
                            <h2 id="partnerFormTitle" class="pt-modal-title">Add partner</h2>
                            <p class="pt-modal-sub">Fields marked <span class="pt-req">*</span> are required. This is a frontend preview; nothing is saved to the database yet.</p>
                        </div>
                        <button type="button" class="pt-close" data-form-close aria-label="Close partner form">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="pt-form-grid">
                        <div class="pt-field pt-field--full">
                            <label class="pt-label" for="fieldName">Organization name <span class="pt-req">*</span></label>
                            <input type="text" id="fieldName" class="pt-input" autocomplete="off" placeholder="e.g. Zamboanga City Health Office">
                            <p class="pt-error" data-error-for="fieldName" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldType">Type <span class="pt-req">*</span></label>
                            <div class="pt-select-wrap" style="width:100%">
                                <select id="fieldType" class="pt-select">
                                    <option value="">Select a type</option>
                                    @foreach ($partnerTypes as $type)
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endforeach
                                </select>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </div>
                            <p class="pt-error" data-error-for="fieldType" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldExpires">Agreement expiry date <span class="pt-req">*</span></label>
                            <input type="date" id="fieldExpires" class="pt-input">
                            <p class="pt-error" data-error-for="fieldExpires" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldContactName">Contact person <span class="pt-req">*</span></label>
                            <input type="text" id="fieldContactName" class="pt-input" autocomplete="off" placeholder="e.g. Dr. Helen C. Rivera">
                            <p class="pt-error" data-error-for="fieldContactName" hidden></p>
                        </div>

                        <div class="pt-field">
                            <label class="pt-label" for="fieldContactEmail">Contact email <span class="pt-req">*</span></label>
                            <input type="email" id="fieldContactEmail" class="pt-input" autocomplete="off" placeholder="name@organization.org">
                            <p class="pt-error" data-error-for="fieldContactEmail" hidden></p>
                        </div>

                        <div class="pt-field pt-field--full">
                            <span class="pt-label" id="fieldDocsLabel">MOA/MOU and related documents</span>
                            <label class="pt-upload" for="fieldDocs">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                                <strong>Choose files to attach</strong>
                                <span>PDF, DOC or DOCX. Only file names are kept in this preview.</span>
                                <input type="file" id="fieldDocs" accept=".pdf,.doc,.docx" multiple aria-labelledby="fieldDocsLabel">
                            </label>
                            <ul id="partnerFormDocs" class="pt-doc-list"></ul>
                        </div>
                    </div>

                    <div class="pt-foot">
                        <div class="pt-foot-right">
                            <button type="button" class="pt-btn pt-btn--ghost" data-form-close>Cancel</button>
                            <button type="submit" class="pt-btn pt-btn--primary" id="partnerFormSubmit">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                <span id="partnerFormSubmitLabel">Add partner</span>
                            </button>
                        </div>
                    </div>
                </form>
            </section>
        </div>
    </div>

    <!-- Feedback toast -->
    <div id="partnerToast" class="pt-toast" role="status" aria-live="polite">
        <span class="pt-toast-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
        </span>
        <p id="partnerToastText" style="margin:0"></p>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const $ = (id) => document.getElementById(id);

            const dataElement = $('partnerData');
            let partners = dataElement ? JSON.parse(dataElement.textContent) : [];
            let nextId = partners.reduce((max, partner) => Math.max(max, partner.id), 0) + 1;

            const state = { status: 'all', query: '', type: '', sortKey: null, sortDir: null };
            const EXPIRING_DAYS = 90;

            const body = $('partnerBody');
            const countLabel = $('partnerCount');
            const searchInput = $('partnerSearch');
            const typeFilter = $('partnerTypeFilter');
            const clearButton = $('partnerClearFilters');

            const viewModal = $('partnerViewModal');
            const viewPanel = viewModal.querySelector('[role="dialog"]');
            const formModal = $('partnerFormModal');
            const formPanel = formModal.querySelector('[role="dialog"]');
            const form = $('partnerForm');

            let viewedId = null;
            let editingId = null;
            let formDocs = [];
            let viewOpener = null;
            let formOpener = null;
            let toastTimer = null;

            /* ---------- Helpers ---------- */
            const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            }[character]));

            const parseISO = (value) => {
                const [year, month, day] = String(value).split('-').map(Number);
                return new Date(year, month - 1, day);
            };

            const daysLeft = (iso) => {
                const today = new Date();
                const start = new Date(today.getFullYear(), today.getMonth(), today.getDate());
                return Math.round((parseISO(iso) - start) / 86400000);
            };

            const formatDate = (iso) => parseISO(iso).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });

            const statusOf = (partner) => {
                const days = daysLeft(partner.expires);
                if (days < 0) return 'expired';
                if (days <= EXPIRING_DAYS) return 'expiring';
                return 'active';
            };

            const plural = (count, word) => `${count} ${word}${count === 1 ? '' : 's'}`;

            const badgeLabel = (partner) => {
                const days = daysLeft(partner.expires);
                const status = statusOf(partner);
                if (status === 'expired') return 'Expired';
                if (status === 'expiring') return days === 0 ? 'Expires today' : `Expires in ${days}d`;
                return 'Active';
            };

            const badge = (partner) => {
                const status = statusOf(partner);
                return `<span class="pt-badge pt-badge--${status}"><span class="pt-dot" aria-hidden="true"></span>${escapeHtml(badgeLabel(partner))}</span>`;
            };

            const lockScroll = () => {
                const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
                document.documentElement.style.setProperty('--scrollbar-width', `${scrollbarWidth}px`);
                document.body.classList.add('scroll-locked');
            };

            const unlockScroll = () => document.body.classList.remove('scroll-locked');

            const trapTab = (event, container, panel) => {
                if (event.key !== 'Tab') return;

                const focusable = [...container.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                )].filter((element) => element.getClientRects().length > 0 && !element.closest('[hidden]'));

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
            };

            const showToast = (message) => {
                const toast = $('partnerToast');
                $('partnerToastText').textContent = message;
                toast.classList.add('is-visible');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 3600);
            };

            const fileIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5Z"/><path d="M14 2v6h6M9 13h6M9 17h6"/></svg>';
            const removeIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>';

            /* ---------- Filtering, sorting, rendering ---------- */
            const filteredPartners = () => {
                const query = state.query.trim().toLowerCase();

                const list = partners.filter((partner) => {
                    const haystack = [partner.name, partner.type, partner.contact_name, partner.contact_email, ...partner.documents]
                        .join(' ').toLowerCase();

                    return (state.status === 'all' || statusOf(partner) === state.status)
                        && (!state.type || partner.type === state.type)
                        && (!query || haystack.includes(query));
                });

                if (state.sortKey) {
                    const direction = state.sortDir === 'desc' ? -1 : 1;

                    list.sort((a, b) => {
                        if (state.sortKey === 'expires') {
                            return (parseISO(a.expires) - parseISO(b.expires)) * direction;
                        }

                        return a.name.localeCompare(b.name) * direction;
                    });
                }

                return list;
            };

            const updateTabs = () => {
                const counts = { all: partners.length, active: 0, expiring: 0, expired: 0 };
                partners.forEach((partner) => { counts[statusOf(partner)] += 1; });

                document.querySelectorAll('[data-count]').forEach((element) => {
                    element.textContent = counts[element.dataset.count];
                });

                document.querySelectorAll('[data-status-tab]').forEach((tab) => {
                    tab.setAttribute('aria-pressed', String(tab.dataset.statusTab === state.status));
                });
            };

            const updateSortHeaders = () => {
                document.querySelectorAll('[data-sort-th]').forEach((th) => {
                    const active = th.dataset.sortTh === state.sortKey;
                    th.setAttribute('aria-sort', active ? (state.sortDir === 'desc' ? 'descending' : 'ascending') : 'none');
                });
            };

            const emptyRow = (hasPartners) => `
                <tr>
                    <td colspan="6" class="pt-empty">
                        <span class="pt-empty-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                ${hasPartners
                                    ? '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M8 11h6"/>'
                                    : '<path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>'}
                            </svg>
                        </span>
                        <p class="pt-empty-title">${hasPartners ? 'No partners match your filters.' : 'No partners yet.'}</p>
                        <p class="pt-empty-text">${hasPartners ? 'Try a different search, status, or type.' : 'Add your first partner organization to get started.'}</p>
                        <button type="button" class="pt-btn ${hasPartners ? 'pt-btn--ghost' : 'pt-btn--primary'}" data-empty-action="${hasPartners ? 'clear' : 'add'}">
                            ${hasPartners ? 'Clear filters' : 'Add partner'}
                        </button>
                    </td>
                </tr>`;

            const render = () => {
                const list = filteredPartners();
                const filtersActive = state.status !== 'all' || state.type || state.query.trim();

                updateTabs();
                updateSortHeaders();
                clearButton.classList.toggle('is-visible', Boolean(filtersActive));

                countLabel.textContent = partners.length === 0
                    ? '0 partners.'
                    : `Showing ${list.length} of ${plural(partners.length, 'partner')}.`;

                if (list.length === 0) {
                    body.innerHTML = emptyRow(partners.length > 0);
                    return;
                }

                body.innerHTML = list.map((partner) => {
                    const firstDoc = partner.documents[0];
                    const extra = partner.documents.length - 1;

                    return `
                        <tr>
                            <td>
                                <button type="button" class="pt-org" data-view="${partner.id}" title="View ${escapeHtml(partner.name)}">
                                    ${escapeHtml(partner.name)}
                                </button>
                            </td>
                            <td class="pt-type">${escapeHtml(partner.type)}</td>
                            <td>
                                <span class="pt-contact-name">${escapeHtml(partner.contact_name)}</span>
                                <span class="pt-contact-mail">${escapeHtml(partner.contact_email)}</span>
                            </td>
                            <td>
                                ${firstDoc
                                    ? `<span class="pt-doc" title="${escapeHtml(partner.documents.join(', '))}">${fileIcon}<span>${escapeHtml(firstDoc)}</span>${extra > 0 ? `<span class="pt-more">+${extra} more</span>` : ''}</span>`
                                    : '<span class="pt-doc-empty">No documents</span>'}
                            </td>
                            <td title="${escapeHtml(formatDate(partner.expires))}">${badge(partner)}</td>
                            <td class="pt-action-cell">
                                <button type="button" class="pt-btn pt-btn--view" data-view="${partner.id}" aria-label="View ${escapeHtml(partner.name)}">View</button>
                            </td>
                        </tr>`;
                }).join('');
            };

            /* ---------- Filter / sort events ---------- */
            document.querySelectorAll('[data-status-tab]').forEach((tab) => {
                tab.addEventListener('click', () => {
                    state.status = tab.dataset.statusTab;
                    render();
                });
            });

            searchInput.addEventListener('input', () => {
                state.query = searchInput.value;
                render();
            });

            typeFilter.addEventListener('change', () => {
                state.type = typeFilter.value;
                render();
            });

            const resetFilters = () => {
                state.status = 'all';
                state.query = '';
                state.type = '';
                searchInput.value = '';
                typeFilter.value = '';
                render();
                searchInput.focus();
            };

            clearButton.addEventListener('click', resetFilters);

            document.querySelectorAll('[data-sort]').forEach((button) => {
                button.addEventListener('click', () => {
                    const key = button.dataset.sort;

                    if (state.sortKey !== key) {
                        state.sortKey = key;
                        state.sortDir = 'asc';
                    } else if (state.sortDir === 'asc') {
                        state.sortDir = 'desc';
                    } else {
                        state.sortKey = null;
                        state.sortDir = null;
                    }

                    render();
                });
            });

            body.addEventListener('click', (event) => {
                const viewTrigger = event.target.closest('[data-view]');

                if (viewTrigger) {
                    openView(Number(viewTrigger.dataset.view), viewTrigger);
                    return;
                }

                const emptyAction = event.target.closest('[data-empty-action]');

                if (emptyAction) {
                    if (emptyAction.dataset.emptyAction === 'clear') resetFilters();
                    else openForm(null, emptyAction);
                }
            });

            /* ---------- View modal ---------- */
            const resetRemoveConfirm = () => {
                $('partnerViewConfirm').hidden = true;
                $('partnerViewFoot').hidden = false;
            };

            const noticeFor = (partner) => {
                const days = daysLeft(partner.expires);
                const status = statusOf(partner);
                const date = formatDate(partner.expires);
                const icon = status === 'active'
                    ? '<path d="M20 6 9 17l-5-5"/>'
                    : '<circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/>';

                let text;
                if (status === 'expired') text = `This agreement expired on ${date} (${plural(Math.abs(days), 'day')} ago). Upload a renewed MOA/MOU to keep this partnership current.`;
                else if (status === 'expiring') text = days === 0 ? `This agreement expires today (${date}).` : `This agreement expires on ${date}, in ${plural(days, 'day')}. Start the renewal soon.`;
                else text = `This agreement is active until ${date}.`;

                return `<div class="pt-notice pt-notice--${status}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${icon}</svg><span>${escapeHtml(text)}</span></div>`;
            };

            const closeView = ({ restoreFocus = true } = {}) => {
                if (viewModal.classList.contains('hidden')) return;

                viewModal.classList.add('hidden');
                viewModal.setAttribute('aria-hidden', 'true');
                unlockScroll();
                resetRemoveConfirm();

                if (restoreFocus && viewOpener && document.contains(viewOpener)) {
                    viewOpener.focus({ preventScroll: true });
                }
            };

            function openView(id, opener) {
                const partner = partners.find((item) => item.id === id);
                if (!partner) return;

                viewedId = id;
                viewOpener = opener || document.activeElement;
                resetRemoveConfirm();

                $('partnerViewTitle').textContent = partner.name;
                $('partnerViewType').textContent = partner.type;
                $('partnerViewBadge').innerHTML = badge(partner);
                $('partnerViewNotice').innerHTML = noticeFor(partner);
                $('partnerViewContact').textContent = partner.contact_name;
                $('partnerViewEmail').textContent = partner.contact_email;
                $('partnerViewEmail').href = `mailto:${partner.contact_email}`;

                $('partnerViewDocs').innerHTML = partner.documents.length
                    ? partner.documents.map((name) => `
                        <li class="pt-doc-row">
                            ${fileIcon}
                            <span class="pt-doc-name" title="${escapeHtml(name)}">${escapeHtml(name)}</span>
                            <button type="button" class="pt-doc-btn" data-doc-open="${escapeHtml(name)}">Open</button>
                        </li>`).join('')
                    : '<li><p class="pt-doc-empty">No documents attached yet. Edit this partner to add one.</p></li>';

                lockScroll();
                viewModal.classList.remove('hidden');
                viewModal.setAttribute('aria-hidden', 'false');
                viewPanel.focus({ preventScroll: true });
            }

            $('partnerViewDocs').addEventListener('click', (event) => {
                if (event.target.closest('[data-doc-open]')) {
                    showToast('Document preview is not available yet. Files are not stored in this preview.');
                }
            });

            viewModal.querySelectorAll('[data-view-close]').forEach((button) => button.addEventListener('click', () => closeView()));
            viewModal.addEventListener('click', (event) => { if (!viewPanel.contains(event.target)) closeView(); });
            viewModal.addEventListener('keydown', (event) => trapTab(event, viewModal, viewPanel));

            $('partnerRemoveButton').addEventListener('click', () => {
                const partner = partners.find((item) => item.id === viewedId);
                if (!partner) return;

                $('partnerViewConfirmText').textContent = `Remove ${partner.name} from the directory? This cannot be undone.`;
                $('partnerViewConfirm').hidden = false;
                $('partnerViewFoot').hidden = true;
                $('partnerCancelRemove').focus();
            });

            $('partnerCancelRemove').addEventListener('click', () => {
                resetRemoveConfirm();
                $('partnerRemoveButton').focus();
            });

            $('partnerConfirmRemove').addEventListener('click', () => {
                const partner = partners.find((item) => item.id === viewedId);
                if (!partner) return;

                partners = partners.filter((item) => item.id !== viewedId);
                viewOpener = searchInput;
                closeView();
                render();
                showToast(`${partner.name} was removed.`);
            });

            $('partnerEditButton').addEventListener('click', () => {
                const partner = partners.find((item) => item.id === viewedId);
                if (!partner) return;

                const opener = viewOpener;
                closeView({ restoreFocus: false });
                openForm(partner, opener);
            });

            /* ---------- Add / edit form ---------- */
            const fields = {
                name: $('fieldName'),
                type: $('fieldType'),
                expires: $('fieldExpires'),
                contactName: $('fieldContactName'),
                contactEmail: $('fieldContactEmail'),
            };

            const setError = (field, message) => {
                const error = form.querySelector(`[data-error-for="${field.id}"]`);
                if (!error) return;

                error.textContent = message || '';
                error.hidden = !message;
                if (message) field.setAttribute('aria-invalid', 'true');
                else field.removeAttribute('aria-invalid');
            };

            const clearErrors = () => Object.values(fields).forEach((field) => setError(field, ''));

            const renderFormDocs = () => {
                $('partnerFormDocs').innerHTML = formDocs.map((name, index) => `
                    <li class="pt-doc-row">
                        ${fileIcon}
                        <span class="pt-doc-name" title="${escapeHtml(name)}">${escapeHtml(name)}</span>
                        <button type="button" class="pt-doc-remove" data-doc-remove="${index}" aria-label="Remove ${escapeHtml(name)}">${removeIcon}</button>
                    </li>`).join('');
            };

            const validate = () => {
                clearErrors();
                const errors = [];
                const add = (field, message) => { setError(field, message); errors.push(field); };

                if (!fields.name.value.trim()) add(fields.name, 'Enter the organization name.');
                if (!fields.type.value) add(fields.type, 'Select a partner type.');
                if (!fields.contactName.value.trim()) add(fields.contactName, 'Enter a contact person.');

                const email = fields.contactEmail.value.trim();
                if (!email) add(fields.contactEmail, 'Enter a contact email.');
                else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) add(fields.contactEmail, 'Enter a valid email, like name@organization.org.');

                if (!fields.expires.value) add(fields.expires, 'Choose the agreement expiry date.');

                return errors;
            };

            const closeForm = ({ restoreFocus = true } = {}) => {
                if (formModal.classList.contains('hidden')) return;

                formModal.classList.add('hidden');
                formModal.setAttribute('aria-hidden', 'true');
                unlockScroll();

                if (restoreFocus && formOpener && document.contains(formOpener)) {
                    formOpener.focus({ preventScroll: true });
                }
            };

            function openForm(partner, opener) {
                editingId = partner ? partner.id : null;
                formOpener = opener || document.activeElement;

                form.reset();
                clearErrors();

                $('partnerFormTitle').textContent = partner ? 'Edit partner' : 'Add partner';
                $('partnerFormSubmitLabel').textContent = partner ? 'Save changes' : 'Add partner';

                fields.name.value = partner?.name ?? '';
                fields.type.value = partner?.type ?? '';
                fields.expires.value = partner?.expires ?? '';
                fields.contactName.value = partner?.contact_name ?? '';
                fields.contactEmail.value = partner?.contact_email ?? '';
                formDocs = partner ? [...partner.documents] : [];
                renderFormDocs();

                lockScroll();
                formModal.classList.remove('hidden');
                formModal.setAttribute('aria-hidden', 'false');
                fields.name.focus({ preventScroll: true });
            }

            $('addPartnerButton').addEventListener('click', (event) => openForm(null, event.currentTarget));

            $('fieldDocs').addEventListener('change', (event) => {
                [...event.target.files].forEach((file) => {
                    if (!formDocs.includes(file.name)) formDocs.push(file.name);
                });
                event.target.value = '';
                renderFormDocs();
            });

            $('partnerFormDocs').addEventListener('click', (event) => {
                const remove = event.target.closest('[data-doc-remove]');
                if (!remove) return;

                formDocs.splice(Number(remove.dataset.docRemove), 1);
                renderFormDocs();
            });

            Object.values(fields).forEach((field) => {
                field.addEventListener('input', () => setError(field, ''));
                field.addEventListener('change', () => setError(field, ''));
            });

            form.addEventListener('submit', (event) => {
                event.preventDefault();

                const errors = validate();

                if (errors.length > 0) {
                    errors[0].focus();
                    return;
                }

                const record = {
                    name: fields.name.value.trim(),
                    type: fields.type.value,
                    contact_name: fields.contactName.value.trim(),
                    contact_email: fields.contactEmail.value.trim(),
                    documents: [...formDocs],
                    expires: fields.expires.value,
                };

                const wasEditing = editingId !== null;

                if (wasEditing) {
                    partners = partners.map((partner) => (partner.id === editingId ? { ...partner, ...record } : partner));
                } else {
                    partners = [{ id: nextId++, ...record }, ...partners];
                }

                formOpener = wasEditing ? formOpener : $('addPartnerButton');
                closeForm();
                render();
                showToast(wasEditing ? `Changes to ${record.name} were saved.` : `${record.name} was added to the directory.`);
            });

            formModal.querySelectorAll('[data-form-close]').forEach((button) => button.addEventListener('click', () => closeForm()));
            formModal.addEventListener('click', (event) => { if (!formPanel.contains(event.target)) closeForm(); });
            formModal.addEventListener('keydown', (event) => trapTab(event, formModal, formPanel));

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;

                if (!formModal.classList.contains('hidden')) closeForm();
                else if (!viewModal.classList.contains('hidden')) closeView();
            });

            render();
        });
    </script>
@endpush