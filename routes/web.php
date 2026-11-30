<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/profil', function () {
    return view('pages.profil');
});

Route::get('/login', function () {
    return view('auth.login');
});