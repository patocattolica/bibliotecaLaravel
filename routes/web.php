<?php

use Illuminate\Support\Facades\Route;


Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('/books', 'libros.book-index')->name('books.index');
    // Route::get('/books/create', BookForm::class)->name('books.create');
    // Route::get('/books/{book}', BookShow::class)->name('books.show');
    // Route::get('/books/{book}/edit', BookForm::class)->name('books.edit');
});

require __DIR__ . '/settings.php';
