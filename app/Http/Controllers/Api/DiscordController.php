<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Services\DiscordService;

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
        } catch (\Throwable $th) {
            abort(400,$th);
        }

        if(count($messages) == 0) abort(400,'empty');

        foreach ($messages as $message) {
            
        }
        
    }
}
