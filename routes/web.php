<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index']);

Route::get('/home/news-page/{page}', [HomeController::class, 'newsPage']);
Route::get('/home/career-page/{page}', [HomeController::class, 'careerPage']);
Route::get('/home/search', [HomeController::class, 'search']);
Route::get('/posts/{id}', [PostController::class, 'show']);
