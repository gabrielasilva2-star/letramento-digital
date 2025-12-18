<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/atividades', function () {
    return view('atividades');
});

Route::get('/materiais', function () {
    return view('materiais');
});

Route::get('/equipe', function () {
    return view('equipe');
});

Route::get('/equipe', function () {
    return view('equipe');
});

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/certificados', function () {
    return view('certificados');
});

Route::get('/login', function () {
    return view('login');
});
