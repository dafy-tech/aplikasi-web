<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('edulearn');
})->name('home');

Route::get('/edulearn', function () {
    return view('edulearn');
})->name('edulearn');

Route::get('/awal', function () {
    return view('awal');
});

Route::get('/api/docs', function () {
    return view('api-docs');
})->name('api.docs');

Route::get('/api-demo', function () {
    return view('api-demo');
})->name('api.demo');
