<?php

namespace App\Models\NoSql;

use MongoDB\Laravel\Eloquent\Model;

class DiscordMessage extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'discord_messages';
    protected $guarded = [];
}