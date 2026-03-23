<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ZoomController;
use App\Http\Controllers\GoogleMeetController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/users', [UserController::class, 'index']);
Route::get('/users/edit/{id}', [UserController::class, 'edit']);

Route::delete('/users/delete/{id}', [UserController::class, 'destroy']);

Route::get('/create-zoom', [ZoomController::class, 'create']);
Route::view('/zoom-demo', 'zoom-demo');

Route::get('/gg-meet', function () {
    return view('gg-meet');
});
Route::get('/google/login', [GoogleMeetController::class, 'googleLogin']);
Route::get('/google/callback', [GoogleMeetController::class, 'googleCallback']);