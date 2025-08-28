<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;

// Dashboard
Route::get('/', fn() => view('dashboard'))->name('dashboard');

// Master pages (views)
Route::get('/master/authors', [AuthorController::class, 'index'])->name('authors.index');
Route::get('/master/categories', [CategoryController::class, 'index'])->name('categories.index');

// Categories Resource & Custom Routes
Route::resource('categories', CategoryController::class);

// Toggle Category Status
Route::patch('categories/{category}/toggle', [CategoryController::class, 'toggle'])
    ->name('categories.toggle');
Route::post('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggleStatus');
Route::get('categories/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('categories.toggleStatus');

// Authors Resource
Route::resource('authors', AuthorController::class);

// Books Resource

Route::resource('books', BookController::class)->except(['show']);
Route::resource('books', BookController::class);
Route::get('books/{book}/toggle-status', [BookController::class, 'toggleStatus'])->name('books.toggleStatus');
Route::post('books/{book}/toggle-status', [BookController::class, 'toggleStatus'])->name('books.toggleStatus');

