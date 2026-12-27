<?php namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\JobsInFlight;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Matth\EventStack\Common\Models\Host;
use Matth\EventStack\Common\Models\Services;
use Matth\EventStack\Common\Services\UsesRabbitMq;
use Matth\EventStack\Common\Models\ServicePlacements;

class InertiaPageController extends Controller
{

    public function loadDashboardPage()
    {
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
    }

    public function loadHostsPage()
    {
        $hosts = Host::orderBy("hostname")->get();

        return Inertia::render("Hosts", ["hosts" => $hosts]);
    }

    public function loadFolderViewPage()
    {
        $tree = [

        ];

        return Inertia::render("FolderViewPage", []);
    }
}
