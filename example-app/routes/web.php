<?php

use App\Http\Controllers\CourseCatalogController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');
Route::get('/courses', CourseCatalogController::class)
    ->name('courses.index');
