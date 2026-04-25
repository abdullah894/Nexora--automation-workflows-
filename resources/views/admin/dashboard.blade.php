@extends('admin.layout')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    <div class="mx-auto max-w-5xl">
        <p class="text-sm text-slate-500">
            Overview of accounts on the platform. Stats are read from the database in real time.
        </p>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-white/8 bg-[#0d1018] p-5 shadow-[0_12px_40px_rgba(0,0,0,0.35)]">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500">Total users</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-[#e8edf4]">{{ $stats['total_users'] }}</p>
                <p class="mt-2 text-xs text-slate-500">All registered accounts</p>
            </article>
            <article class="rounded-2xl border border-violet-500/15 bg-violet-500/[0.06] p-5 shadow-[0_12px_40px_rgba(0,0,0,0.35)]">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-violet-400/80">Administrators</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-violet-200">{{ $stats['admin_users'] }}</p>
                <p class="mt-2 text-xs text-slate-500">Users with admin access</p>
            </article>
            <article class="rounded-2xl border border-white/8 bg-[#0d1018] p-5 shadow-[0_12px_40px_rgba(0,0,0,0.35)]">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500">Members</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-[#e8edf4]">{{ $stats['regular_users'] }}</p>
                <p class="mt-2 text-xs text-slate-500">Non-admin accounts</p>
            </article>
            <article class="rounded-2xl border border-emerald-500/15 bg-emerald-500/[0.06] p-5 shadow-[0_12px_40px_rgba(0,0,0,0.35)]">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-emerald-400/80">New today</p>
                <p class="mt-2 text-3xl font-bold tabular-nums text-emerald-200">{{ $stats['new_today'] }}</p>
                <p class="mt-2 text-xs text-slate-500">Registrations since midnight</p>
            </article>
        </div>

        <div class="mt-10 flex flex-wrap gap-3">
            <a href="{{ route('admin.tools.index') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-white/10 bg-white/[0.04] px-4 py-2.5 text-sm font-medium text-slate-200 transition hover:border-violet-500/30 hover:bg-violet-500/10 hover:text-violet-200">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z" />
                </svg>
                Manage tools
            </a>
            <a href="{{ url('/') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-transparent px-4 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-white/5 hover:text-slate-200">
                View public site
            </a>
        </div>
    </div>
@endsection
