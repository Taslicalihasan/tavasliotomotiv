<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;

Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/cars', [CarsController::class, 'index'])->name('cars.index');
Route::get('/about', [AboutController::class, 'index'])->name('about.index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
