<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\SlackWorkspace;
use Illuminate\Support\Facades\Auth;

class SlackController extends Controller
{
    public function connect()
    {
        $client_id = config('services.slack.client_id');
        $redirect_uri = config('services.slack.redirect');

        $url = "https://slack.com/oauth/v2/authorize?" . http_build_query([
            'client_id' => $client_id,
            'scope' => 'chat:write,channels:read,users:read',
            'redirect_uri' => $redirect_uri,
        ]);

        return redirect($url);
    }


    public function callback(Request $request)
    {
        $response = Http::asForm()->post(
            'https://slack.com/api/oauth.v2.access',
            [
                'client_id' => config('services.slack.client_id'),
                'client_secret' => config('services.slack.client_secret'),
                'code' => $request->code,
                'redirect_uri' => config('services.slack.redirect'),
            ]
        );

        $data = $response->json();

        if (!$data['ok']) {
            return response()->json($data);
        }

        SlackWorkspace::updateOrCreate(
            [
                'team_id' => $data['team']['id'],
            ],
            [
                'team_name' => $data['team']['name'],
                'access_token' => $data['access_token'],
            ]
        );

        // 🔥 FIXED USER HANDLING
        $user = \App\Models\User::find($request->state);

        if ($user) {
            $user->update([
                'slack_token' => $data['access_token'],
                'slack_workspace' => $data['team']['name'],
            ]);
        }

        return redirect('/dashboard')->with('success', 'Slack connected successfully');
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'channel_id' => 'required|string',
            'message' => 'required|string'
        ]);

        $workspace = SlackWorkspace::first();

        if (!$workspace) {
            return response()->json([
                'error' => 'Slack workspace not connected'
            ], 400);
        }

        $token = $workspace->access_token;

        // STEP 1️⃣ Join channel automatically
        Http::withToken($token)->post(
            'https://slack.com/api/conversations.join',
            [
                'channel' => $request->channel_id
            ]
        );

        // STEP 2️⃣ Send message
        $response = Http::withToken($token)->post(
            'https://slack.com/api/chat.postMessage',
            [
                'channel' => $request->channel_id,
                'text' => $request->message
            ]
        );

        return response()->json($response->json());
    }

    public function getChannels()
    {
        $workspace = SlackWorkspace::first();

        if (!$workspace) {
            return response()->json([
                'error' => 'Slack workspace not connected'
            ], 400);
        }

        $response = Http::withToken($workspace->access_token)
            ->get('https://slack.com/api/conversations.list', [
                'types' => 'public_channel,private_channel'
            ]);

        return response()->json($response->json());
    }
}
