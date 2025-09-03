<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Carbon;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('logs:clear', function () {
    $count = ActivityLog::where('created_at', '<', Carbon::now()->subDays(3))->delete();
    $this->info("Berhasil menghapus {$count} log yang lebih dari 3 hari.");
});

Schedule::command('logs:clear');
