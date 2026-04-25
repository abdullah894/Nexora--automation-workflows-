@extends('layouts.app')

@section('title', 'Dashboard — '.config('app.name', 'Automation Maker'))

@section('page')
<div class="mx-auto w-full max-w-5xl space-y-6">
    <div class="rounded-2xl border border-teal-500/10 bg-zinc-900/85 p-8 backdrop-blur-md">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-[#e8edf4]">Your workspace</h1>
                <p class="mt-2 text-sm leading-relaxed text-slate-400">
                    Signed in as <strong class="font-semibold text-[#e8edf4]">{{ $user->name }}</strong>
                    <span class="text-slate-600">·</span>
                    <span class="text-teal-400">{{ $user->email }}</span>
                </p>
            </div>
            @if ($user->is_admin && Route::has('admin.dashboard'))
            <a
                href="{{ route('admin.dashboard') }}"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-[10px] border border-violet-500/30 bg-violet-500/10 px-4 py-2.5 text-sm font-semibold text-violet-300 transition hover:border-violet-400/45 hover:bg-violet-500/20">
                Open admin panel
            </a>
            @endif
        </div>
        <p class="mt-5 text-sm leading-relaxed text-slate-400">
            Use this area as a home base while you connect Laravel routes, queues, and webhooks to n8n workflows and third-party APIs.
        </p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-teal-500/10 bg-zinc-900/60 p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Automations</p>
            <p class="mt-2 text-sm font-medium text-[#e8edf4]">Workflows &amp; integrations</p>
            <p class="mt-1 text-xs text-slate-500">Hook up n8n instances and tool credentials as you extend the backend.</p>
        </div>
        @php
            $slackWorkspaceRow = \App\Models\SlackWorkspace::query()->first();
            $slackConnected = filled($user->slack_token)
                || filled($user->slack_workspace)
                || $slackWorkspaceRow !== null;
            $slackWorkspaceLabel = $user->slack_workspace
                ?? $slackWorkspaceRow?->team_name;
        @endphp
        <div class="flex flex-col rounded-2xl border border-teal-500/10 bg-zinc-900/60 p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Slack</p>
            <p class="mt-2 text-sm font-medium text-[#e8edf4]">Workspace link</p>

            <p class="mt-1 flex-1 text-xs leading-relaxed text-slate-500">
                Connect your Slack workspace so channels appear in the composer below.
            </p>

            @if ($slackConnected)
            <span class="mt-4 inline-flex w-full items-center justify-center rounded-[10px] border border-green-500/35 bg-green-500/15 px-4 py-2.5 text-sm font-semibold text-green-300 sm:w-auto sm:self-start">
                @if ($slackWorkspaceLabel)
                    Connected: {{ $slackWorkspaceLabel }}
                @else
                    Connected
                @endif
            </span>

            <a href="/slack/connect"
                class="mt-3 inline-flex w-full items-center justify-center rounded-[10px] border border-yellow-500/35 bg-yellow-500/15 px-4 py-2.5 text-sm font-semibold text-yellow-300 transition sm:w-auto sm:self-start">
                Reconnect
            </a>

            @else
            <a
                href="/slack/connect"
                class="mt-4 inline-flex w-full items-center justify-center rounded-[10px] border border-teal-500/35 bg-teal-500/15 px-4 py-2.5 text-sm font-semibold text-teal-200 transition hover:border-teal-400/50 hover:bg-teal-500/25 sm:w-auto sm:self-start">
                Connect Slack
            </a>
            @endif
        </div>
    </div>

    <div class="rounded-2xl border border-teal-500/10 bg-zinc-900/60 p-6 sm:p-8">
        <div class="flex flex-col gap-2 border-b border-white/5 pb-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-lg font-semibold tracking-tight text-[#e8edf4]">Send a message</h2>
                <p class="mt-1 text-sm text-slate-500">Pick a channel and post from your connected workspace.</p>
            </div>
        </div>

        <div class="mt-6 space-y-5">
            <div>
                <label for="channels" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Channel</label>
                <select
                    id="channels"
                    class="w-full appearance-none rounded-lg border border-white/10 bg-[#0c0f14] bg-[length:1rem_1rem] bg-[right_0.75rem_center] bg-no-repeat px-3 py-2.5 pr-10 text-sm text-[#e8edf4] outline-none transition focus:border-teal-500/40 focus:ring-2 focus:ring-teal-500/15"
                    style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 fill=%22none%22 viewBox=%220 0 24 24%22 stroke=%2394a3b8%22%3E%3Cpath stroke-linecap=%22round%22 stroke-linejoin=%22round%22 stroke-width=%222%22 d=%22M19 9l-7 7-7-7%22/%3E%3C/svg%3E')"></select>
            </div>
            <div>
                <label for="message" class="mb-2 block text-xs font-semibold uppercase tracking-wider text-slate-500">Message</label>
                <textarea
                    id="message"
                    rows="4"
                    placeholder="Write something for the channel…"
                    class="w-full resize-y rounded-lg border border-white/10 bg-[#0c0f14] px-3 py-2.5 text-sm text-[#e8edf4] outline-none placeholder:text-slate-600 focus:border-teal-500/40 focus:ring-2 focus:ring-teal-500/15"></textarea>
            </div>
            <button
                type="button"
                onclick="sendMessage()"
                class="inline-flex w-full items-center justify-center rounded-[10px] border border-teal-500/35 bg-teal-500/15 px-5 py-2.5 text-sm font-semibold text-teal-200 transition hover:border-teal-400/50 hover:bg-teal-500/25 sm:w-auto">
                Send message
            </button>
        </div>
    </div>
</div>

<script>
    async function loadChannels() {
        const response = await fetch('/slack/channels');
        const data = await response.json();

        const dropdown = document.getElementById('channels');
        dropdown.innerHTML = '';

        data.channels.forEach((channel) => {
            const option = document.createElement('option');
            option.value = channel.id;
            option.text = channel.name;
            dropdown.appendChild(option);
        });
    }

    async function sendMessage() {
        const channel_id = document.getElementById('channels').value;
        const message = document.getElementById('message').value;

        const response = await fetch('/slack/send-message', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
            },
            body: JSON.stringify({
                channel_id,
                message,
            }),
        });

        const result = await response.json();

        alert(result.ok ? 'Message Sent 🚀' : 'Failed ❌');
    }

    loadChannels();
</script>
@endsection