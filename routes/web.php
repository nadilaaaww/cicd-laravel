<?php

use Illuminate\Support\Facades\Route;
use App\Services\Calculator;

// Route utama (biar test tidak 404)
Route::get('/', function () {
    return 'OK';
});

// Route debug
Route::get('/test', function () {
    return 'OK';
});

// Route hitung
Route::get('/hitung', function () {
    $calc = new Calculator();

    return response()->json([
        'operasi' => '10 + 5',
        'hasil' => $calc->add(10, 5)
    ]);
});
