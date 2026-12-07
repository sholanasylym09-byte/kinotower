<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/preview/login', fn () => view('admin.auth.login'));
Route::get('/preview/dashboard', fn () => view('admin.dashboard'));