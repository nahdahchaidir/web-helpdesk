<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::middleware('can:reporter')->group(function () {
        Route::get('tickets/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('tickets', [TicketController::class, 'store'])->name('tickets.store');
    });
    Route::resource('tickets', TicketController::class)->except(['create', 'store']);
    Route::post('tickets/{ticket}/replies', [ReplyController::class, 'store'])->name('replies.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('can:staff')->group(function () {
        Route::get('replies', [ReplyController::class, 'index'])->name('replies.index');
        Route::delete('replies/{reply}', [ReplyController::class, 'destroy'])->name('replies.destroy');
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    });
});

require __DIR__.'/auth.php';
