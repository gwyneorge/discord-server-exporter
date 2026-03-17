<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Services\DiscordService;
use App\Models\DiscordChannel;
use App\Models\DiscordMessage;
use App\Jobs\ProccessDiscordChannelMessages;

class DiscordController
{
    private $discordService;

    public function __construct(DiscordService $discordService)
    {
        $this->discordService = $discordService;
    }

    public function serverExport(Request $request){
        //get the server id. I got it from the weburl.
        // $serverId = '1051573374167560202';
        $request->validate([
            'serverId' => 'requirede|regex:/^\d+$/',
        ]);

        $serverContents = $this->discordService->request('GET',null,'v10/guilds/'.strval($request->serverId).'/channels');

        if(count($serverContents) == 0) abort(400,'Server request turned empty');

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

    public function index(Request $request): \Illuminate\Http\JsonResponse{

        $request->validate([
            'withRelations' => 'nullable|boolean',
            'channelId' => 'nullable|regex:/^\d+$/',
            'messageId' => 'nullable|regex:/^\d+$/',
            'filters' => 'nullable|array',
            'orderBy' => 'nullable|array',
            'take' => 'nullable|integer|min:1|max:100',
        ]);
        
        $request->channelId;
        $request->parentId;
        $request->messageId;
        $request->filters;
        $request->orderBy;
        $request->take;

        $messeges = DiscordMessage::query();

        if($request->channelId) $messeges = $messeges->where('channel_id', $request->channelId);


        if($request->messageId) $messeges = $messeges->where('messageId', $request->messageId);

        if (!empty($filters)) {
            $filters = json_decode($filters,true);
            $messeges = $messeges->where(function ($query) use ($filters) {
                foreach (array_keys($filters) as $filter) {
                    $query->where($filter, 'like', '%'.$filters[$filter].'%');
                }
            });
        }
    
        if (!empty($orderby)) {
            $orderBy = json_decode($orderBy, true);
            $messeges = $messeges->orderBy($orderBy['selector'], $orderBy['desc'] ? 'desc' : 'asc');
        }

        if($request->take){
            $messeges = $messeges->paginate($request->take);
        }else{
            $messeges = $messeges->get();
        }

        return response()->json($messeges);

    }
}
