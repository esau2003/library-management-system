<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EResourceController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReadingRoomController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Catalogue — everyone can browse
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('books.reviews.store');
    Route::post('/books/{book}/reserve', [ReservationController::class, 'store'])->name('books.reserve');

    // Reservations
    Route::get('/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'cancel'])->name('reservations.cancel');

    // Reading rooms
    Route::get('/reading-rooms', [ReadingRoomController::class, 'index'])->name('reading-rooms.index');
    Route::post('/reading-rooms', [ReadingRoomController::class, 'store'])->name('reading-rooms.store');
    Route::delete('/reading-rooms/bookings/{booking}', [ReadingRoomController::class, 'cancel'])->name('reading-rooms.cancel');

    // Digital library
    Route::get('/e-resources', [EResourceController::class, 'index'])->name('eresources.index');
    Route::get('/e-resources/{eresource}/download', [EResourceController::class, 'download'])->name('eresources.download');

    // My loans (member) — reuse borrowings index scoped in controller could be added; kept simple via dashboard.

    // Staff-only (admin + librarian)
    Route::middleware('role:admin,librarian')->group(function () {
        Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'store'])->name('books.store');
        Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
        Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
        Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
        Route::post('/books/{book}/add-copy', [BookController::class, 'addCopy'])->name('books.add-copy');

        Route::get('/borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
        Route::get('/borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
        Route::post('/borrowings', [BorrowingController::class, 'issue'])->name('borrowings.issue');
        Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
        Route::post('/borrowings/{borrowing}/renew', [BorrowingController::class, 'renew'])->name('borrowings.renew');

        Route::get('/fines', [FineController::class, 'index'])->name('fines.index');
        Route::post('/fines/{fine}/mark-paid', [FineController::class, 'markPaid'])->name('fines.mark-paid');

        Route::get('/members', [MemberController::class, 'index'])->name('members.index');
        Route::get('/members/{member}', [MemberController::class, 'show'])->name('members.show');
        Route::post('/members/{member}/toggle-suspend', [MemberController::class, 'toggleSuspend'])->name('members.toggle-suspend');

        Route::get('/e-resources/create', [EResourceController::class, 'create'])->name('eresources.create');
        Route::post('/e-resources', [EResourceController::class, 'store'])->name('eresources.store');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});
