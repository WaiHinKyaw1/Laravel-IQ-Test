<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceTeamWebController;
use App\Http\Controllers\ServiceTypeWebController;
use App\Http\Controllers\ServiceWebController;
use App\Http\Controllers\StatusWebController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__ . '/auth.php';

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('services', ServiceWebController::class);
    Route::resource('statuses', StatusWebController::class);
    Route::post('services/{service}/update-status', [ServiceWebController::class, 'updateStatus'])
        ->name('services.update-status');
    Route::resource('service-types', ServiceTypeWebController::class);

    Route::resource('service-teams', ServiceTeamWebController::class);
});
