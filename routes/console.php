<?php

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

// Artisan::command('evento:estatus-update', function () {
//     $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote')->everyMinute();

\Illuminate\Support\Facades\Schedule::command( command:'evento:estatus-update')->everyMinute();

//  function schedule(Schedule $schedule)
// {
//      $schedule->command('evento:estatus-update')->everyMinute();
// }