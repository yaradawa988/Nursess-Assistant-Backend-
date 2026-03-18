<?php

namespace App\Services;

use Google\Client as GoogleClient;
use GuzzleHttp\Client as GuzzleHttpClient;

class FCM
{
    protected static function getClient()
    {
        $credentialsPath = storage_path('app/firebase/nurse-assistant-14629-firebase-adminsdk-fbsvc-b6232f0432.json');

        $client = new GoogleClient();
        $client->setAuthConfig($credentialsPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');

        return $client;
    }

    public static function sendNotification($fcmToken, $title, $body, $type)
    {
        try {
            $client = self::getClient();
            $accessToken = $client->fetchAccessTokenWithAssertion()['access_token'];

            $fcmProjectId = 'nurse-assistant-14629'; 

            $url = "https://fcm.googleapis.com/v1/projects/{$fcmProjectId}/messages:send";

            $headers = [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ];

            $data = [
                'message' => [
                    'token' => $fcmToken,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                    'data' => [
                        'type' => $type, 
                    ],
                ],
            ];

            $httpClient = new GuzzleHttpClient();
            $response = $httpClient->post($url, [
                'headers' => $headers,
                'json' => $data,
            ]);

            return json_decode($response->getBody()->getContents(), true);

        } catch (\Exception $e) {
            
            return [
                'error' => $e->getMessage()
            ];
        }
    }
}