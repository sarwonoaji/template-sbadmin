<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/tables', function () {
    return view('table');
});

Route::get('/create', function () {
    return view('create');
});

Route::get('/button', function () {
    return view('button');
});

Route::get('/chart', function () {
    return view('chart');
});

Route::get('/card', function () {
    return view('card');
});