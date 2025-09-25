<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        // 6 meses antes: solo lunes 9am
        $schedule->command('notificar:renovaciones')->weeklyOn(1, '09:00');
        
        // 3 meses antes: lunes y miércoles 9am  
        $schedule->command('notificar:renovaciones')->weeklyOn(3, '09:00');
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}
