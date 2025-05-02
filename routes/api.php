<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Authcontroller;
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route::group([
//     "middleware" => "auth:sanctum"
// ],
// function(){
// Route::get('userprofile', [Authcontroller::class, 'UserProfile'])
//     ->name('userprofile');
//     // Route::get('logout', [Authcontroller::class, 'logout'])
//     // ->name('logout');
//     Route::get('UserResource', [Authcontroller::class, 'UserResource'])
//     ->name('UserResource');
// });












