<?php

return [

    'use' => 'production',

    'properties' => [

        'production' => [
            'host'     => env("RABBITMQ_HOST"),
            'port'     => env("RABBITMQ_PORT"),
            'username' => env("RABBITMQ_USER"),
            'password' => env("RABBITMQ_PASSWORD"),
            'vhost'    => env("RABBITMQ_HOST"),
            'queue'    => env('RABBIMT_QUEUE', 'queue-not-specified'),

            'use_tls'         => FALSE,
            'connect_options' => [],
            'connect_context' => NULL, // (optional) Stream context for TLS connections https://www.php.net/manual/en/context.ssl.php

            /*
            |--------------------------------------------------------------------------
            | An example configuration to connect with TLS, using a custom set of context rules
            |--------------------------------------------------------------------------
            |
            |    'host'                  => 'localhost',
            |    'port'                  =>  5671,
            |    'username'              => '',
            |    'password'              => '',
            |    'vhost'                 => '/',
            |    'use_tls'               => true,
            |    'connect_options'       => [],
            |    'connect_context'       => stream_context_create([
            |        'ssl' => [
            |            'verify_peer' => true,
            |            'verify_peer_name' => true,
            |            'allow_self_signed' => false,
            |        ],
            |    ]),
            */

            'register_pcntl_heartbeat_sender' => FALSE, // Signal based heartbeat sender https://github.com/php-amqplib/php-amqplib/pull/815

            'exchange'             => 'amq.topic',
            'exchange_type'        => 'topic',
            'exchange_passive'     => FALSE,
            'exchange_durable'     => TRUE,
            'exchange_auto_delete' => FALSE,
            'exchange_internal'    => FALSE,
            'exchange_nowait'      => FALSE,
            'exchange_properties'  => [],

            'queue_force_declare'        => FALSE,
            'queue_passive'              => FALSE,
            'queue_durable'              => TRUE,          // only change when not using quorum queues
            'queue_exclusive'            => FALSE,
            'queue_auto_delete'          => FALSE,         // only change when not using quorum queues
            'queue_nowait'               => FALSE,
            'queue_properties'           => [
                'x-ha-policy'  => ['S', 'all'],
                'x-queue-type' => ['S', 'quorum'],
// 'x-dead-letter-exchange' => ['S', 'amq.topic-dlx'], // if provided an exchange and queue (queue_name-dlx) will be automatically declared
// 'x-delivery-limit' => ['I', 5],                     // the delivery limit will be set on the relevant queue but not the DLX queue itself
            ],
            'queue_acknowledge_is_final' => TRUE,     // if important work is done inside a consumer after the acknowledge call, this should be false
            'queue_reject_is_final'      => TRUE,     // if important work is done inside a consumer after the reject call, this should be false

            'consumer_tag'              => '',
            'consumer_no_local'         => FALSE,
            'consumer_no_ack'           => FALSE,
            'consumer_exclusive'        => FALSE,
            'consumer_nowait'           => FALSE,
            'timeout'                   => 0,        // seconds
            'persistent'                => FALSE,
            'persistent_restart_period' => 0,        // seconds
            'request_accepted_timeout'  => 0.5,      // seconds in decimal accepted
            'request_handled_timeout'   => 5,        // seconds in decimal accepted
            'request_must_be_handled'   => FALSE,    // if true, the request must be handled by the consumer even if the requestor is not listening

            'qos'                => TRUE,
            'qos_prefetch_size'  => 0,
            'qos_prefetch_count' => 1,
            'qos_a_global'       => FALSE,

            /*
            |--------------------------------------------------------------------------
            | An example binding set up when declaring exchange and queues
            |--------------------------------------------------------------------------
            |'bindings' => [
            |    [
            |        'queue'    => 'example',
            |        'routing'  => 'example.route.key',
            |    ],
            |],
            */
        ],

    ],

];
