<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;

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

if (! app()->environment('production')) {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/upload', [AdminController::class, 'upload'])->name('upload');
        Route::delete('/delete/{id}', [AdminController::class, 'delete'])->name('delete');
        Route::post('/toggle/{id}', [AdminController::class, 'toggle'])->name('toggle');
        Route::post('/update-order', [AdminController::class, 'updateOrder'])->name('updateOrder');
    });
}
