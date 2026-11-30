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

Route::get('/berita', function () {
    return view('pages.berita');
});

Route::get('/berita/1', function () {
    return view('pages.berita-detail');
});

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
});

Route::get('/admin/berita/form', function () {
    return view('admin.berita-form');
});