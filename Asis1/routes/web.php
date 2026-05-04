<?php

use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Laravel 13 running on PHP 8.5',
        'nama' => 'Muhammad Mufti Ali Iwan',
        'nim' => '60200124168'
    ]);
});