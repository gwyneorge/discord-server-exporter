<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Services\DiscordService;
use App\Models\DiscordMessage;

class ProccessDiscordChannelMessages implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly string $channelId)
    {
        //
    }

    public function handle(DiscordService $discordService): void
    {
        $messages = $discordService->request('GET', null, 'v9/channels/' . $this->channelId . '/messages');

        if (count($messages) == 0) return;

        foreach ($messages as $message) {
            $discordMessage = new DiscordMessage();
            $discordMessage->message_id = $message->id;
            $discordMessage->channel_id = $message->channel_id;
            $discordMessage->raw_message = json_encode($message);
            $discordMessage->save();
        }
    }
}