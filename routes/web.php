<?php

use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/api/openapi.yaml', function () {
    return response()->file(base_path('openapi.yaml'), ['Content-Type' => 'application/yaml']);
});

Route::get('/api/documentation', fn () => view('swagger'));
