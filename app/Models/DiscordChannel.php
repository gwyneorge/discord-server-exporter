<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscordChannel extends Model
{
    public $timestamps = false;

    public function discordChannelsType(){
        return $this->hasOne(DiscordChannelsType::class,'type','type_id');
    }
}
