<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// --- USER SIDE ---
Route::get('/', [BookingController::class, 'index'])->name('home');
Route::get('/checkout/{id}', function ($id) {
    $ticket = \App\Models\Ticket::findOrFail($id);
    return view('checkout', compact('ticket'));
})->name('checkout');
Route::post('/book', [BookingController::class, 'store'])->name('booking.store');
Route::get('/thank-you', function() { return view('thanks'); })->name('booking.thankyou');
// Halaman yang dibuka dari Email (Barcode)
Route::get('/verify/{token}', [BookingController::class, 'checkStatus'])->name('check.status');

// --- ADMIN SIDE ---
Route::get('/admin-visco', [AdminController::class, 'index'])->name('admin.dashboard');
Route::post('/admin/tickets', [AdminController::class, 'storeTicket'])->name('admin.ticket.store');
Route::put('/admin/tickets/{id}', [AdminController::class, 'updateTicket'])->name('admin.ticket.update');
Route::delete('/admin/tickets/{id}', [AdminController::class, 'deleteTicket'])->name('admin.ticket.delete');
Route::post('/admin/approve/{id}', [AdminController::class, 'approve'])->name('admin.approve');

// Halaman Kamera Scanner Panitia
Route::get('/admin/scanner', function() { return view('admin.scanner'); })->name('admin.scanner');

// API Proses Scan (Dipanggil via AJAX dari Kamera)
Route::post('/admin/scan-process', [AdminController::class, 'processScan'])->name('admin.scan.process');

Route::post('/admin/resend-email/{id}', [AdminController::class, 'resendEmail'])->name('admin.resend');

Route::get('/admin/export-excel', [AdminController::class, 'exportData'])->name('admin.export');