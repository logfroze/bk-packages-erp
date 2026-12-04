<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="theme-color" content="#0F172A" />
    <link rel="manifest" href="/manifest.json" />
    <link rel="icon" type="image/svg+xml" href="/icons/icon.svg" />
    <title>BK Packages - @yield('breadcrumb', 'Dashboard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        navy: { 900: '#0F172A', 800: '#1E293B', 700: '#334155' },
                        canvas: '#F8FAFC',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .num-tabular {
            font-variant-numeric: tabular-nums;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 20;
            font-size: 20px;
            line-height: 1;
            display: inline-block;
            vertical-align: middle;
        }

        /* Solid, High-Definition ERP Borders & Separation (Dark Crisp Contrast) */
        .border-slate-100 {
            border-color: #CBD5E1 !important;
        }
        .border-slate-200 {
            border-color: #94A3B8 !important;
        }
        .border-slate-300 {
            border-color: #64748B !important;
        }
        .divide-slate-100 > :not([hidden]) ~ :not([hidden]) {
            border-color: #CBD5E1 !important;
        }
        .divide-slate-200 > :not([hidden]) ~ :not([hidden]) {
            border-color: #94A3B8 !important;
        }

        /* Crisp defined card, panel & container outlines */
        .bg-white.rounded-3xl,
        .bg-white.rounded-2xl,
        .bg-white.rounded-xl,
        .bg-white.rounded-lg,
        .bg-slate-50.rounded-2xl,
        .bg-slate-50.rounded-xl,
        .bg-slate-50.rounded-lg {
            border-color: #64748B !important;
            box-shadow: 0 1px 3px 0 rgba(15, 23, 42, 0.08) !important;
        }

        /* Crisp Secondary / Outlined Buttons & Pills */
        button.border-slate-200,
        a.border-slate-200,
        button.border-slate-300,
        a.border-slate-300 {
            border-color: #475569 !important;
        }

        /* Solid, High-Contrast Tables */
        table {
            border-collapse: separate !important;
            border-spacing: 0 !important;
        }
        table thead tr {
            background-color: #F1F5F9 !important;
        }
        table thead th {
            border-bottom: 2px solid #64748B !important;
            color: #1E293B !important;
            font-weight: 700 !important;
        }
        table tbody tr {
            border-bottom: 1px solid #CBD5E1 !important;
        }
        table tbody tr:hover {
            background-color: #F8FAFC !important;
        }

        /* Solid Form Controls */
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        input[type="date"],
        input[type="search"],
        input[type="tel"],
        input[type="time"],
        select,
        textarea {
            border-color: #64748B !important;
            border-width: 1.5px !important;
        }
        input:focus,
        select:focus,
        textarea:focus {
            border-color: #0F172A !important;
            --tw-ring-color: #0F172A !important;
        }

        /* Compact Vertical Density Across Full App (Less scrolling, same features) */
        #pjax-main .space-y-6 > :not([hidden]) ~ :not([hidden]) {
            margin-top: 0.9rem !important;
        }
        #pjax-main .space-y-8 > :not([hidden]) ~ :not([hidden]) {
            margin-top: 1.15rem !important;
        }
        #pjax-main .p-6,
        #pjax-main .sm\:p-8 {
            padding: 0.9rem 1rem !important;
        }
        #pjax-main .p-5 {
            padding: 0.85rem !important;
        }
        #pjax-main .mb-8 {
            margin-bottom: 1rem !important;
        }
        #pjax-main .mb-6 {
            margin-bottom: 0.85rem !important;
        }
        #pjax-main table thead th {
            padding-top: 0.45rem !important;
            padding-bottom: 0.45rem !important;
        }
        #pjax-main table tbody td {
            padding-top: 0.45rem !important;
            padding-bottom: 0.45rem !important;
        }

        @media (min-width: 1024px) {
            html.ai-dock-open #workspace-shell {
                margin-right: 360px;
            }

            html.ai-dock-open #ai-toggle-btn {
                background-color: #0F172A;
            }

            html.ai-dock-open #ai-header-date {
                display: none;
            }
        }

        @media (min-width: 1366px) {
            html.ai-dock-open #workspace-shell {
                margin-right: 400px;
            }
        }

        @media (min-width: 1024px) and (max-width: 1500px) {

            html.ai-dock-open #workspace-shell .lg\:grid-cols-4,
            html.ai-dock-open #workspace-shell .xl\:grid-cols-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }

            html.ai-dock-open #workspace-shell .lg\:grid-cols-3,
            html.ai-dock-open #workspace-shell .xl\:grid-cols-3 {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }

            html.ai-dock-open #workspace-shell .lg\:grid-cols-2,
            html.ai-dock-open #workspace-shell .xl\:grid-cols-2 {
                grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
            }

            html.ai-dock-open #workspace-shell .xl\:flex-row {
                flex-direction: column !important;
                align-items: flex-start !important;
            }
        }

        html.ai-dock-open #ai-drawer {
            transform: translateX(0);
        }

        @media (max-width: 1023px) {
            html.ai-dock-open #ai-backdrop {
                display: block;
            }
        }

        @media print {
            .no-print {
                display: none !important;
            }

            main {
                margin-left: 0 !important;
                padding: 0 !important;
            }

            #workspace-shell {
                margin-left: 0 !important;
                margin-right: 0 !important;
            }

            body {
                background: #ffffff !important;
            }
        }
    </style>
    <script>
        try {
            if (localStorage.getItem('bk_ai_drawer_open') === '1') {
                document.documentElement.classList.add('ai-dock-open');
            }
        } catch (e) { }
    </script>
