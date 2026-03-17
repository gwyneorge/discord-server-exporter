<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscordMessage extends Model
{
    public $timestamps = false;

    public function channel(){
        return $this->belongsTo(DiscordChannel::class,'channel_id','channel_id');
    }
}
