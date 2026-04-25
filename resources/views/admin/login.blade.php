<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — {{ config('app.name', 'Automation Maker') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-[#080b10] font-sans text-[#e8edf4] antialiased"
      style="font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif">

    {{-- Background --}}
    <div class="pointer-events-none fixed inset-0 -z-10
        bg-[linear-gradient(rgba(99,102,241,0.04)_1px,transparent_1px),linear-gradient(90deg,rgba(99,102,241,0.04)_1px,transparent_1px)]
        bg-[length:48px_48px]" aria-hidden="true"></div>
    <div class="pointer-events-none fixed -top-[20%] left-1/2 -z-10 -translate-x-1/2
        h-[28rem] w-[28rem] rounded-full bg-violet-600/15 blur-[100px]" aria-hidden="true"></div>

    <div class="w-full max-w-sm px-4">

        {{-- Logo --}}
        <div class="mb-8 flex flex-col items-center gap-3">
            <span class="flex h-12 w-12 items-center justify-center rounded-[14px]
                bg-gradient-to-br from-violet-500 to-indigo-700 text-base font-bold text-white
                shadow-[0_0_28px_rgba(139,92,246,0.5)]">A</span>
            <div class="text-center">
                <p class="text-lg font-bold text-[#e8edf4]">Admin Portal</p>
                <p class="text-xs text-slate-500">{{ config('app.name', 'Automation Maker') }}</p>
            </div>
        </div>

        {{-- Card --}}
        <div class="rounded-2xl border border-white/8 bg-[#0d1018] p-8 shadow-[0_24px_64px_rgba(0,0,0,0.5)]">
            <h1 class="text-xl font-bold tracking-tight text-[#e8edf4]">Sign in to admin</h1>
            <p class="mt-1 text-sm text-slate-500">Admin accounts only. Regular users cannot access this area.</p>

            <form class="mt-6 space-y-4" method="POST" action="{{ route('admin.login.post') }}" novalidate>
                @csrf

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-400" for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        autofocus
                        class="w-full rounded-xl border bg-black/30 px-3.5 py-2.5 text-sm text-[#e8edf4] outline-none transition
                            placeholder:text-slate-600
                            focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20
                            @error('email') border-red-500/50 @else border-white/8 @enderror"
                        placeholder="admin@example.com"
                    />
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-slate-400" for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="w-full rounded-xl border bg-black/30 px-3.5 py-2.5 text-sm text-[#e8edf4] outline-none transition
                            focus:border-violet-500/50 focus:ring-2 focus:ring-violet-500/20
                            @error('password') border-red-500/50 @else border-white/8 @enderror"
                        placeholder="••••••••"
                    />
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-400">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                        class="h-4 w-4 rounded border-violet-500/30 bg-black/30 accent-violet-500" />
                    Remember this device
                </label>

                <button type="submit"
                    class="mt-2 w-full rounded-xl bg-gradient-to-br from-violet-500 to-indigo-700 py-3 text-sm font-semibold text-white
                        shadow-[0_4px_24px_rgba(139,92,246,0.4)] transition
                        hover:shadow-[0_6px_32px_rgba(139,92,246,0.5)] active:scale-[0.99]">
                    Sign in
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-slate-600">
            Not an admin?
            <a href="{{ route('login') }}" class="text-slate-400 underline hover:text-slate-200">User login</a>
            &nbsp;·&nbsp;
            <a href="{{ url('/') }}" class="text-slate-400 underline hover:text-slate-200">Back to site</a>
        </p>
    </div>

</body>
</html>
