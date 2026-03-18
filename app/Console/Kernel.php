<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Notification;
use App\Models\Reminder;
use App\Notifications\MedicationReminderNotification;
use Illuminate\Support\Facades\Http;
class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            $reminders = Reminder::where('reminder_time', '<=', now())
                ->where('completed', false)
                ->where('notified', false) 
                ->get();

            foreach ($reminders as $reminder) {
                \Log::info('Processing Reminder ID: ' . $reminder->id . ' medication_name: ' . $reminder->medication_name);

                try {
                    $reminder->patient->notify(new MedicationReminderNotification($reminder->medication_name));
                    $reminder->notified = true;
                    $reminder->completed = true;
                    $reminder->save();
                    \Log::info('Updated Reminder ID: ' . $reminder->id . ' completed: ' . $reminder->completed);
                } catch (\Exception $e) {
                    \Log::error('Error processing Reminder ID: ' . $reminder->id . ' - ' . $e->getMessage());
                }
            }
        })->everyMinute();
    }
    
    
    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
