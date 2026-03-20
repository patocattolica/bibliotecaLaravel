<?php

use Illuminate\Support\Facades\Route;


Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('/books', 'libros.book-index')->name('books.index');
    Route::livewire('/books/create', 'libros.book-form')->name('books.create');

    Route::livewire('/books/{book}', 'libros.book-show')->name('books.show');
});

require __DIR__ . '/settings.php';