</head>

<body class="bg-canvas text-slate-900 antialiased min-h-screen">
    <!-- Sleek Instant Navigation Progress Bar -->
    <div id="pjax-progress" class="fixed top-0 left-0 h-0.5 bg-blue-600 z-[9999] transition-all duration-200 pointer-events-none opacity-0" style="width: 0%;"></div>

    <!-- Mobile Backdrop -->
    <div id="mobile-backdrop" onclick="toggleSidebar()"
        class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden no-print"></div>

    <!-- Fixed Dark Navy Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 h-screen w-64 bg-navy-900 text-slate-300 z-50 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 no-print">
        <div>
            <!-- Brand Header -->
            <div class="px-4 py-3 border-b border-slate-800 flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <div
                        class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                        BK
                    </div>
                    <div>
                        <div class="text-white font-semibold text-sm tracking-tight flex items-center gap-2">
                            BK PACKAGES
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        </div>
                        <div class="text-xs text-slate-400">Okara Plant ERP</div>
                    </div>
                </a>
                <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="px-2.5 py-3 space-y-0.5">
                <p class="px-3 pb-1 text-[10px] uppercase font-semibold tracking-wider text-slate-500">Operations</p>

                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                    <span
                        class="material-symbols-outlined {{ request()->routeIs('dashboard') ? 'text-blue-400' : '' }}">dashboard</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('chat.index') }}"
                    class="flex items-center justify-between px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('chat.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined {{ request()->routeIs('chat.*') ? 'text-blue-400' : '' }}">chat</span>
                        <span>Factory Chat</span>
                    </div>
                    <span id="sidebar-chat-unread" class="hidden px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-500 text-white shadow-xs">0</span>
                </a>

                @if(auth()->user()?->isFinancialAuthorized())
                    <a href="{{ route('production.printed_imports') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('production.printed_imports*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ request()->routeIs('production.printed_imports*') ? 'text-blue-400' : '' }}">layers</span>
                        <span>Printed Imports</span>
                    </a>

                    <a href="{{ route('production.corrugations') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('production.corrugations*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ request()->routeIs('production.corrugations*') ? 'text-blue-400' : '' }}">view_quilt</span>
                        <span>Corrugations (Nali)</span>
                    </a>

                    <a href="{{ route('production.index') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ (request()->routeIs('production.index') || request()->routeIs('production.conversion*')) ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ (request()->routeIs('production.index') || request()->routeIs('production.conversion*')) ? 'text-blue-400' : '' }}">precision_manufacturing</span>
                        <span>Finishing & Conversion</span>
                    </a>

                    <a href="{{ route('inventory.index') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('inventory.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ request()->routeIs('inventory.*') ? 'text-blue-400' : '' }}">inventory_2</span>
                        <span>Stock & Paper Reels</span>
                    </a>
                @endif

                <a href="{{ route('gate.index') }}"
                    class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('gate.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                    <span
                        class="material-symbols-outlined {{ request()->routeIs('gate.*') ? 'text-blue-400' : '' }}">local_shipping</span>
                    <span>Gate Register</span>
                </a>

                @if(auth()->user()?->isFinancialAuthorized())
                    <p class="px-3 pt-3 pb-1 text-[10px] uppercase font-semibold tracking-wider text-slate-500">Finance &
                        Workforce</p>

                    <a href="{{ route('khata.index') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('khata.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ request()->routeIs('khata.*') ? 'text-blue-400' : '' }}">account_balance_wallet</span>
                        <span>Party Khata</span>
                    </a>

                    <a href="{{ route('petty_cash.index') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('petty_cash.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ request()->routeIs('petty_cash.*') ? 'text-blue-400' : '' }}">payments</span>
                        <span>Petty Cash Safe</span>
                    </a>

                    <a href="{{ route('attendance.index') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('attendance.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ request()->routeIs('attendance.*') ? 'text-blue-400' : '' }}">badge</span>
                        <span>Worker Attendance</span>
                    </a>

                    <a href="{{ route('reports.index') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('reports.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ request()->routeIs('reports.*') ? 'text-blue-400' : '' }}">summarize</span>
                        <span>Day-End Reports</span>
                    </a>

                    <a href="{{ route('media_vault.index') }}"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('media_vault.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                        <span
                            class="material-symbols-outlined {{ request()->routeIs('media_vault.*') ? 'text-blue-400' : '' }}">photo_library</span>
                        <span>Media & Receipts Vault</span>
                    </a>

                    @if(auth()->user()?->isFullAdmin())
                        <p class="px-3 pt-3 pb-1 text-[10px] uppercase font-semibold tracking-wider text-slate-500">Settings</p>

                        <a href="{{ route('settings.numbering') }}"
                            class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[13px] font-medium transition-colors {{ request()->routeIs('settings.*') ? 'bg-navy-800 text-white border-l-4 border-blue-500' : 'text-slate-300 hover:bg-navy-800/60 hover:text-white' }}">
                            <span
                                class="material-symbols-outlined {{ request()->routeIs('settings.*') ? 'text-blue-400' : '' }}">format_list_numbered</span>
                            <span>Bill Book & Numbering</span>
                        </a>
                    @endif
                @endif
            </nav>
        </div>

        <!-- User Profile Footer, Quick Lock & Sign Out -->
        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center justify-between gap-2 p-2 rounded-lg bg-navy-800/70">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div
                        class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold text-xs shrink-0">
                        {{ auth()->user()?->initials() ?? 'BK' }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-white truncate">
                            {{ auth()->user()?->name ?? 'Mirza Sohail' }}
                        </div>
                        <div class="text-[11px] text-slate-400 truncate">
                            @if(auth()->user()?->role === 'ADMIN')
                                Mirza Sohail (Full Admin)
                            @elseif(auth()->user()?->role === 'MANAGER')
                                Manager (Son of Owner)
                            @elseif(auth()->user()?->role === 'OWNER')
                                Company Owner (View Only)
                            @else
                                {{ ucfirst(strtolower(str_replace('_', ' ', auth()->user()?->role ?? 'Staff'))) }}
                            @endif
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                    <form action="{{ route('app.lock') }}" method="POST" data-no-offline
                        title="Lock ERP (Enter PIN to unlock)">
                        @csrf
                        <button type="submit"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-amber-400 hover:bg-slate-700 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">lock</span>
                        </button>
                    </form>
                    <form action="{{ route('logout') }}" method="POST" data-no-offline title="Sign Out">
                        @csrf
                        <button type="submit"
                            class="p-1.5 rounded-lg text-slate-400 hover:text-red-400 hover:bg-slate-700 transition-colors">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Workspace Wrapper -->
    <div id="workspace-shell" class="lg:ml-64 flex flex-col min-h-screen transition-[margin] duration-200">
        <!-- Top Bar -->
        <div id="pjax-header-slot">
        <header
            class="sticky top-0 z-30 min-h-12 bg-white border-b border-slate-300 px-4 sm:px-5 py-1.5 flex flex-wrap items-center justify-between gap-2 no-print">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="text-sm text-slate-500 flex items-center gap-2">
                    <span class="font-medium text-slate-800">BK Packages</span>
                    <span>/</span>
                    <span class="font-semibold text-blue-600">@yield('breadcrumb', 'Overview')</span>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                @if(auth()->user()?->isOwner())
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200 shadow-xs"
                        title="Overview profile: View and explore factory reports and progress without edit permissions.">
                        <span class="material-symbols-outlined text-[15px] text-amber-600">visibility</span>
                        <span>Company Owner (View Only)</span>
                    </span>
                @elseif(auth()->user()?->isManager())
                    <span
                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-purple-50 text-purple-800 border border-purple-200 shadow-xs"
                        title="Manager profile: Review all operational progress and log daily expenses.">
                        <span class="material-symbols-outlined text-[15px] text-purple-600">account_circle</span>
                        <span>Manager (Dr. Ghulam Abbas)</span>
                    </span>
                @endif

                <form action="{{ route('app.lock') }}" method="POST" class="inline" title="Lock App with 4-Digit PIN">
                    @csrf
                    <button type="submit"
                        class="p-1.5 rounded-full text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors"
                        title="Lock screen (requires 4-digit PIN to unlock)">
                        <span class="material-symbols-outlined text-[18px]">lock</span>
                    </button>
                </form>

                <a href="{{ route('chat.index') }}"
                    class="relative p-1.5 rounded-full text-slate-400 hover:text-slate-800 hover:bg-slate-100 transition-colors"
                    title="Open Factory Internal Chat">
                    <span class="material-symbols-outlined text-[20px]">forum</span>
                    <span id="header-chat-unread-dot" class="hidden absolute top-1 right-1 w-2.5 h-2.5 rounded-full bg-blue-600 ring-2 ring-white"></span>
                </a>

                <button id="pwa-install-btn" type="button" onclick="window.BKInstallPwa?.()"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-300 transition-colors cursor-pointer"
                    title="Install BK Packages ERP as an App on this device">
                    <span class="material-symbols-outlined text-[16px]">install_desktop</span>
                    <span class="hidden sm:inline">Install App</span>
                </button>

                <button id="ai-toggle-btn" onclick="window.BKAiCopilot?.toggle()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-blue-600 text-white hover:bg-blue-700 shadow-xs transition-colors cursor-pointer"
                    title="Toggle AI Factory Assistant side panel">
                    <!-- <span class="material-symbols-outlined text-[16px]">auto_awesome</span> -->
                    <span>AI Assistant</span>
                </button>
                <button id="network-status-pill" onclick="openModal('modal-sync-queue')"
                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200 cursor-pointer"
                    title="Click to inspect offline sync queue">
                    <span id="network-status-dot" class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span id="network-status-text">Online · Synced</span>
                </button>
                <span id="ai-header-date"
                    class="hidden md:inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 border border-slate-200">
                    {{ now()->format('l, d M Y') }}
                </span>
                @if(auth()->user()?->isFullAdmin() || (auth()->user()?->isManager() && request()->routeIs('petty_cash.*')))
                    @yield('header_actions')
                @endif
            </div>
        </header>
        </div>

        <!-- Main Content Container -->
        <main id="pjax-main" class="flex-1 p-3 sm:p-5 max-w-7xl w-full mx-auto">
            <!-- Flash Alerts -->
            @if(session('success'))
                <div
                    class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center justify-between shadow-sm no-print">
                    <div class="flex items-center gap-3 text-sm font-medium">
                        <span class="material-symbols-outlined text-emerald-600">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm no-print">
                    <div class="font-semibold mb-1 flex items-center gap-2">
                        <span class="material-symbols-outlined text-red-600">error</span>
                        Please check the entered information:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <div id="pjax-modals">
        @yield('modals')
    </div>

    <!-- Offline Sync Queue Inspector Modal -->
    <div id="modal-sync-queue"
        class="fixed inset-0 z-50 hidden bg-slate-900/50 flex items-center justify-center p-4 no-print">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-xl">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900">Device Offline Queue (IndexedDB)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pending transactions saved locally when offline</p>
                </div>
                <button onclick="closeModal('modal-sync-queue')" class="text-slate-400 hover:text-slate-600">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div id="offline-queue-list" class="mt-4 space-y-2 max-h-64 overflow-y-auto">
                <div class="py-8 text-center text-sm text-slate-500">Checking local queue...</div>
            </div>
            <div class="pt-4 mt-4 flex items-center justify-between border-t border-slate-100">
                <button type="button" onclick="window.BKOffline?.clearErrors()"
                    class="text-xs text-slate-500 hover:text-red-600 font-medium">
                    Clear Failed
                </button>
                <div class="flex gap-2">
                    <button type="button" onclick="closeModal('modal-sync-queue')"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-xs font-medium text-slate-700">Close</button>
                    <button type="button" onclick="window.BKOffline?.syncNow()"
                        class="px-4 py-2 rounded-lg bg-navy-900 text-white text-xs font-semibold hover:bg-navy-800">
                        Sync Now
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Side AI Copilot Docked Panel (Side-by-Side on Desktop) -->
    <div id="ai-backdrop" onclick="window.BKAiCopilot?.toggle(false)"
        class="fixed inset-0 bg-slate-900/40 z-40 hidden lg:hidden no-print"></div>
    <aside id="ai-drawer" data-user-id="{{ auth()->id() }}"
        class="fixed top-0 right-0 h-screen w-full sm:w-[360px] min-[1366px]:w-[400px] bg-slate-50 border-l border-slate-200 z-40 flex flex-col transform translate-x-full transition-transform duration-200 shadow-lg no-print">
        <!-- Drawer Header -->
        <div class="px-4 py-3.5 bg-navy-900 text-white flex items-center justify-between gap-2 shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <!-- <div class="w-8 h-8 rounded-lg bg-blue-600 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">auto_awesome</span>
                </div> -->
                <div class="min-w-0">
                    <div class="text-sm font-semibold truncate">BK Packages AI</div>
                    <div id="ai-header-subtitle" class="text-[11px] text-slate-400 truncate">Side-by-Side · Live Data
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-1 shrink-0">
                <button id="ai-history-btn" type="button" onclick="window.BKAiCopilot?.toggleHistory()"
                    title="Conversation History"
                    class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                    <span class="material-symbols-outlined text-[17px]">history</span>
                    <span>History</span>
                </button>
                <button type="button" onclick="window.BKAiCopilot?.startNewChat()" title="Start New Chat"
                    class="inline-flex items-center gap-1 px-2 py-1.5 rounded-lg text-xs font-medium text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                    <span class="material-symbols-outlined text-[17px]">edit_square</span>
                    <span>New</span>
                </button>
                <button type="button" onclick="window.BKAiCopilot?.toggle(false)" title="Close AI Assistant"
                    class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
        </div>

        <!-- History View (Hidden by Default) -->
        <div id="ai-history-panel" class="hidden flex-1 flex flex-col overflow-hidden bg-slate-50">
            <div class="p-3 bg-white border-b border-slate-200 space-y-2 shrink-0">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Saved Conversations</span>
                    <button type="button" onclick="window.BKAiCopilot?.toggleHistory(false)"
                        class="text-xs font-semibold text-blue-600 hover:text-blue-700 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[15px]">arrow_back</span>
                        <span>Back to Chat</span>
                    </button>
                </div>
                <input id="ai-history-search" type="text" placeholder="Search past chats..."
                    oninput="window.BKAiCopilot?.filterHistory(this.value)"
                    class="w-full rounded-lg border-slate-300 text-xs py-2 px-3 focus:border-blue-600 focus:ring-blue-600" />
            </div>
            <div id="ai-history-list" class="flex-1 overflow-y-auto p-3 space-y-2">
                <div class="py-10 text-center text-xs text-slate-400">Loading conversation history...</div>
            </div>
        </div>

        <!-- Active Chat View -->
        <div id="ai-chat-view" class="flex-1 flex flex-col overflow-hidden">
            <!-- Messages Container -->
            <div id="ai-messages" class="flex-1 overflow-y-auto p-4 space-y-3">
                <div id="ai-welcome-box" class="bg-white border border-slate-200 rounded-2xl p-5 space-y-3">
                    <div class="text-sm font-semibold text-slate-900">Assalam-o-Alaikum,
                        {{ auth()->user()?->name ?? 'Mirza Sohail' }}!
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Use this assistant <strong>side by side</strong> while working on any ERP page. Ask in
                        <strong>English</strong> or <strong>Roman Urdu</strong> — all chats are saved automatically in
                        <strong>History</strong>.
                    </p>
                    <div class="pt-2 space-y-2">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Try asking (Live Data):</div>
                        @php
                            $aiSuggestedQuestions = auth()->check()
                                ? \App\Services\FactoryAiCopilotService::getSuggestedQuestions(auth()->user())
                                : [];
                        @endphp
                        @foreach($aiSuggestedQuestions as $sq)
                            <button type="button"
                                onclick='window.BKAiCopilot.askQuick(@json($sq))'
                                class="w-full text-left px-3 py-2 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-300 hover:border-blue-400 text-xs text-slate-800 font-medium transition-colors">
                                "{{ $sq }}"
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Chat Input Bar -->
            <form id="ai-chat-form" data-no-offline
                class="p-3 bg-white border-t border-slate-200 flex items-center gap-2 shrink-0">
                <input id="ai-input" type="text" autocomplete="off" placeholder="Ask or tell AI what to add..."
                    class="flex-1 rounded-xl border-slate-300 text-sm py-2.5 focus:border-blue-600 focus:ring-blue-600" />
                <button type="submit"
                    class="px-4 py-2.5 rounded-xl bg-navy-900 text-white text-sm font-medium hover:bg-navy-800 flex items-center justify-center">
                    <span class="material-symbols-outlined text-[18px]">send</span>
                </button>
            </form>
        </div>
    </aside>

    <script src="/js/dexie.js"></script>
    <script src="/js/offline-sync.js"></script>
    <script src="/js/fast-nav.js?v=2"></script>
    <script src="/js/ai-copilot.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-backdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Global In-App Chat Unread Polling (Gentle 30s interval with visibility check)
        (function initChatUnreadNotifier() {
            function updateChatBadges() {
                if (document.hidden) return;
                fetch('{{ route('chat.unread_total') }}')
                    .then(r => r.ok ? r.json() : null)
                    .then(data => {
                        if (!data) return;
                        const total = data.unread_total || 0;
                        const sBadge = document.getElementById('sidebar-chat-unread');
                        const hDot = document.getElementById('header-chat-unread-dot');
                        if (sBadge) {
                            if (total > 0) {
                                sBadge.textContent = total;
                                sBadge.classList.remove('hidden');
                            } else {
                                sBadge.classList.add('hidden');
                            }
                        }
                        if (hDot) {
                            if (total > 0) {
                                hDot.classList.remove('hidden');
                            } else {
                                hDot.classList.add('hidden');
                            }
                        }
                    })
                    .catch(() => {});
            }
            updateChatBadges();
            setInterval(updateChatBadges, 30000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) updateChatBadges();
            });
        })();

        // PWA Offline Service Worker Registration & Install Prompt Handler
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').catch((e) => console.warn('SW err:', e));
            });
        }

        (function initPwaInstaller() {
            window.deferredPwaPrompt = null;
            const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

            function syncInstallBtnVisibility() {
                const btn = document.getElementById('pwa-install-btn');
                if (!btn) return;
                if (isStandalone || window.matchMedia('(display-mode: standalone)').matches) {
                    btn.classList.add('hidden');
                } else {
                    btn.classList.remove('hidden');
                }
            }

            window.addEventListener('beforeinstallprompt', (e) => {
                e.preventDefault();
                window.deferredPwaPrompt = e;
                syncInstallBtnVisibility();
            });

            window.addEventListener('appinstalled', () => {
                window.deferredPwaPrompt = null;
                const btn = document.getElementById('pwa-install-btn');
                if (btn) btn.classList.add('hidden');
            });

            window.BKInstallPwa = async function () {
                if (window.deferredPwaPrompt) {
                    window.deferredPwaPrompt.prompt();
                    const { outcome } = await window.deferredPwaPrompt.userChoice;
                    if (outcome === 'accepted') {
                        window.deferredPwaPrompt = null;
                        const btn = document.getElementById('pwa-install-btn');
                        if (btn) btn.classList.add('hidden');
                    }
                    return;
                }
                const isIos = /iphone|ipad|ipod/i.test(navigator.userAgent);
                if (isIos) {
                    alert('To install BK Packages ERP on iPhone/iPad: tap the Share button at the bottom and select "Add to Home Screen".');
                } else {
                    alert('To install BK Packages ERP: click the Install icon in your browser address bar (or Browser Menu → Install BK Packages).');
                }
            };

            document.addEventListener('DOMContentLoaded', syncInstallBtnVisibility);
            syncInstallBtnVisibility();
        })();
    </script>
    <div id="pjax-scripts">
        @stack('scripts')
    </div>
</body>

</html>