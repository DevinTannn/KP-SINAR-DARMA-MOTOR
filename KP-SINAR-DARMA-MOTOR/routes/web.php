<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home.index');
});
Route::get('/register', function () {
    return view('auth.login');
});

Route::get('/index', function () {
    return view('pages.home.index');
});