<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ninjas', function () {
    $ninjas = [
        ['name' => 'Naruto', 'age' => 30,"skill" => "Stealth", "id" => 1],
        ['name' => 'Sakura', 'age' => 25, "skill" => "Agility", "id" => 2],
        ['name' => 'Kakashi', 'age' => 35, "skill" => "Strength", "id" => 3],
    ];
    return view('ninjas.index',["greeting" => "Welcome to the Ninja Page", "ninjas" => $ninjas, "ninjas" => $ninjas]);
});

Route::get('/ninjas/{id}', function ($id) {
    $ninjas = [
        ['name' => 'Naruto', 'age' => 30,"skill" => "Stealth", "id" => 1],
        ['name' => 'Sakura', 'age' => 25, "skill" => "Agility", "id" => 2],
        ['name' => 'Kakashi', 'age' => 35, "skill" => "Strength", "id" => 3],
    ];
    $ninja = collect($ninjas)->firstWhere('id', $id);
    return view('ninjas.show', ["ninja" => $ninja]);
});
