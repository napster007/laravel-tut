<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NinjaControlller;
use App\Models\Ninja;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ninjas', [NinjaControlller::class, 'index']);
Route::get('/ninjas/create', [NinjaControlller::class, 'create']);
Route::get('/ninjas/{id}', [NinjaControlller::class, 'show']);
