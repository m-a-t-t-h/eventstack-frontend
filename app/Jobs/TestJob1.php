<?php

namespace App\Jobs;

use App\Services\RabbitMQ\Stream;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class TestJob1 implements ShouldQueue
{
    use Queueable;

    public string $guid;

    /**
     * Create a new job instance.
     */
    public function __construct(string $guid)
    {
        \Log::debug(__METHOD__);
        $this->guid = $guid;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        \Log::debug(__METHOD__);

        $stream = new Stream("s-eventstack-logs");

        \Log::debug("Listening for completion message");
        //$stream->listen(function ($body, $headers) {
        //    \Log::debug("---- " . $body);
        //});
    }
}
