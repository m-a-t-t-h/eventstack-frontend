<?php namespace App\Events;


class MessageReceived extends WebsocketMessage
{

    public function __construct(public string $text)
    {
        \Log::debug(__METHOD__);
    }

    public function broadcastWith(): array
    {
        return ['text' => $this->text];
    }
}
