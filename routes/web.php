<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\WeeklyReportController;

use App\Http\Controllers\ProfileController;

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [WeeklyReportController::class, 'index'])->name('dashboard');
    Route::post('/log/{reportId}', [WeeklyReportController::class, 'storeLog'])->name('log.store');
    Route::post('/generate/{reportId}', [WeeklyReportController::class, 'generate'])->name('report.generate');
    Route::get('/download/{reportId}', [WeeklyReportController::class, 'downloadPdf'])->name('report.pdf');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php'; // Standard Breeze/Jetstream routes
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
