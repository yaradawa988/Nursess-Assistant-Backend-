<?php

namespace App\Broadcasting;
use App\Models\Patient;
use App\Models\Nurse;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Notifications\Notification;
use App\Services\FCMService;
use GuzzleHttp\Client;
class FcmChannel
{

    protected $client;
    /**
     * Create a new channel instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * Authenticate the user's access to the channel.
     *
     * @param  \App\Models\User  $user
     * @return array|bool
     */
    public function join(User $user)
    {
        //
    }
    public function send($notifiable, Notification $notification)
    {
        if (! $notifiable->fcm_token) {
            return;
        }

        $message = $notification->toFcm($notifiable);

        FCMService::sendNotification(
            $notifiable->fcm_token,
            $message['title'],
            $message['body']
        );
    }


    
}
