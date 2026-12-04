<?php namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MessageReceived implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(public string $text)
    {
        \Log::debug(__METHOD__);
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('dashboard')];
    }


    public function broadcastWith(): array
    {
        return ['text' => $this->text];
    }
}
