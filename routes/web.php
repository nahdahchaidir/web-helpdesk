<?php
use App\Http\Controllers\{CategoryController, DashboardController, ReplyController, TicketController};
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('tickets', TicketController::class);
    Route::post('tickets/{ticket}/replies', [ReplyController::class, 'store'])->name('replies.store');

    Route::middleware('can:staff')->group(function () {
        Route::delete('replies/{reply}', [ReplyController::class, 'destroy'])->name('replies.destroy');
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    });
});

require __DIR__.'/auth.php';
