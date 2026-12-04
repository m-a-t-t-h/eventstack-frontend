<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class DashboardActionController extends Controller
{
    public function run(): RedirectResponse
    {
        // Perform the action here.

        \Log::debug("here");

        return back()->with('success', 'Action completed.');
    }
}
