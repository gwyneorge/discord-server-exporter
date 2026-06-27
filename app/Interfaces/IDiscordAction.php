<?php

namespace App\Interfaces;
use App\Responses\DiscordActionReponse;

interface IDiscordAction
{
    public function handle(string $method, ?array $params, string $url): DiscordActionReponse;
}
