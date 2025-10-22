<?php

use Illuminate\Support\Facades\Route;
use app\Http\Controllers\SensorController;

Route::get('/', function () {
    return view('home');
});

Route::get('/tentang', function() {
    return view('tentang');
});

Route::get('/sensor', [SensorController::class, 'sensor']);
Route::post('/hasilsensor', [SensorController::class, 'hasilsensor']);    