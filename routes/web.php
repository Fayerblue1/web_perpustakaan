<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;          
use App\Http\Controllers\MyBookController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookController::class, 'index'])->name('books.index');;
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


route::middleware('auth')->group(function () {
    Route::get('/my-books/create', [MyBookController::class, 'create'])->name('my-books.create');
    Route::post('/my-books/store', [MyBookController::class, 'store'])->name('my-books.store');
    Route::get('/my-books/{myBook}/edit', [MyBookController::class, 'edit'])->name('my-books.edit');
    route::put('/my-books/{myBook}', [MyBookController::class, 'update'])->name('my-books.update');
    route::delete('/my-books/{myBook}', [MyBookController::class, 'destroy'])->name('my-books.destroy');
});