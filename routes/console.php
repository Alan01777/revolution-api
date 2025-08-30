<?php

use App\Console\Commands\GenerateMessages;
use App\Console\Commands\ProcessQueuedMessages;
use App\Console\Commands\SendMessages;
use App\Console\Commands\SetupOpenRouterConnection;
use App\Console\Commands\UpdateInstanceLimits;
use App\Console\Commands\ListInstanceCommunications;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Schedule::command('evo:schedule-sends --history=5')->everyMinute()->withoutOverlapping();