<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return response()->json(['message' => 'Hello World']);
});

use App\Http\Controllers\HelloController;

Route::get('/hello', [HelloController::class, 'index']);
