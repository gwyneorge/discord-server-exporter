<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Services\DiscordService;
use App\Models\DiscordChannel;
use App\Jobs\ProccessDiscordChannelMessages;

class DiscordController
{
    private $discordService;

    public function __construct(DiscordService $discordService)
    {
        $this->discordService = $discordService;
    }

    public function main()
    {
        $serverContents = $this->discordService->request('GET',null,'v10/guilds/1051573374167560202/channels');

        if(count($serverContents) == 0) abort(400,'empty');


        foreach ($serverContents as $content) {

            try {

                // $channelEntry = new DiscordChannel();

                // if(isset($content->parent_id)) $channelEntry->parent_id = $content->parent_id;
                // $channelEntry->type = $content->type;
                // $channelEntry->channel_id = $content->id;
                // $channelEntry->name = $content->name;
                // $channelEntry->raw_channels = json_encode($content);
                
                // $channelEntry->save();

                //skips channel categories
                if($content->type == 4) continue;

                ProccessDiscordChannelMessages::dispatch($content->id);

            } catch (\Throwable $th) {
                abort(400,'[channel id]: '.$content->id.' [Line]: '.$th->getLine().' [Error]: '.$th->getMessage());
            }
        }

        return 'Messages saved succesfully!';
        
    }
}
