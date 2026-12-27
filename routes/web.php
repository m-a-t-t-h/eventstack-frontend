<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Matth\EventStack\Common\Models\Host;
use Matth\EventStack\Common\Models\Services;
use App\Http\Controllers\InertiaPageController;
use Matth\EventStack\Common\Models\ServicePlacements;

//use App\Http\Controllers\DashboardActionController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get("dashboard", [InertiaPageController::class, "loadDashboardPage"])->name("dashboard");
    Route::get("hosts", [InertiaPageController::class, "loadHostsPage"])->name("hosts");
    Route::get("folder-view", [InertiaPageController::class, "loadFolderViewPage"])->name("folder-view");


//    Route::post('/dashboard/run-action1', [DashboardActionController::class, 'run1'])->name('dashboard.run-action1');
//    Route::post('/dashboard/run-action2', [DashboardActionController::class, 'run2'])->name('dashboard.run-action2');
});

require __DIR__ . '/settings.php';
