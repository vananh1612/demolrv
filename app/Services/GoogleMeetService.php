<?php

namespace App\Services;

use Google\Client;
use Google\Service\Calendar;
use Google\Service\Calendar\Event;
use Google\Service\Meet;
use Google\Service\Meet\Space;

class GoogleMeetService
{
    public function getClient()
    {
        $client = new Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

       
        $client->addScope(Calendar::CALENDAR);
        $client->addScope(Meet::MEETINGS_SPACE_CREATED);

        return $client;
    }

    public function createMeetAndAddToCalendar($token)
    {
        $client = $this->getClient();
        $client->setAccessToken($token);

       
        $meetService = new Meet($client);
        $space = new Space([
            'config' => [
                'accessType' => 'OPEN',
                'entryPointAccess' => 'ALL'
            ]
        ]);
        
        $meetSpace = $meetService->spaces->create($space);
        $meetLink = $meetSpace->meetingUri; 

       
        $calendarService = new Calendar($client);
        $event = new Event([
            'summary' => 'Lớp học trực tuyến LMS',
            'description' => "Link tham gia trực tiếp (Không cần duyệt): $meetLink",
            'start' => [
                'dateTime' => now()->toIso8601String(),
                'timeZone' => 'Asia/Ho_Chi_Minh',
            ],
            'end' => [
                'dateTime' => now()->addMinutes(60)->toIso8601String(),
                'timeZone' => 'Asia/Ho_Chi_Minh',
            ],
            'location' => $meetLink, 
        ]);

        $calendarService->events->insert('primary', $event);

        return $meetLink;
    }
}