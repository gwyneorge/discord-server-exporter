<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DiscordService {

    private $_APIURL = 'https://discord.com/api/';

    // 

    // public function __construct(){
    //     if (!Storage::disk('local')->exists("discord.token")) {
    //         Storage::disk('local')->put("discord.token", "");
    //     }
    // }

    public function getNamedBom($vaultName, $bomDocumentId, $version, $folderId){
        return $this->doAction('GET', null, $vaultName.'/bom/'.$bomDocumentId.'/'.$version.'/'.$folderId.'/named');
    }

    public function request($method = null, $params = null, $url = null){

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
