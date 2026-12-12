@extends('layouts.staff')

@section('title', 'My Competencies | SDU-STMS')

@section('content')
    <header class="z-20 bg-[#F4F7FE] pb-3 lg:sticky lg:top-0">
        <div class="flex flex-wrap items-start justify-between gap-4 px-4 pt-8 sm:px-6 sm:pt-10 lg:px-8">
            <div class="flex min-w-0 flex-1 items-start gap-3 pr-14 sm:pr-0">
                <button
                    type="button"
                    id="sidebarToggle"
                    class="rounded-lg p-2 text-[#1B2559] transition-colors hover:bg-white lg:hidden"
                    aria-label="Toggle navigation"
                >
                    <i data-lucide="menu" class="h-6 w-6"></i>
                </button>

                <div class="min-w-0">
                    <h1 class="text-[26px] font-bold leading-none tracking-tight text-[#1B2559]">
                        My Competencies &amp; Knowledge
                    </h1>
                    <p class="mt-1 text-[14px] font-semibold leading-snug text-[#1B2559]">
                        Your mapped competencies and knowledge areas, with the trainings that used each (view only).
                    </p>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 px-4 pb-12 pt-6 sm:px-6 lg:px-8">
        <section
            aria-labelledby="competencies-heading"
            class="rounded-xl border-[4px] border-[#1A237E] bg-white p-6 shadow-sm"
        >
            <h2 id="competencies-heading" class="text-[16px] font-bold leading-tight text-[#1B2559]">
                My Competencies &amp; Knowledge
            </h2>
            <p class="mt-1 text-[13px] leading-snug text-[#1B2559]">
                Competencies and knowledge areas mapped to your staff record, built from your training tags.
            </p>

            <div class="mt-4 space-y-3">
                <section aria-labelledby="competency-tags-heading">
                    <h3 id="competency-tags-heading" class="text-[12px] font-bold text-[#1B2559]">
                        Competencies
                    </h3>
                    <p class="mt-1 text-[11px] text-slate-400">No competency tags yet.</p>
                </section>

                <section aria-labelledby="knowledge-areas-heading">
                    <h3 id="knowledge-areas-heading" class="text-[12px] font-bold text-[#1B2559]">
                        Knowledge areas
                    </h3>
                    <p class="mt-1 text-[11px] text-slate-400">No knowledge-area tags yet.</p>
                </section>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
                <div class="col-span-full rounded-xl border border-dashed border-slate-200 bg-[#FAFBFF] px-5 py-10 text-center">
                    <span
                        class="mx-auto flex h-10 w-10 items-center justify-center rounded-full bg-[#EEF2FF] text-[#4318FF]"
                        aria-hidden="true"
                    >
                        <i data-lucide="target" class="h-5 w-5"></i>
                    </span>
                    <h3 class="mt-3 text-[14px] font-bold text-[#1B2559]">
                        No competencies or knowledge areas yet
                    </h3>
                    <p class="mt-1 text-[12px] leading-snug text-slate-500">
                        Mapped areas and their training details will appear here when available.
                    </p>
                </div>
            </div>
        </section>
    </main>
@endsection
