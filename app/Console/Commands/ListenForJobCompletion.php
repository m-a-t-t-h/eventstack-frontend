<?php

namespace App\Console\Commands;

use Illuminate\Support\Str;
use App\Models\JobsInFlight;
use Matth\EventStack\Common\Services\UsesRabbitMq;
use App\Events\JobCompletedEvent;
use App\Events\EventstackLogMessageEvent;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * Listen for job completion events from the s-eventstack-logs stream and raise events to post websocket messages to the client
 *
 */
class ListenForJobCompletion extends Command
{
    use UsesRabbitMq;
    protected $signature = "app:listen-for-job-completion";
    protected $description = "Listen for job completion events";

    public function handle()
    {
        $this->listenForStreamEvent("s-eventstack-logs", "next", function(string $payload, array $headers) {

            // ---- @todo Move this outta here
            //
            event(new EventstackLogMessageEvent($payload));

            if (array_key_exists("guid", $headers)) {
                $guid = $headers["guid"];

                // ---- Get the current jobs-in-flight list
                //
                $waiting = JobsInFlight::whereNull("completed_at")->get();

                foreach($waiting as $job) {
                    if ($job->guid === $guid) {

                        if (Str::contains($payload, "Completion state:")) {

                            $msg = $job->summary . " has ";

                            // ---- Mark this job as completed with an appropriate success/failure code
                            //
                            if (Str::contains($payload, "SUCCESS")) {
                                $job->completion_status = 0;
                                $msg .= "completed successfully";
                            }
                            else if (Str::contains($payload, "FAILURE")) {
                                $job->completion_status = -1;
                                $msg .= "failed";
                            }
                            else if (Str::contains($payload, "NOOP")) {
                                $job->completion_status = -2;
                                $msg .= "completed without change";
                            }

                            $job->completed_at = date("Y-m-d H:i:s");
                            $job->completion_message = $payload;
                            $job->save();

                            event(new JobCompletedEvent($msg, $job->completion_status));
                        }
                    }
                }
            }
        });
    }
}
