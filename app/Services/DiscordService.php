<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class DiscordService {

    private $_APIURL = 'https://discord.com/api/';

    public function request($method, $params, $url){

        $req = Http::withHeaders([
            'Authorization' => env('DISCORD_TOKEN')
        ]);

        if ($method == 'GET') {
            $response = $req->get($this->_APIURL.$url, $params);
        } else if ($method == 'POST') {
            $response = $req->post($this->_APIURL.$url, $params);
        } else {
            throw new \Exception('HTTP method not supported.'); 
        }

        if ($response->successful()) {
            return json_decode($response->body());
        }

        if ($method == 'GET') {
            $response = $req->get($this->_APIURL.$url, $params);
        } else {
            $response = $req->post($this->_APIURL.$url, $params);
        }

        if ($response->successful()) {
            return json_decode($response->body());
        } else {
            return $response->throw();
        }
    }    
}
