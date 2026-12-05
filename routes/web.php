<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PizzaCrudController;
use Illuminate\Support\Facades\Route;

/*
| Homework pages — Blade views (AUTHENTICATION chapter further developed)
*/
Route::get('/', fn () => view('home'))->name('home');
Route::get('/introduction', fn () => view('introduction'))->name('introduction');
Route::get('/database', [DatabaseController::class, 'index'])->name('database');
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/graph', [GraphController::class, 'index'])->name('graph');

/*
| AUTHENTICATION chapter: logged-in / admin Blade pages
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/user', fn () => view('user'))->name('user');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    Route::get('/admin', [AdminController::class, 'adminPage'])->name('admin');
});

Route::middleware(['auth', 'role:admin'])->prefix('crud')->name('crud.')->group(function () {
    Route::get('/', [PizzaCrudController::class, 'index'])->name('index');
    Route::post('/', [PizzaCrudController::class, 'store'])->name('store');
    Route::get('/{pizza}/edit', [PizzaCrudController::class, 'edit'])->name('edit');
    Route::put('/{pizza}', [PizzaCrudController::class, 'update'])->name('update');
    Route::delete('/{pizza}', [PizzaCrudController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', fn () => view('dashboard'))->name('dashboard');
});

require __DIR__.'/settings.php';
