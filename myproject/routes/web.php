<?php

use Illuminate\Support\Facades\Route;

Route::get(uri:'/', action:'MainController@home');

Route::get(uri:'/about', action:'MainController@about');

Route::get(uri:'/art', action:'MainController@art');

//Route::get('/user/{id}/{name}', function ($id, $name) {
//    return 'ID: '.$id.'. Name: '.$name;
//});