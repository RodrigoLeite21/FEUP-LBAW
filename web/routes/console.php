<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Campaign;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Campaign::where('deadline', '<', now())
        ->where('status', 'active')
        ->chunk(100, function ($campaigns) {
            foreach ($campaigns as $campaign) {
                $status = $campaign->raised_amount >= $campaign->goal_amount
                    ? 'completed'
                    : 'canceled';
                $campaign->update(['status' => $status]);
            }
        });
})->everyMinute();
