<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ZoomService
{
    public function getAccessToken()
    {
        $clientId = config('services.zoom.client_id');
        $clientSecret = config('services.zoom.client_secret');
        $accountId = config('services.zoom.account_id');

        $response = $response = Http::withoutVerifying()
            ->asForm()
            ->withHeaders([
                'Authorization' => 'Basic ' . base64_encode("$clientId:$clientSecret"),
            ])
            ->post('https://zoom.us/oauth/token', [
                'grant_type' => 'account_credentials',
                'account_id' => $accountId,
            ]);

        return $response->json()['access_token'] ?? null;
    }

    public function createMeeting()
    {
        $token = $this->getAccessToken();

        if (!$token) {
            return ['error' => 'Không lấy được token'];
        }

        $response = $response = Http::withoutVerifying()
            ->withToken($token)
            ->post(
                'https://api.zoom.us/v2/users/me/meetings',
                [
                    "topic" => "Zoom Meeting LMS",
                    "type" => 2,
                    "start_time" => now()->addMinutes(5)->toIso8601String(),
                    "duration" => 30,
                    "timezone" => "Asia/Ho_Chi_Minh",
                ]
            );

        return $response->json();
    }
}
