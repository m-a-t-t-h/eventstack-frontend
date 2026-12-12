<?php namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;
use App\Jobs\TestJob1;
use App\Models\JobsInFlight;
use Matth\EventStack\Services\Common\UsesRabbitMq;
use App\Events\MessageReceived;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

class DashboardActionController extends Controller
{
    use UsesRabbitMq;

    public static function guid()
    {
        if (function_exists('com_create_guid') === TRUE)
            return trim(com_create_guid(), '{}');

        $data    = random_bytes(16);
        $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
        $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }

    public function run1(): RedirectResponse
    {
        $guid = self::guid();

        $headers = [
            "guid"   => $guid,
            "target" => "athena",
            "unit"   => "system",
            "verb"   => "restart",
            "noun"   => "nginx",
        ];

        self::sendRabbitMqEvent([
            'target'  => 'athena',
            'command' => 'service',
            'guid'    => $guid,
            'params'  => [
                'service'       => 'nginx',
                "status"        => "start",
                "allow_restart" => "true",
            ],
        ], 'x-eventstack-command-requests', 'sdfsd', $headers);

        Inertia::flash('toast', [
            'type'    => 'info',
            'message' => 'Your request to restart nginx on athena has been queued',
        ]);

        JobsInFlight::create(["guid"=>$guid, "user_id"=>\Auth::id(), "summary"=>"Restart nginx service on athena"]);

        return back();
    }

    public function run2(): RedirectResponse
    {
        $guid = self::guid();

        self::sendRabbitMqEvent([
            'target'  => 'athena',
            'command' => 'deploy',
            'guid'    => $guid,
            'params'  => [
                'project'   => 'zabbix',
                'targetdir' => '/srv/eventstack/feeds',
                'repo'      => 'git@github.com:m-a-t-t-h/eventstack-feed-zabbix.git',
            ],
        ], 'x-eventstack-command-requests', 'sdfsd', ["guid" => $guid]);


        JobsInFlight::create(["guid"=>$guid, "user_id"=>\Auth::id(), "summary"=>"Restart fail2ban service on athena"]);

        Inertia::flash('toast', [
            'type'    => 'info',
            'message' => 'Your request to restart fail2ban on athena has been queued',
        ]);

        return back();
    }
}
