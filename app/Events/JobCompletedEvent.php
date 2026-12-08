<?php namespace App\Events;

class JobCompletedEvent extends WebsocketMessage
{
    public string $text;
    public int    $status_flag;

    public function __construct(string $text, int $status_flag)
    {
        $this->text        = $text;
        $this->status_flag = $status_flag;
    }

    public function broadcastWith(): array
    {
        return [
            'text'   => $this->text,
            "status" => $this->status_flag,
        ];
    }
}
