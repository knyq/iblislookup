<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schedule;

Schedule::call(fn () => fetchExperiments())->name('experiments:fetch')->everyFifteenMinutes()->onOneServer();
Schedule::command('sitemap:generate')->daily();
Schedule::command('sitemap:generate')->everyMinute()->skip(fn () => File::exists(public_path('sitemap.xml')));
