<?php
use App\Http\Controllers\DashboardActionController;

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::post('/dashboard/run-action', [DashboardActionController::class, 'run'])
        ->name('dashboard.run-action');
});

require __DIR__.'/settings.php';
