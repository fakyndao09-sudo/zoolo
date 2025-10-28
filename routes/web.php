<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Home Page
Route::get('/', function () {
    return view('home');
})->name('home');

// About Page
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

// Services Page
Route::get('/services', function () {
    return view('pages.services');
})->name('services');

// Blog Page
Route::get('/blog', function () {
    return view('pages.blog');
})->name('blog');

// Contact Page
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
