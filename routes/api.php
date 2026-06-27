<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/discord/server-export','App\Http\Controllers\Api\DiscordController@serverExport')->middleware(['auth:sanctum']);
Route::get('/discord/messages','App\Http\Controllers\Api\DiscordController@messegesIndex')->middleware(['auth:sanctum']);
Route::get('/discord/channels','App\Http\Controllers\Api\DiscordController@channelsIndex')->middleware(['auth:sanctum']);