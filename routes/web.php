<?php

use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Matth\EventStack\Common\Models\Host;
use Matth\EventStack\Common\Models\Services;
use Matth\EventStack\Common\Models\ServicePlacements;

//use App\Http\Controllers\DashboardActionController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get("dashboard", function () {

        $services       = Services::all()->toArray();
        $placements     = ServicePlacements::all()->toArray();
        $h              = Host::all()->toArray();
        $hosts_services = [];
        $hosts          = [];

        foreach ($h as $hh) $hosts[$hh["hostname"]] = $hh;

        foreach ($hosts as $host) {
            foreach ($placements as $p) {
                if ($p["hostname"] === $host["hostname"]) {
                    $hosts_services[$host["hostname"]][$p["service"]] = $p;
                }
            }
        }

        foreach ($hosts_services as $hostname => $hservices) {
            $hosts[$hostname]["services"] = $hservices;
        }

        return Inertia::render("Dashboard", [
            "services"   => $services,
            "placements" => $placements,
            "hosts"      => $hosts,
        ]);

    })->name("dashboard");

//    Route::inertia('dashboard', 'Dashboard')->name('dashboard');

    Route::get("hosts", function () {
        $hosts = Host::orderBy("hostname")->get();

        return Inertia::render("Hosts", ["hosts" => $hosts]);
    })->name("hosts");


//    Route::post('/dashboard/run-action1', [DashboardActionController::class, 'run1'])->name('dashboard.run-action1');
//    Route::post('/dashboard/run-action2', [DashboardActionController::class, 'run2'])->name('dashboard.run-action2');
});

require __DIR__ . '/settings.php';
