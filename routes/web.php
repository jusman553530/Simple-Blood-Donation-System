<?php


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BloodDonationController;
use App\Http\Controllers\BloodReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Blood Donations CRUD routes
    Route::resource('blood-donations', BloodDonationController::class);
    
    // Blood Reports routes
    Route::get('/blood-reports', [BloodReportController::class, 'index'])->name('blood-reports.index');
    Route::get('/blood-reports/download-pdf', [BloodReportController::class, 'downloadPDF'])->name('blood-reports.pdf');
    Route::get('/blood-reports/download-excel', [BloodReportController::class, 'downloadExcel'])->name('blood-reports.excel');
});

require __DIR__.'/auth.php';