<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EduFunController;

Route::get('/', [EduFunController::class, 'index'])->name('home');
Route::get('/category/{slug}', [EduFunController::class, 'category'])->name('category');
Route::get('/writers', [EduFunController::class, 'writers'])->name('writers');
Route::get('/writer/{id}', [EduFunController::class, 'writerDetail'])->name('writer.detail');
Route::get('/about', [EduFunController::class, 'about'])->name('about');
Route::get('/popular', [EduFunController::class, 'popular'])->name('popular');
Route::get('/article/{slug}', [EduFunController::class, 'detail'])->name('article.detail');
