<?php

namespace App\Services\RabbitMQ;

use ComLaude\Amqp\Facades\Amqp;
use PhpAmqpLib\Exception\AMQPProtocolChannelException;

class Queue extends RabbitMQ
{
    protected string $name;
    protected string $queue_type = "classic";

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function exists(): bool
    {
        $exists = FALSE;
        try {
            $connection = $this->connect();
            $channel    = $connection->channel();
            $channel->queue_declare($this->name, TRUE);

            $exists = TRUE;
        }
        catch (AMQPProtocolChannelException $e) {
        }

        if ($channel) $channel->close();
        if ($connection) $connection->close();

        return $exists;
    }

    public function delete(): bool
    {
        if (!$this->exists()) return FALSE;

        try {
            $connection = $this->connect();
            $channel    = $connection->channel();
            $channel->queue_delete($this->name);
            $channel->close();

            return TRUE;
        }
        finally {
            $connection->close();
        }
    }

    public function purge()
    {
        if (!$this->exists()) return FALSE;

        try {
            $connection = $this->connect();
            $channel    = $connection->channel();
            $channel->queue_purge($this->name);
            $channel->close();

            return TRUE;
        }
        finally {
            $connection->close();
        }
    }

    public function create(): bool
    {
        if ($this->exists()) return FALSE;

        try {
            $connection = $this->connect();
            $channel    = $connection->channel();
            $channel->queue_declare(
                $this->name,
                FALSE,
                TRUE,
                FALSE,
                FALSE
            );

            $channel->close();

            return TRUE;
        }
        finally {
            $connection->close();
        }
    }

    public function listen(callable $callback): bool
    {
        if (!$this->name) {
            throw new \Exception("name not defined");
        }

        if (!$this->exists()) return FALSE;

        $verbose = FALSE;

        $args = [
            'queue'            => $this->name,
            'host'             => env("RABBITMQ_HOST"),
            'port'             => env("RABBITMQ_PORT"),
            'username'         => env("RABBITMQ_USER"),
            'password'         => env("RABBITMQ_PASSWORD"),
            'vhost'            => "/", //env("RABBITMQ_VHOST"),
            'persistent'       => FALSE,
            'queue_properties' => [
                'x-queue-type' => ['S', $this->queue_type],
            ],
        ];

        Amqp::consume(function ($message) use ($callback, $args, $verbose) {

            $properties  = $message->get_properties();
            $headers     = $properties['application_headers'] ?? NULL;
            $headers     = $headers instanceof \PhpAmqpLib\Wire\AMQPTable ? $headers->getNativeData() : (array)$headers;
            $deliveryTag = $message->getDeliveryTag();
            $body        = $message->body;

            if ($headers) {
                if (array_key_exists("content_type", $headers) && $headers["content_type"] === "application/json") {
                    $body = json_decode($body, TRUE);
                }
                if (array_key_exists("target", $headers) && $headers["target"] !== trim(`hostname`)) return;
            }

            if ($verbose) {
                print str_repeat("=", 80) . "\n";
                print "delivery_tag=" . $deliveryTag . "\n";
                foreach ($headers as $header => $value) {
                    print "$header=$value\n";
                }
                print str_repeat("-", 80) . "\n";

                print_r($body);
                print "\n";
            }

            $do_continue = $callback($body, $headers);

            Amqp::acknowledge($message, $args);

            if (!$do_continue) return;

        }, $args);

        return TRUE;

    }
}
