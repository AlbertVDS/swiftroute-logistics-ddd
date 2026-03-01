<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Calculate route distances every 10 minutes
        $schedule->command('route:calculate-distances')
            ->everyTenMinutes()
            ->withoutOverlapping()
            ->onFailure(function () {
                // Log failure or send notification
                \Log::error('Route distance calculation failed');
            })
            ->onSuccess(function () {
                \Log::info('Route distance calculation completed successfully');
            });
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
