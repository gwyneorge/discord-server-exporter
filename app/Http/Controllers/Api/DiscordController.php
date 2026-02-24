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
        //get the server id. I got it from the weburl.
        $serverId = '1051573374167560202';
        $serverContents = $this->discordService->request('GET',null,'v10/guilds/'.$serverId.'/channels');

        if(count($serverContents) == 0) abort(400,'empty');


        foreach ($serverContents as $content) {

            try {

                $channelEntry = new DiscordChannel();

                if(isset($content->parent_id)) $channelEntry->parent_id = $content->parent_id;
                $channelEntry->type = $content->type;
                $channelEntry->channel_id = $content->id;
                $channelEntry->name = $content->name;
                $channelEntry->raw_channels = json_encode($content);
                
                $channelEntry->save();

                //skips channel categories
                if($content->type == 4) continue;

                ProccessDiscordChannelMessages::dispatch($content->id);

            } catch (\Throwable $th) {
                abort(400,'[channel id]: '.$content->id.' [Line]: '.$th->getLine().' [Error]: '.$th->getMessage());
            }
        }

        return 'Job Que Started!';
        
    }
}
