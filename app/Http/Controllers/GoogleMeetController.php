<?php

namespace App\Http\Controllers;

use App\Services\GoogleMeetService;
use Illuminate\Http\Request;

class GoogleMeetController extends Controller
{
    public function googleLogin(GoogleMeetService $service)
    {
        $client = $service->getClient();

        return redirect($client->createAuthUrl());
    }

    public function googleCallback(Request $request, GoogleMeetService $service)
    {
        $client = $service->getClient();

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        $link = $service->createMeetAndAddToCalendar($token);

        return view('gg-meet-result', [
            'link' => $link
        ]);
    }
}