<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/discord','App\Http\Controllers\Api\DiscordController@main')
// ->middleware(['auth:sanctum'])
;