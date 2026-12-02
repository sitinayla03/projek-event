<?php

use Illuminate\Support\Facades\Schedule;

// Sinkron status event + kirim pengingat H-1
Schedule::command('events:process')->everyTenMinutes();
