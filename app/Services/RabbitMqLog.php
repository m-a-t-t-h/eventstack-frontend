<?php

namespace App\Services;

class RabbitMqLog
{
    use UsesRabbitMq;

    public static function log($msg, $routing_key = "")
    {
        print $msg . "\n";
        \Log::debug($msg);
        self::sendRabbitMqEvent($msg, "x-eventstack-logs", $routing_key);
    }
}
