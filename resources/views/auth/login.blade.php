@extends('layouts.guest')

@section('title', 'Log in — '.config('app.name', 'Automation Maker'))

@section('auth')
    <div
        class="w-full max-w-md rounded-2xl border border-teal-500/10 bg-zinc-900/85 p-8 shadow-[0_24px_48px_rgba(0,0,0,0.35)] backdrop-blur-md"
    >
        <h1 class="text-2xl font-bold tracking-tight text-[#e8edf4]">Welcome back</h1>
        <p class="mt-1 text-sm text-slate-400">Sign in with the email and password for your account.</p>

        <form class="mt-6 space-y-4" method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <div>
                <label class="mb-1.5 block text-xs font-semibold text-slate-400" for="email">Email</label>
                <input
                    id="email"
                    class="w-full rounded-[10px] border bg-black/25 px-3.5 py-2.5 text-[#e8edf4] outline-none transition placeholder:text-slate-600 focus:border-teal-500/45 focus:ring-2 focus:ring-teal-500/20 @error('email') border-red-500/50 @else border-teal-500/10 @enderror"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    autofocus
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
                    autocomplete="current-password"
                />
                @error('password')
                    <span class="mt-1.5 block text-sm text-red-400">{{ $message }}</span>
                @enderror
            </div>

            <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-400">
                <input
                    class="h-4 w-4 rounded border-teal-500/30 bg-black/25 text-teal-500 accent-teal-500 focus:ring-teal-500/30"
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                />
                Remember this device
            </label>

            <button
                type="submit"
                class="w-full rounded-[10px] bg-gradient-to-br from-teal-500 to-teal-700 py-3 text-sm font-semibold text-teal-950 shadow-[0_4px_24px_rgba(45,212,191,0.35)] transition hover:shadow-[0_6px_32px_rgba(45,212,191,0.45)] active:scale-[0.99]"
            >Log in</button>
        </form>

        <div class="mt-6 space-y-4 border-t border-teal-500/10 pt-6 text-center text-sm text-slate-400">
            @if (Route::has('register'))
                <p>
                    No account yet?
                    <a href="{{ route('register') }}" class="font-semibold text-teal-400 no-underline hover:underline">Sign up</a>
                </p>
            @endif
            @if (Route::has('admin.login'))
                <p class="text-xs text-slate-500">
                    Administrator?
                    <a href="{{ route('admin.login') }}" class="font-medium text-slate-400 no-underline hover:text-violet-300 hover:underline">Admin sign-in</a>
                </p>
            @endif
        </div>
    </div>
@endsection
