<?php namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Events\MessageReceived;
use Illuminate\Http\RedirectResponse;

class DashboardActionController extends Controller
{
    public function run(): RedirectResponse
    {
        MessageReceived::dispatch('A new message arrived');

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Action completed!!',
        ]);

        return back()->with('success', 'Action completed at '.date('H:i:s'));
    }
}
