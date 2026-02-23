<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Services\DiscordService;

class DiscordController
{
    private $discordController;

    public function __contruct(DiscordService $discordController)
    {
        $this->discordController = $discordController;
    }

    public function main()
    {
    }
}
