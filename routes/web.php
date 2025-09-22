<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;



// public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// all authentication routes
Auth::routes(['register' => true, 'verify' => false, 'reset' => false]);

// protected routes
Route::middleware(['auth'])->group(function () {
    // dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // books
    Route::get('/books/search', [BookController::class, 'search'])->name('books.search');
    Route::resource('books', BookController::class);
    
    // borrowings
    Route::get('/borrowings/overdue', [BorrowingController::class, 'overdue'])->name('borrowings.overdue');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'return'])->name('borrowings.return');
    Route::post('/borrowings/{borrowing}/mark-overdue', [BorrowingController::class, 'markOverdue'])->name('borrowings.mark-overdue');
    Route::resource('borrowings', BorrowingController::class);
    
    // notifications routes
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    Route::get('/notifications/recent', [NotificationController::class, 'recent'])->name('notifications.recent');
    
    // only admin access routes
    Route::middleware(['admin'])->group(function () {
        // categories
        Route::resource('categories', CategoryController::class);
        
        // reports connections
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/top-books', [ReportController::class, 'topBooks'])->name('reports.top-books');
        Route::get('/reports/top-readers', [ReportController::class, 'topReaders'])->name('reports.top-readers');
    });
});

// Removed duplicate Auth::routes() call

Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home');

// Debug route for pagination testing
Route::get('/debug-pagination', function () {
    return view('debug-pagination');
})->name('debug.pagination');

