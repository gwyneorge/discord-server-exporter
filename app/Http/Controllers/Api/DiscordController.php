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
        return $this->discordController->request('GET',null,'v9/channels/1387318318871871558/messages');
    }
}
