<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — {{ config('app.name', 'Automation Maker') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @keyframes admin-flash-progress {
            from { transform: scaleX(1); }
            to { transform: scaleX(0); }
        }
        .admin-flash-progress-bar {
            transform-origin: left center;
            animation: admin-flash-progress var(--flash-ms, 6000ms) linear forwards;
        }
        .admin-flash--leaving {
            opacity: 0;
            transform: translateY(-6px);
        }
    </style>
    @stack('head')
</head>
<body class="h-full bg-[#080b10] font-sans text-[#e8edf4] antialiased"
      style="font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif">

{{-- Background grid --}}
<div class="pointer-events-none fixed inset-0 -z-10
    bg-[linear-gradient(rgba(99,102,241,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(99,102,241,0.03)_1px,transparent_1px)]
    bg-[length:48px_48px]" aria-hidden="true"></div>
<div class="pointer-events-none fixed -left-[10%] -top-[15%] -z-10 h-[30rem] w-[30rem]
    rounded-full bg-violet-600/10 blur-[100px]" aria-hidden="true"></div>

<div class="flex h-full">

    {{-- ── Sidebar ── --}}
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-white/5 bg-[#0d1018] transition-transform duration-200 ease-out
            -translate-x-full lg:translate-x-0">

        {{-- Logo --}}
        <div class="flex h-16 shrink-0 items-center gap-3 border-b border-white/5 px-5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg
                bg-gradient-to-br from-violet-500 to-indigo-700 text-xs font-bold text-white
                shadow-[0_0_18px_rgba(139,92,246,0.4)]">A</span>
            <div>
                <p class="text-sm font-semibold text-[#e8edf4]">Admin Panel</p>
                <p class="text-[10px] text-slate-500">{{ config('app.name') }}</p>
            </div>
        </div>

        {{-- Nav --}}
        <nav class="flex flex-1 flex-col gap-1 overflow-y-auto px-3 py-4">
            <p class="mb-1 px-2 text-[10px] font-semibold uppercase tracking-widest text-slate-600">Main</p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors duration-150
                   {{ request()->routeIs('admin.dashboard') ? 'bg-violet-500/15 text-violet-300' : 'text-slate-400 hover:bg-white/5 hover:text-slate-200' }}">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.tools.index') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors duration-150
                   {{ request()->routeIs('admin.tools.*') ? 'bg-violet-500/15 text-violet-300' : 'text-slate-400 hover:bg-white/5 hover:text-slate-200' }}">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" />
                </svg>
                Tools
            </a>

            <p class="mb-1 mt-4 px-2 text-[10px] font-semibold uppercase tracking-widest text-slate-600">System</p>

            <a href="{{ url('/') }}"
               class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition-colors duration-150 hover:bg-white/5 hover:text-slate-200">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Site
            </a>

            <form method="POST" action="{{ route('admin.logout') }}" class="mt-auto">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-rose-400 transition-colors duration-150 hover:bg-rose-500/10 hover:text-rose-300 active:scale-[0.99]">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Log out
                </button>
            </form>
        </nav>

        {{-- Admin badge --}}
        <div class="border-t border-white/5 px-4 py-3">
            <div class="flex items-center gap-2.5">
                <div class="flex h-7 w-7 items-center justify-center rounded-full bg-violet-500/20 text-xs font-bold text-violet-300">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="truncate text-xs font-medium text-[#e8edf4]">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-[10px] text-slate-500">Administrator</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- ── Mobile overlay ── --}}
    <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/60 lg:hidden" onclick="closeSidebar()"></div>

    {{-- ── Main content ── --}}
    <div class="flex flex-1 flex-col lg:pl-64">

        {{-- Top bar --}}
        <header class="sticky top-0 z-20 flex h-14 items-center justify-between border-b border-white/5 bg-[#080b10]/90 px-5 backdrop-blur-md">
            <button onclick="toggleSidebar()" class="rounded-lg p-1.5 text-slate-400 transition-colors duration-150 hover:bg-white/5 hover:text-slate-200 active:scale-95 lg:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <h1 class="text-sm font-semibold text-[#e8edf4]">@yield('page-title', 'Admin')</h1>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-violet-500/25 bg-violet-500/10 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider text-violet-400">
                <span class="h-1.5 w-1.5 rounded-full bg-violet-400"></span>
                Admin
            </span>
        </header>

        {{-- Flash toasts (auto-dismiss + manual close) --}}
        @if (session('success'))
            <div
                class="admin-flash pointer-events-auto mx-5 mt-4 overflow-hidden rounded-xl border border-emerald-500/25 bg-emerald-500/[0.12] px-4 py-3 text-sm text-emerald-300 shadow-[0_8px_30px_rgba(16,185,129,0.12)] transition-all duration-300 ease-out"
                role="status"
                data-admin-flash
                data-flash-ms="6000"
                aria-live="polite">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <p class="min-w-0 flex-1 leading-relaxed">{{ session('success') }}</p>
                    <button type="button" class="admin-flash-dismiss -mr-1 -mt-1 shrink-0 rounded-lg p-1 text-emerald-500/80 transition hover:bg-emerald-500/15 hover:text-emerald-300" aria-label="Dismiss notification">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="mt-3 h-0.5 w-full overflow-hidden rounded-full bg-emerald-950/40" aria-hidden="true">
                    <div class="admin-flash-progress-bar h-full rounded-full bg-emerald-400/70"></div>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div
                class="admin-flash pointer-events-auto mx-5 mt-4 overflow-hidden rounded-xl border border-rose-500/25 bg-rose-500/[0.12] px-4 py-3 text-sm text-rose-300 shadow-[0_8px_30px_rgba(244,63,94,0.12)] transition-all duration-300 ease-out"
                role="alert"
                data-admin-flash
                data-flash-ms="8000"
                aria-live="assertive">
                <div class="flex items-start gap-3">
                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-rose-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <p class="min-w-0 flex-1 leading-relaxed">{{ session('error') }}</p>
                    <button type="button" class="admin-flash-dismiss -mr-1 -mt-1 shrink-0 rounded-lg p-1 text-rose-500/80 transition hover:bg-rose-500/15 hover:text-rose-200" aria-label="Dismiss notification">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="mt-3 h-0.5 w-full overflow-hidden rounded-full bg-rose-950/40" aria-hidden="true">
                    <div class="admin-flash-progress-bar h-full rounded-full bg-rose-400/70"></div>
                </div>
            </div>
        @endif

        <main class="flex-1 px-5 py-6 sm:px-8">
            @yield('content')
        </main>
    </div>
</div>

<script>
    function isDesktopSidebar() {
        return window.matchMedia('(min-width: 1024px)').matches;
    }
    function applyMobileSidebarFromOverlay() {
        const s = document.getElementById('sidebar');
        const o = document.getElementById('sidebar-overlay');
        if (isDesktopSidebar()) {
            o.classList.add('hidden');
            s.classList.remove('translate-x-0');
            s.classList.add('-translate-x-full');
            return;
        }
        const open = !o.classList.contains('hidden');
        if (open) {
            s.classList.remove('-translate-x-full');
            s.classList.add('translate-x-0');
        } else {
            s.classList.add('-translate-x-full');
            s.classList.remove('translate-x-0');
        }
    }
    function toggleSidebar() {
        if (isDesktopSidebar()) return;
        const o = document.getElementById('sidebar-overlay');
        o.classList.toggle('hidden');
        applyMobileSidebarFromOverlay();
    }
    function closeSidebar() {
        if (isDesktopSidebar()) return;
        document.getElementById('sidebar-overlay').classList.add('hidden');
        applyMobileSidebarFromOverlay();
    }
    function handleResize() {
        applyMobileSidebarFromOverlay();
    }
    applyMobileSidebarFromOverlay();
    window.addEventListener('resize', handleResize);

    (function initAdminFlashToasts() {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        document.querySelectorAll('[data-admin-flash]').forEach(function (el) {
            const raw = el.getAttribute('data-flash-ms');
            const ms = Math.max(2500, parseInt(raw, 10) || 6000);
            el.style.setProperty('--flash-ms', ms + 'ms');
            if (reduceMotion) {
                el.querySelectorAll('.admin-flash-progress-bar').forEach(function (bar) {
                    bar.style.animation = 'none';
                    bar.style.transform = 'scaleX(0)';
                });
            }
            function dismiss() {
                if (el.dataset.dismissed === '1') return;
                el.dataset.dismissed = '1';
                el.classList.add('admin-flash--leaving', 'pointer-events-none');
                setTimeout(function () {
                    el.remove();
                }, 320);
            }
            el.querySelectorAll('.admin-flash-dismiss').forEach(function (btn) {
                btn.addEventListener('click', dismiss);
            });
            setTimeout(dismiss, ms);
        });
    })();
</script>
@stack('scripts')
</body>
</html>
