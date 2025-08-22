<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
    'confirm' => false
]);

Route::group([ 'middleware' => ['auth']], 
    function () {
        Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
} );

