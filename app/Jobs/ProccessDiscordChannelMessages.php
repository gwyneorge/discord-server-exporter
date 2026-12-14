<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Actions\DiscordAction;
use App\Models\DiscordMessage;
use App\Models\NoSql\DiscordMessage as NoSqlDiscordMessage;

final readonly class ProccessDiscordChannelMessages implements ShouldQueue
{
    use Queueable;

    public function __construct(public readonly string $channelId){}

    public function handle(DiscordAction $discordAction): void
    {
        $messages = $discordAction->handle('GET', null, 'v9/channels/' . $this->channelId . '/messages');

        if (count($messages->data) == 0) return;

        $hasMongoDb = config('database.connections.mongodb.database') && class_exists(\MongoDB\Laravel\Eloquent\Model::class);

        foreach ($messages->data as $message) {
            $discordMessage = new DiscordMessage();
            $discordMessage->message_id = $message->id;
            $discordMessage->channel_id = $message->channel_id;

            if (!empty($message->attachments)) {
                foreach ($message->attachments as $attachment) {
                    $extension = pathinfo($attachment->filename, PATHINFO_EXTENSION);
                    $fileContents = file_get_contents($attachment->url);
                    Storage::disk('local')->put('discord-images/' . $message->id . '.' . $extension, $fileContents);
                }
            }

            $discordMessage->save();

            if ($hasMongoDb) {
                NoSqlDiscordMessage::updateOrCreate(
                    ['_id' => $discordMessage->id],
                    json_decode(json_encode($message), true)
                );
            } else {
                $discordMessage->raw_message = json_encode($message);
                $discordMessage->save();
            }

        }
            
        Log::info('ProccessDiscordChannelMessages finished', ['channel_id' => $this->channelId]);
    }
}