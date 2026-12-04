<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/skills', function () {
    return view('skills');
})->name('skills');

Route::get('/projects', function () {
    return view('projects');
})->name('projects');

Route::get('/certificates', function () {
    return view('certificates');
})->name('certificates');

Route::get('/work-attachments', function () {
    return view('work-attachments');
})->name('work-attachments');

Route::get('/portfolio', function () {
    return redirect()->route('projects');
})->name('portfolio');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/services', function () {
    return view('services');
})->name('services');

Route::get('/experience', function () {
    return view('experience');
})->name('experience');

Route::get('/education', function () {
    return view('education');
})->name('education');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

