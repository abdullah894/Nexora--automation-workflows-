@extends('layouts.main')

@section('title', config('app.name', 'Automation Maker'))

@section('content')
    <div
        class="pointer-events-none fixed inset-0 -z-10 bg-[linear-gradient(rgba(45,212,191,0.03)_1px,transparent_1px),linear-gradient(90deg,rgba(45,212,191,0.03)_1px,transparent_1px)] bg-[length:48px_48px] [mask-image:radial-gradient(ellipse_80%_60%_at_50%_0%,black_20%,transparent_70%)]"
        aria-hidden="true"
    ></div>
    <div
        class="pointer-events-none fixed -right-[15%] -top-[20%] -z-10 h-[min(90vw,40rem)] w-[min(90vw,40rem)] rounded-full bg-teal-400/20 blur-[80px]"
        aria-hidden="true"
    ></div>

    <div class="relative z-10 mx-auto flex min-h-screen max-w-6xl flex-col px-5 pb-12 pt-6 sm:px-8 lg:px-10">
        <header class="mb-8 flex flex-wrap items-center justify-between gap-4 pb-2">
            <a href="{{ url('/') }}" class="flex items-center gap-3 no-underline">
                <span
                    class="flex h-10 w-10 items-center justify-center rounded-[10px] bg-gradient-to-br from-teal-400 to-teal-700 text-sm font-bold text-[#0c0f14] shadow-[0_0_24px_rgba(45,212,191,0.35)]"
                >AM</span>
                <span class="text-base font-semibold tracking-tight text-[#e8edf4]">{{ config('app.name', 'Automation Maker') }}</span>
            </a>
            @if (Route::has('login'))
                <nav class="flex flex-wrap items-center gap-2">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="rounded-lg border border-transparent px-4 py-2 text-sm font-medium text-slate-400 transition hover:border-white/10 hover:bg-white/5 hover:text-slate-200"
                        >Dashboard</a>
                        @if (auth()->user()->is_admin && Route::has('admin.dashboard'))
                            <a
                                href="{{ route('admin.dashboard') }}"
                                class="rounded-lg border border-violet-500/25 bg-violet-500/10 px-4 py-2 text-sm font-medium text-violet-300 transition hover:border-violet-400/40 hover:bg-violet-500/20"
                            >Admin</a>
                        @endif
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="rounded-lg border border-transparent px-4 py-2 text-sm font-medium text-slate-400 transition hover:border-white/10 hover:bg-white/5 hover:text-slate-200"
                        >Log in</a>
                        @if (Route::has('admin.login'))
                            <a
                                href="{{ route('admin.login') }}"
                                class="rounded-lg border border-transparent px-4 py-2 text-sm font-medium text-slate-500 transition hover:border-white/10 hover:bg-white/5 hover:text-slate-300"
                            >Staff</a>
                        @endif
                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="rounded-lg border border-teal-500/35 bg-teal-500/15 px-4 py-2 text-sm font-medium text-teal-400 transition hover:border-teal-400/50 hover:bg-teal-500/25 hover:text-teal-300"
                            >Register</a>
                        @endif
                    @endauth
                </nav>
            @endif
        </header>

        <main class="flex flex-1 flex-col gap-12 lg:gap-16">
            <section aria-labelledby="am-hero-title">
                <div
                    class="mb-5 inline-flex items-center gap-2 rounded-full border border-teal-500/25 bg-teal-500/15 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-teal-400"
                >
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-teal-400 shadow-[0_0_10px_#2dd4bf]"></span>
                    Laravel + n8n
                </div>
                <h1 id="am-hero-title" class="max-w-[18ch] text-4xl font-bold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
                    Orchestrate work with
                    <em class="not-italic bg-gradient-to-r from-teal-400 via-teal-300 to-rose-400 bg-clip-text text-transparent">automation that fits your stack</em>
                </h1>
                <p class="mt-5 max-w-2xl text-base text-slate-400 sm:text-lg">
                    This project connects Laravel to workflow automation—think webhooks, n8n flows, and APIs
                    working together so repetitive tasks run reliably while you focus on the product.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a
                        href="https://laravel.com/docs"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-[10px] bg-gradient-to-br from-teal-500 to-teal-700 px-5 py-3 text-sm font-semibold text-teal-950 shadow-[0_4px_24px_rgba(45,212,191,0.35)] transition hover:shadow-[0_6px_32px_rgba(45,212,191,0.45)] active:scale-[0.98]"
                    >
                        Laravel docs
                        <svg class="h-3.5 w-3.5" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                            <path d="M3 9L9 3M9 3H4M9 3V8" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                    <a
                        href="https://docs.n8n.io"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="rounded-[10px] border border-teal-500/10 bg-zinc-900/85 px-5 py-3 text-sm font-semibold text-[#e8edf4] backdrop-blur-md transition hover:border-teal-500/35 active:scale-[0.98]"
                    >n8n documentation</a>
                    @if (Route::has('l5-swagger.default.api'))
                        <a
                            href="{{ route('l5-swagger.default.api') }}"
                            class="rounded-[10px] border border-teal-500/10 bg-zinc-900/85 px-5 py-3 text-sm font-semibold text-[#e8edf4] backdrop-blur-md transition hover:border-teal-500/35 active:scale-[0.98]"
                        >API reference</a>
                    @endif
                    @if (Route::has('login') && Route::has('register'))
                        @guest
                            <a
                                href="{{ route('register') }}"
                                class="rounded-[10px] border border-teal-500/10 bg-zinc-900/85 px-5 py-3 text-sm font-semibold text-[#e8edf4] backdrop-blur-md transition hover:border-teal-500/35 active:scale-[0.98]"
                            >Get started</a>
                        @endguest
                    @endif
                </div>
            </section>

            <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="What you can build">
                <article class="rounded-2xl border border-teal-500/10 bg-zinc-900/85 p-6 backdrop-blur-md">
                    <div
                        class="mb-4 flex h-10 w-10 items-center justify-center rounded-[10px] bg-teal-500/15 text-lg text-teal-400"
                        aria-hidden="true"
                    >◇</div>
                    <h2 class="mb-2 text-base font-semibold tracking-tight text-[#e8edf4]">Workflows &amp; webhooks</h2>
                    <p class="text-sm leading-relaxed text-slate-400">
                        Trigger n8n scenarios from Laravel events or HTTP endpoints. Chain services, transform payloads, and react when things change.
                    </p>
                </article>
                <article class="rounded-2xl border border-teal-500/10 bg-zinc-900/85 p-6 backdrop-blur-md">
                    <div
                        class="mb-4 flex h-10 w-10 items-center justify-center rounded-[10px] bg-slate-500/15 text-lg text-slate-400"
                        aria-hidden="true"
                    >{}</div>
                    <h2 class="mb-2 text-base font-semibold tracking-tight text-[#e8edf4]">API-first backend</h2>
                    <p class="text-sm leading-relaxed text-slate-400">
                        Expose clean REST contracts for automations and clients. Version, document, and test endpoints as your integration surface grows.
                    </p>
                </article>
                <article class="rounded-2xl border border-teal-500/10 bg-zinc-900/85 p-6 backdrop-blur-md sm:col-span-2 lg:col-span-1">
                    <div
                        class="mb-4 flex h-10 w-10 items-center justify-center rounded-[10px] bg-rose-500/15 text-lg text-rose-400"
                        aria-hidden="true"
                    >↗</div>
                    <h2 class="mb-2 text-base font-semibold tracking-tight text-[#e8edf4]">Integrations &amp; beyond</h2>
                    <p class="text-sm leading-relaxed text-slate-400">
                        Route notifications and webhook-driven actions into the tools you already use. Reuse the same patterns as you add channels.
                    </p>
                </article>
            </section>
        </main>

        <footer class="mt-auto flex flex-wrap items-center justify-between gap-4 border-t border-teal-500/10 pt-10 text-sm text-slate-500">
            <div class="flex flex-wrap items-center gap-1.5 font-[tabular-nums]">
                <span class="rounded-md bg-white/5 px-2 py-0.5 text-xs font-medium text-slate-400">Laravel</span>
                <span class="px-0.5 text-teal-400">→</span>
                <span class="rounded-md bg-white/5 px-2 py-0.5 text-xs font-medium text-slate-400">n8n</span>
                <span class="px-0.5 text-teal-400">→</span>
                <span class="rounded-md bg-white/5 px-2 py-0.5 text-xs font-medium text-slate-400">your tools</span>
            </div>
            <div>
                <span>v{{ app()->version() }}</span>
                <span class="mx-1.5 text-slate-600">·</span>
                <a
                    href="https://github.com/laravel/laravel/blob/13.x/CHANGELOG.md"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="font-medium text-teal-400 no-underline hover:underline"
                >Changelog</a>
            </div>
        </footer>
    </div>
@endsection
