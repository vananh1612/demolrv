<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;

class GoogleMeetService
{
    public function getClient()
    {
        $client = new Client();

        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

        $client->addScope(Calendar::CALENDAR);

        return $client;
    }

   public function createMeet($token)
{
    $client = $this->getClient();
    $client->setAccessToken($token);

    $service = new Calendar($client);

    $event = new Event([
        'summary' => 'Demo Google Meet LMS',
        'start' => [
            'dateTime' => now()->toIso8601String(),
            'timeZone' => 'Asia/Ho_Chi_Minh',
        ],
        'end' => [
            'dateTime' => now()->addMinutes(30)->toIso8601String(),
            'timeZone' => 'Asia/Ho_Chi_Minh',
        ],
        'conferenceData' => [
            'createRequest' => [
                'requestId' => uniqid(),
                'conferenceSolutionKey' => [
                    'type' => 'hangoutsMeet'
                ],
                'config' => [        
                    'accessType' => 'OPEN'
                ]
            ]
        ]
    ]);

    $event = $service->events->insert(
        'primary',
        $event,
        ['conferenceDataVersion' => 1]
    );

    return $event->getHangoutLink();
}
}