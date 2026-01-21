<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuotationPdfController;
Route::get('/', function () {
    // If already logged in, go straight to the admin panel
    if (auth()->check()) {
        return redirect('/admin');
    }

    return view('welcome-jkk');
})->name('welcome');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin/quotations/{quotation}/pdf', [QuotationPdfController::class, 'download'])
        ->name('quotations.pdf');
});

