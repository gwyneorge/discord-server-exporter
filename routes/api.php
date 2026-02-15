<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/token', function (Request $request) {

    try {
        $token = $request->session()->token();
     
        $token = csrf_token();
    } catch (\Exception $th) {
        throw $th;
    }
 
    return $token;
});


Route::get('/huh', 'App\Http\Controllers\test');