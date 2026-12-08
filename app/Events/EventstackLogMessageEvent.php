<?php namespace App\Events;

class EventstackLogMessageEvent extends WebsocketMessage
{
    public string $text;

    public function __construct(string $text)
    {
        \Log::debug($text);
        $this->text        = $text;
    }

    public function broadcastWith(): array
    {
        return [
            'text'   => $this->text,
        ];
    }
}
