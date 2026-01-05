<?php
use Illuminate\Support\Facades\Route;
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/form', function () {
    return view('form');
})->name('form');

Route::get('/table', function () {
    return view('table');
})->name('table');;



