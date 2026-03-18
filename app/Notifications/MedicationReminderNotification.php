<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Services\FCMService;
use App\Broadcasting\FcmChannel;
class MedicationReminderNotification extends Notification
{
    use Queueable;

    protected $medicationName;
    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($medicationName)
    {
        $this->medicationName = $medicationName;
    }


    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return [ 'database', 'fcm'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
        ->greeting('Hello!')
        ->line("It's time to take your medication: {$this->medicationName}.")
        ->action('View Reminders', url('/reminders'))
        ->line('Thank you for using our application!')
        ->from('sender@example.com');
}

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            'message' => "It's time to take your medication: {$this->medicationName}.",
        ];
    }
    public function toFcm($notifiable)
{
    return [
        'title' => 'تذكير الأدوية',
        'body'  => "لقد حان الوقت لتناول الدواء الخاص بك: {$this->medicationName}.",
    ];
}

    public function sendFcm($notifiable)
    {
        if ($notifiable->fcm_token) {
            FCMService::sendNotification(
                $notifiable->fcm_token,
                'Medication Reminder',
                "It's time to take your medication: {$this->medicationName}."
            );
        }
    }
}
