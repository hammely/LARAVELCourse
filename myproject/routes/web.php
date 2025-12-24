<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view(view: 'about');
});

Route::get('/art', function () {
    return view(view: 'art');
});

Route::get('/user/{id}/{name}', function ($id, $name) {
    return 'ID: '.$id.'. Name: '.$name;
});