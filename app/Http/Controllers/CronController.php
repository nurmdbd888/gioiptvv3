<?php

namespace App\Http\Controllers;

use App\Services\DailyJobs;
use Illuminate\Http\Request;

class CronController extends Controller
{
    /** For hosts where only a URL cron is possible: /cron/daily?secret=... */
    public function daily(Request $request)
    {
        $secret = (string) config('gio.cron_secret');
        if ($secret === '' || ! hash_equals($secret, (string) $request->query('secret', ''))) {
            abort(403);
        }
        return response()->json(DailyJobs::run());
    }
}
