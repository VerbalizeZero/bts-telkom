<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('simulasi');
});

Route::get('/simulasi', function () {
    return view('simulasi');
});
