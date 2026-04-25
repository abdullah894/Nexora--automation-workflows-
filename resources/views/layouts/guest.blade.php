@extends('layouts.main')

@section('content')
    <div
        class="pointer-events-none fixed inset-0 -z-10 bg-[linear-gradient(rgba(45,212,191,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(45,212,191,0.03)_1px,transparent_1px)] bg-[length:48px_48px] [mask-image:radial-gradient(ellipse_80%_60%_at_50%_0%,black_20%,transparent_70%)]"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none fixed -right-[15%] -top-[20%] -z-10 h-[min(90vw,40rem)] w-[min(90vw,40rem)] rounded-full bg-teal-400/20 blur-[80px]"
        aria-hidden="true"
    ></div>

    {{-- Inline flex keeps login/signup cards centered even if Tailwind CDN skips arbitrary utilities --}}
    <div
        class="relative z-10 mx-auto w-full max-w-6xl px-5 py-6 sm:px-8 lg:px-10"
        style="display: flex; min-height: 100vh; min-height: 100dvh; flex-direction: column;"
    >
        <header class="flex w-full flex-shrink-0 flex-wrap items-center justify-between gap-4 pb-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3 no-underline">
                <span
                    class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-gradient-to-br from-teal-400 to-teal-700 text-sm font-bold text-[#0c0f14] shadow-[0_0_24px_rgba(45,212,191,0.35)]"
                >AM</span>
                <span class="text-base font-semibold tracking-tight text-[#e8edf4]">{{ config('app.name', 'Automation Maker') }}</span>
            </a>
            <nav class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ url('/') }}"
                    class="rounded-lg border border-transparent px-4 py-2 text-sm font-medium text-slate-400 transition hover:border-white/10 hover:bg-white/5 hover:text-slate-200"
                >Home</a>
                @if (request()->routeIs('login'))
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-lg border border-teal-500/35 bg-teal-500/15 px-4 py-2 text-sm font-medium text-teal-400 transition hover:border-teal-400/50 hover:bg-teal-500/25 hover:text-teal-300"
                        >Create account</a>
                    @endif
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg border border-transparent px-4 py-2 text-sm font-medium text-slate-400 transition hover:border-white/10 hover:bg-white/5 hover:text-slate-200"
                    >Log in</a>
                @endif
            </nav>
        </header>

        <div class="w-full py-4 sm:py-8" style="flex: 1 1 auto; min-height: 0; display: flex; align-items: center; justify-content: center;">
            @yield('auth')
        </div>
    </div>
@endsection
