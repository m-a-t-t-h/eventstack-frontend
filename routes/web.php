<?php
use App\Http\Controllers\DashboardActionController;

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::inertia("hosts", "Hosts")->name("hosts");
    Route::post('/dashboard/run-action1', [DashboardActionController::class, 'run1'])->name('dashboard.run-action1');
    Route::post('/dashboard/run-action2', [DashboardActionController::class, 'run2'])->name('dashboard.run-action2');
});

require __DIR__.'/settings.php';
