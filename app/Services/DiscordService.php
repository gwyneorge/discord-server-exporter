<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DiscordService {

    private $_APIURL = '';

    // public function __construct(){
    //     if (!Storage::disk('local')->exists("discord.token")) {
    //         Storage::disk('local')->put("discord.token", "");
    //     }
    // }

    public function getNamedBom($vaultName, $bomDocumentId, $version, $folderId){
        return $this->doAction('GET', null, $vaultName.'/bom/'.$bomDocumentId.'/'.$version.'/'.$folderId.'/named');
    }

    private function getToken(){
        $param['username'] = env('PDM_USERNAME');
        $param['password'] = env('PDM_PASSWORD');
        $response = Http::withBody(json_encode($param),'application/json')->post($this->_APIURL.'Doppler/authenticate');
        $result = json_decode($response->body());
        Storage::disk('local')->put("pdm.token", $result->JwtString);
    }

    private function doAction($method, $params, $url){
        $token = Storage::disk('local')->get("pdm.token");
        $req = Http::withHeaders([
            'Authorization' => 'Bearer '.$token
        ]);

        if ($method == 'GET') {
            $response = $req->get($this->_APIURL.$url, $params);
        } else if ($method == 'POST') {
            $response = $req->post($this->_APIURL.$url, $params);
        } else {
            throw new Exception('HTTP method not supported.'); 
        }

        if ($response->successful()) {
            return json_decode($response->body());
        }

        if ($response->unauthorized()) {
            $this->getToken();
        }

        if ($method == 'GET') {
            $response = $req->get($this->_APIURL.$url, $params);
        } else {
            $response = $req->post($this->_APIURL.$url, $params);
        }

        if ($response->successful()) {
            return json_decode($response->body());
        } else {
            $response->throw();
        }
    }    
}
