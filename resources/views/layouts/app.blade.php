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

    <div class="relative z-10 mx-auto flex min-h-screen max-w-6xl flex-col px-5 py-6 sm:px-8 lg:px-10">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4">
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
                @if (auth()->user()->is_admin && Route::has('admin.dashboard'))
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="rounded-lg border border-violet-500/25 bg-violet-500/10 px-4 py-2 text-sm font-medium text-violet-300 transition hover:border-violet-400/40 hover:bg-violet-500/20"
                    >Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button
                        type="submit"
                        class="rounded-lg border border-transparent px-4 py-2 text-sm font-medium text-rose-400 transition hover:border-rose-500/20 hover:bg-rose-500/10 hover:text-rose-300"
                    >Log out</button>
                </form>
            </nav>
        </header>

        <main class="flex flex-1 flex-col justify-start">
            @yield('page')
        </main>
    </div>
@endsection
