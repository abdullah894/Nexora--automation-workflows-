@extends('layouts.guest')

@section('title', 'Sign up — '.config('app.name', 'Automation Maker'))

@section('auth')
    <div
        class="w-full max-w-md rounded-2xl border border-teal-500/10 bg-zinc-900/85 p-8 shadow-[0_24px_48px_rgba(0,0,0,0.35)] backdrop-blur-md"
    >
        <h1 class="text-2xl font-bold tracking-tight text-[#e8edf4]">Create your account</h1>
        <p class="mt-1 text-sm text-slate-400">
            Join with your name, email, and a strong password. Your credentials are stored securely and never shown in plain text.
        </p>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400" for="name">Full name</label>
                <input
                    id="name"
                    class="w-full rounded-[10px] border bg-black/25 px-3.5 py-2.5 text-[#e8edf4] outline-none transition focus:border-teal-500/45 focus:ring-2 focus:ring-teal-500/20 @error('name') border-red-500/50 @else border-teal-500/10 @enderror"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autocomplete="name"
                    autofocus
                />
                @error('name')
                    <span class="mt-1.5 block text-sm text-red-400">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400" for="email">Email</label>
                <input
                    id="email"
                    class="w-full rounded-[10px] border bg-black/25 px-3.5 py-2.5 text-[#e8edf4] outline-none transition focus:border-teal-500/45 focus:ring-2 focus:ring-teal-500/20 @error('email') border-red-500/50 @else border-teal-500/10 @enderror"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                />
                @error('email')
                    <span class="mt-1.5 block text-sm text-red-400">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400" for="password">Password</label>
                <input
                    id="password"
                    class="w-full rounded-[10px] border bg-black/25 px-3.5 py-2.5 text-[#e8edf4] outline-none transition focus:border-teal-500/45 focus:ring-2 focus:ring-teal-500/20 @error('password') border-red-500/50 @else border-teal-500/10 @enderror"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                />
                @error('password')
                    <span class="mt-1.5 block text-sm text-red-400">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400" for="password_confirmation">Confirm password</label>
                <input
                    id="password_confirmation"
                    class="w-full rounded-[10px] border border-teal-500/10 bg-black/25 px-3.5 py-2.5 text-[#e8edf4] outline-none transition focus:border-teal-500/45 focus:ring-2 focus:ring-teal-500/20"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                />
            </div>

            <button
                type="submit"
                class="w-full rounded-[10px] bg-gradient-to-br from-teal-500 to-teal-700 py-3 text-sm font-semibold text-teal-950 shadow-[0_4px_24px_rgba(45,212,191,0.35)] transition hover:shadow-[0_6px_32px_rgba(45,212,191,0.45)] active:scale-[0.99]"
            >Create account</button>
        </form>

        <div class="mt-6 space-y-3 border-t border-teal-500/10 pt-6 text-center text-sm text-slate-400">
            <p>
                Already registered?
                <a href="{{ route('login') }}" class="font-semibold text-teal-400 no-underline hover:underline">Log in</a>
            </p>
            @if (Route::has('admin.login'))
                <p class="text-xs text-slate-500">
                    Need the admin console instead?
                    <a href="{{ route('admin.login') }}" class="font-medium text-slate-400 hover:text-violet-300 hover:underline">Go to admin</a>
                </p>
            @endif
        </div>
    </div>
@endsection
