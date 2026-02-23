<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Services\DiscordService;
use App\Models\DiscordMessage;

class DiscordController
{
    private $discordController;

    public function __construct(DiscordService $discordController)
    {
        $this->discordController = $discordController;
    }

    public function main()
    {
        try {
            $messages = $this->discordController->request('GET',null,'v9/channels/1387318318871871558/messages');

            if(count($messages) == 0) abort(400,'empty');

            foreach ($messages as $message) {
                $discordMessage = new DiscordMessage();
                $discordMessage->message_id = $message->id;
                $discordMessage->channel_id = $message->channel_id;
                $discordMessage->raw_message = json_encode($message);
                $discordMessage->save();
            }

        } catch (\Throwable $th) {
            abort(400,$th);
        }

        return 'Messages saved succesfully!';
        
    }
}
