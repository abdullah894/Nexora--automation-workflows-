<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendSlackMessage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $token;
    public $channel;
    public $message;

    public function __construct($token, $channel, $message)
    {
        $this->token = $token;
        $this->channel = $channel;
        $this->message = $message;
    }

    public function handle(): void
    {
        Http::withToken($this->token)
            ->post('https://slack.com/api/chat.postMessage', [
                'channel' => $this->channel,
                'text' => $this->message
            ]);
    }
}