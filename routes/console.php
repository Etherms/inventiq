<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('inventory:capture-snapshot')
    ->dailyAt('23:55')
    ->withoutOverlapping();