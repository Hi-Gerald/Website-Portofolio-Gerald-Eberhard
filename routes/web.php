<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Home');
});

Route::get('/halamanProject', function () {
    return view('Portofolio');
})->name('halamanProject');

Route::get('/halamanUtama', function () {
    return view('Home');
})->name('halamanUtama');
