<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        //get server id from the url
        $serverContents = $this->discordController->request('GET',null,'v10/guilds/1051573374167560202/channels');
        return $serverContents;
        if(count($serverContents) == 0) abort(400,'empty');

        $channels = [];

        foreach ($serverContents as $content) {
            if(in_array([2,4])) continue;

            array_push($channels,$content);

        }

        return $channels;


        try {

            $messages = $this->discordController->request('GET',null,'v9/channels/1387318318871871558/messages');

            // Storage::disk('local')->put("discord.reuquest", json_encode($messages));

            return $messages;

            if(count($messages) == 0) abort(400,'empty');

            // Storage::disk('local')->put("discord.reuquest", json_encode($messages));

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
