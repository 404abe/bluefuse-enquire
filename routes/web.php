<?php

use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EnquiryController::class, 'create'])->name('enquiries.create');
Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');
Route::get('/enquiries/{enquiry}/confirmation', [EnquiryController::class, 'confirmation'])->name('enquiries.confirmation');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('/enquiries/{enquiry}', [AdminEnquiryController::class, 'show'])->name('enquiries.show');
    Route::patch('/enquiries/{enquiry}', [AdminEnquiryController::class, 'update'])->name('enquiries.update');
});
