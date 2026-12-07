<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class HealthController extends Controller
{
    /**
     * Lightweight health check endpoint for Render & UptimeRobot.
     */
    public function __invoke(): Response
    {
        return response('OK', 200);
    }
}
