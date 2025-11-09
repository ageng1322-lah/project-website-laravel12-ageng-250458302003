<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('about', ['nama' => 'Ageng Lahsa']);
});

Route::get('/blog', function () {
    return view('blog');
});
