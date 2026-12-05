<?php namespace App\Http\Controllers;

use App\Events\MessageReceived;
use App\Services\UsesRabbitMq;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class DashboardActionController extends Controller
{
    use UsesRabbitMq;

    public function run(): RedirectResponse
    {
        MessageReceived::dispatch('A new message arrived');

        $guid = bin2hex(openssl_random_pseudo_bytes(16));

        self::sendRabbitMqEvent([
            'target' => 'elfin',
            'command' => 'deploy',
            'guid' => $guid,
            'params' => [
                'project' => 'zabbix',
                'targetdir' => '/srv/eventstack/feeds',
                'repo' => 'git@github.com:m-a-t-t-h/eventstack-feed-zabbix.git',
            ],
        ], 'x-eventstack-command-requests', 'sdfsd');

        Inertia::flash('toast', [
            'type' => 'info',
            'message' => 'Your request has been queued',
        ]);

        return back();
    }
}
