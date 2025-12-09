<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\AlatMedisController;

Route::resource('alat-medis', AlatMedisController::class);