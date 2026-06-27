<?php

declare(strict_types=1);

namespace App\Actions;

use App\Interfaces\IDiscordAction;
use App\Responses\DiscordActionReponse;

use Illuminate\Support\Facades\Http;

final readonly class DiscordAction implements IDiscordAction {

    private string $_APIURL;

    public function __construct(){
        $this->_APIURL = 'https://discord.com/api/';
    }

    public function handle(string $method, ?array $params, string $url): DiscordActionReponse
    {
        $req = Http::withHeaders(['Authorization' => config('variables.DISCORD_TOKEN')]);

        if ($method == 'GET') {
            $response = $req->get($this->_APIURL.$url, $params);
        } else if ($method == 'POST') {
            $response = $req->post($this->_APIURL.$url, $params);
        } else {
            throw new \Exception('HTTP method not supported.'); 
        }

        if ($response->successful()) {
            return new DiscordActionReponse(json_decode($response->body()));
        }
        if ($method == 'GET') {
            $response = $req->get($this->_APIURL.$url, $params);
        } else {
            $response = $req->post($this->_APIURL.$url, $params);
        }
        
        if ($response->successful()) {
            return new DiscordActionReponse(json_decode($response->body()));
        } else {
            return new DiscordActionReponse(null, $response->throw());
        }
    }    
}