<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    Route::get('/tickets', function () {
        return view('tickets.index');
    })->name('tickets.index');

    Route::get('/tickets/create', function () {
        return view('tickets.create');
    })->name('tickets.create');

    Route::get('/tickets/{ticketId}', function ($ticketId) {
        return view('tickets.show', compact('ticketId'));
    })->name('tickets.show');

    Route::get('/admin/tickets', function () {
        return view('admin.tickets');
    })->name('admin.tickets');
});

require __DIR__.'/auth.php';