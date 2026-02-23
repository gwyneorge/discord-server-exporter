<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Services\DiscordService;
use App\Models\DiscordMessage;
use App\Models\DiscordChannel;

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

        if(count($serverContents) == 0) abort(400,'empty');

        $channels = [];

        foreach ($serverContents as $content) {

            if($content->type != 4) array_push($channels,$content);

            $channelEntry = new DiscordChannel();

            if(isset($content->parent_id)) $channelEntry->parent_id = $content->parent_id;
            $channelEntry->type = $content->type;
            $channelEntry->channel_id = $content->id;
            $channelEntry->name = $content->name;
            $channelEntry->raw_channels = json_encode($content);
            
            $channelEntry->save();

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
