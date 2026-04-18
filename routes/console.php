<?php


Schedule::command('auth:clear-resets')->daily();
Schedule::command('app:generate-recurring-tasks')
    ->everyMinute()
    ->runInBackground()
    ->appendOutputTo(storage_path('logs/recurring-tasks.log'));
Schedule::command('app:archive-expeired-recurring-tasks')->daily();