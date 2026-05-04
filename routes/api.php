<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'message' => 'OK',
        'nama' => 'Muhammad Mufti Ali Iwan',
        'nim' => '60200124168'
    ]);
});