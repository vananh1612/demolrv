<?php

namespace App\Http\Controllers;

use App\Services\ZoomService;

class ZoomController extends Controller
{
   public function create(ZoomService $zoomService)
{
    $meeting = $zoomService->createMeeting();
   return view('zoom-result', [
    'join_url' => $meeting['join_url'] ?? null,
    'error' => $meeting
]);
}
}