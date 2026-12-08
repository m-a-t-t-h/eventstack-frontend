<?php namespace App\Events;

use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class WebsocketMessage implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function broadcastOn(): array
    {
        return [new PrivateChannel('dashboard')];
    }
}
