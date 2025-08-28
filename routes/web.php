<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\TamuController;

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

        Route::resource('/admin', AdminController::class);

        Route::resource('/karyawan', KaryawanController::class);

        Route::resource('/tamu', TamuController::class)->only('index', 'show', 'destroy');             

        Route::get('/ubah-profil',[App\Http\Controllers\ProfilController::class, 'index'])->name('ubah-profil');
        Route::post('/ubah-profil',[App\Http\Controllers\ProfilController::class, 'update'])->name('ubah-profil.update');
} );

