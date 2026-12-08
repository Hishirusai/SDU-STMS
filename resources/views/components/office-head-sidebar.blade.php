@props(['office' => null, 'toggleOnly' => false])

@if ($toggleOnly)
    <button
        type="button"
        id="sidebarToggle"
        class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white text-[#1B2559] shadow-sm transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1A237E]/30 md:hidden"
        aria-label="Toggle navigation"
        aria-controls="sidebar"
        aria-expanded="false"
    >
        <i data-lucide="menu" class="h-5 w-5"></i>
    </button>
@else
    @php
        $officeLogos = [
            'ACCA' => 'images/offices/ACCA Logo.png',
            'ACES' => 'images/offices/ACES Logo.png',
            'ACLG' => 'images/offices/ACLG Logo.png',
            'ALTEC' => 'images/offices/ALTEC Logo.png',
            'APC' => 'images/offices/APC Logo.png',
            'CCES' => 'images/offices/CCES Logo.png',
        ];

        $selectedOffice = strtoupper((string) (
            $office
            ?? auth()->user()?->office_code
            ?? request()->query('office', 'ACCA')
        ));

        if (! array_key_exists($selectedOffice, $officeLogos)) {
            $selectedOffice = 'ACCA';
        }

        $logoPath = $officeLogos[$selectedOffice];
        $officeLogo = file_exists(public_path($logoPath)) ? asset($logoPath) : null;

        $navItems = [
            ['label' => 'Dashboard', 'icon' => 'layout-grid', 'route' => 'office-head.dashboard'],
            ['label' => 'Directories', 'icon' => 'book-user', 'route' => 'office-head.directories'],
            ['label' => 'Staff Competencies', 'icon' => 'users', 'route' => 'office-head.staff-competencies'],
            ['label' => 'Partners', 'icon' => 'handshake', 'route' => 'office-head.partners'],
            ['label' => 'My Trainings', 'icon' => 'clipboard-list', 'route' => 'office-head.trainings'],
            ['label' => 'Training Evaluations', 'icon' => 'file-text', 'route' => 'office-head.evaluations'],
            ['label' => 'My Competencies', 'icon' => 'users', 'route' => 'office-head.my-competencies'],
            ['label' => 'Reports', 'icon' => 'file-bar-chart', 'route' => 'office-head.reports'],
            ['label' => 'Profile', 'icon' => 'user', 'route' => 'office-head.profile'],
        ];

        foreach ($navItems as &$item) {
            $routeName = $item['route'];

            if ($routeName !== null && \Illuminate\Support\Facades\Route::has($routeName)) {
                $item['url'] = route($routeName);
                $item['active'] = request()->routeIs($routeName);
            } else {
                $item['url'] = '#';
                $item['active'] = false;
            }
        }
        unset($item);
    @endphp

    <style>
        /*
         * Why this collapses smoothly:
         *  - Collapsed width is 5rem. With the nav's px-3 and each link's px-4, the icon
         *    centers sit exactly on the middle of the collapsed sidebar, so icons never move.
         *    The logo uses the same 0.75rem inset, so it lines up with them.
         *  - Text has a fixed size and position and only fades; it never reflows.
         *  - The header text block is exactly as tall as the logo and stays in the layout,
         *    so the header is the same height in both states and nothing jumps.
         */
        .sidebar {
            width: 20rem;
            max-width: 100%;
        }

        .sidebar-label {
            display: block;
            min-width: 0;
            margin-left: 1rem;
            white-space: nowrap;
            opacity: 1;
            visibility: visible;
            transition: opacity 200ms ease 100ms;
        }

        /* Header text beside the logo: fixed width, so it never re-wraps while resizing. */
        .sidebar-brand {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 3.5rem; /* same as the logo (h-14), so the text lines up with it */
            width: 12rem;
            flex-shrink: 0;
            margin-left: 1rem;
            opacity: 1;
            visibility: visible;
            transition: opacity 200ms ease 100ms;
        }

        /* System name stays on one line. */
        .sidebar-tagline {
            white-space: nowrap;
        }

        .sidebar-header {
            padding: 2rem 0.75rem 1.3rem;
            border-bottom: 1px solid rgba(112, 128, 144, 0.28);
        }

        .sidebar-office {
            font-weight: 300;
        }

        .sidebar-nav {
            scrollbar-width: thin;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                transition: transform 300ms ease;
            }
        }

        @media (min-width: 768px) {
            .sidebar {
                transition: width 300ms cubic-bezier(0.4, 0, 0.2, 1);
                will-change: width;
            }

            .sidebar-brand {
                width: 13rem;
            }

            .sidebar.is-collapsed {
                width: 5rem;
            }

            .sidebar.is-collapsed .sidebar-label,
            .sidebar.is-collapsed .sidebar-brand {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity 120ms ease, visibility 0s linear 120ms;
            }
        }

        /* Extra room only where the viewport can spare it. */
        @media (min-width: 1280px) {
            .sidebar {
                width: 22rem;
            }

            .sidebar-brand {
                width: 15rem;
            }

            .sidebar.is-collapsed {
                width: 5rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .sidebar,
            .sidebar-header,
            .sidebar-label,
            .sidebar-brand {
                transition: none !important;
            }
        }
    </style>

    <div id="sidebarOverlay" class="fixed inset-0 z-30 hidden bg-slate-950/50 md:hidden" aria-hidden="true"></div>

    <aside
        id="sidebar"
        class="sidebar fixed inset-y-0 left-0 z-40 flex shrink-0 -translate-x-full flex-col bg-[#1A237E] text-white shadow-[6px_0_18px_rgba(27,37,89,0.18)] md:sticky md:top-0 md:h-screen md:translate-x-0 md:transform-none md:shadow-none"
        aria-label="Main navigation"
    >
        <div class="sidebar-inner flex min-h-0 flex-1 flex-col overflow-hidden">
            <div class="sidebar-header relative flex shrink-0 items-center">
                <button
                    type="button"
                    id="sidebarLogoToggle"
                    class="sidebar-logo-toggle flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-white p-1 transition duration-200 hover:ring-2 hover:ring-white/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/60 active:scale-95"
                    aria-controls="sidebar"
                    aria-expanded="true"
                    aria-label="Collapse sidebar"
                    title="Collapse sidebar"
                >
                    @if ($officeLogo)
                        <img src="{{ $officeLogo }}" alt="{{ $selectedOffice }} office logo" class="h-full w-full object-contain">
                    @else
                        <span class="text-[10px] font-bold tracking-wide text-[#1A237E]">{{ $selectedOffice }}</span>
                    @endif
                </button>

                <div class="sidebar-brand">
                    <p class="sidebar-title whitespace-nowrap text-[22px] font-bold uppercase leading-none tracking-wide text-white md:text-[25px]">Office Head</p>
                    <p class="sidebar-office text-[15px] leading-none text-white">{{ $selectedOffice }}</p>
                    <p class="sidebar-tagline text-[10px] leading-none text-white/80 md:text-[11px]">Staff Training and Management System</p>
                </div>

                <button
                    type="button"
                    id="sidebarClose"
                    class="ml-auto flex h-8 w-8 shrink-0 items-center justify-center rounded-md text-white/80 transition hover:bg-white/10 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white/40 md:hidden"
                    aria-label="Close navigation"
                >
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <nav class="sidebar-nav min-h-0 flex-1 space-y-1 overflow-y-auto overflow-x-hidden px-3 pt-4">
                @foreach ($navItems as $item)
                    <a
                        href="{{ $item['url'] }}"
                        title="{{ $item['label'] }}"
                        aria-label="{{ $item['label'] }}"
                        @class([
                            'sidebar-link flex items-center overflow-hidden rounded-lg px-4 py-2.5 text-[15px] font-bold transition-colors',
                            'bg-[#31398B] text-white' => $item['active'],
                            'text-white/90 hover:bg-white/10 hover:text-white' => ! $item['active'],
                        ])
                        @if ($item['active']) aria-current="page" @endif
                    >
                        <i data-lucide="{{ $item['icon'] }}" class="h-6 w-6 shrink-0"></i>
                        <span class="sidebar-label">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Pinned logout area --}}
            <div class="sidebar-footer mt-auto shrink-0 border-t border-[#31398B] px-3 pb-6 pt-4">
                <button
                    type="button"
                    id="logout-open"
                    title="Log Out"
                    aria-label="Log Out"
                    class="sidebar-link flex w-full items-center overflow-hidden rounded-lg px-4 py-2.5 text-[15px] font-bold text-white/90 transition-colors duration-200 hover:bg-white/10 hover:text-white"
                >
                    <i data-lucide="log-out" class="h-6 w-6 shrink-0"></i>
                    <span class="sidebar-label">Log Out</span>
                </button>
            </div>
        </div>
    </aside>

    <script>
        (() => {
            const initializeOfficeHeadSidebar = () => {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar || sidebar.dataset.initialized === 'true') return;
                sidebar.dataset.initialized = 'true';

                if (window.lucide) {
                    window.lucide.createIcons();
                }

                const overlay = document.getElementById('sidebarOverlay');
                const toggleButton = document.getElementById('sidebarToggle');
                const closeButton = document.getElementById('sidebarClose');
                const logoButton = document.getElementById('sidebarLogoToggle');
                const desktop = window.matchMedia('(min-width: 768px)');

                const isCollapsed = () => sidebar.classList.contains('is-collapsed');

                const syncLogoButton = () => {
                    if (!logoButton) return;

                    const collapsed = isCollapsed();
                    const drawerOpen = !sidebar.classList.contains('-translate-x-full');
                    const expanded = desktop.matches ? !collapsed : drawerOpen;
                    const label = desktop.matches
                        ? (collapsed ? 'Expand sidebar' : 'Collapse sidebar')
                        : (drawerOpen ? 'Close navigation' : 'Open navigation');

                    logoButton.setAttribute('aria-expanded', String(expanded));
                    logoButton.setAttribute('aria-label', label);
                    logoButton.setAttribute('title', label);
                };

                const toggleCollapse = () => {
                    sidebar.classList.toggle('is-collapsed');
                    syncLogoButton();
                };

                sidebar.classList.remove('is-collapsed');
                syncLogoButton();

                const setDrawerOpen = (open) => {
                    const expanded = desktop.matches || open;
                    sidebar.classList.toggle('-translate-x-full', !expanded);
                    overlay?.classList.toggle('hidden', !open || desktop.matches);
                    overlay?.setAttribute('aria-hidden', String(!open || desktop.matches));
                    document.body.classList.toggle('overflow-hidden', open && !desktop.matches);
                    toggleButton?.setAttribute('aria-expanded', String(expanded));
                    toggleButton?.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation');
                    syncLogoButton();
                };

                logoButton?.addEventListener('click', () => {
                    if (desktop.matches) {
                        toggleCollapse();
                    } else {
                        setDrawerOpen(false);
                        toggleButton?.focus();
                    }
                });

                if (overlay && toggleButton) {
                    toggleButton.addEventListener('click', () => {
                        if (!desktop.matches) {
                            setDrawerOpen(sidebar.classList.contains('-translate-x-full'));
                        }
                    });

                    overlay.addEventListener('click', () => setDrawerOpen(false));
                    closeButton?.addEventListener('click', () => setDrawerOpen(false));

                    sidebar.querySelectorAll('nav a').forEach((link) => {
                        link.addEventListener('click', () => {
                            if (!desktop.matches) setDrawerOpen(false);
                        });
                    });

                    document.addEventListener('keydown', (event) => {
                        if (event.key !== 'Escape' || desktop.matches) return;

                        const logoutModal = document.getElementById('logout-modal');
                        if (logoutModal?.getAttribute('aria-hidden') === 'false') return;

                        setDrawerOpen(false);
                    });

                    desktop.addEventListener('change', () => {
                        setDrawerOpen(false);
                        document.body.classList.remove('overflow-hidden');
                    });
                }

                setDrawerOpen(false);
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initializeOfficeHeadSidebar, { once: true });
            } else {
                initializeOfficeHeadSidebar();
            }
        })();
    </script>
@endif