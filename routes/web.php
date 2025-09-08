<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/namarblx', function () {
    return "Halo!, saya aisyah bomcil rosblok!";
});