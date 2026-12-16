<?php

use App\Providers\AppServiceProvider;
use App\Providers\FortifyServiceProvider;
use Matth\EventStack\Bridge\PhoneTrack\PhoneTrackProvider;

return [
    AppServiceProvider::class,
    FortifyServiceProvider::class,
    \Matth\EventStack\Bridge\PhoneTrack\PhoneTrackProvider::class
];
