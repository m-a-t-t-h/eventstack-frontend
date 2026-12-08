<?php

namespace App\Services\RabbitMQ;

use ComLaude\Amqp\Facades\Amqp;
use PhpAmqpLib\Exception\AMQPProtocolChannelException;

class Stream extends Queue
{
    protected string $queue_type = "stream";
}
