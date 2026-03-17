<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/discord/server-export','App\Http\Controllers\Api\DiscordController@serverExport');
Route::get('/discord','App\Http\Controllers\Api\DiscordController@index');
// ->middleware(['auth:sanctum'])
;