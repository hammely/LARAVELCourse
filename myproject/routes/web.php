<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view(view: 'about');
});

Route::get('/user/{id}/{name}', function ($id, $name) {
    return 'ID: '.$id.'. Name: '.$name;
});