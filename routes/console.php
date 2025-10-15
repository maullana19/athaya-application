<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Carbon;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// FOR NOTIFICATION
Schedule::command('notifications:clean-read')->monthly();

Artisan::command('notifications:clean-read', function () {
    $deleted = DB::table('notifications')
        ->whereNotNull('read_at')
        ->delete();

    $this->info("Berhasil hapus {$deleted} notifikasi yang sudah dibaca.");
});


// FOR LOGS
Artisan::command('logs:clear', function () {
    $count = ActivityLog::where('created_at', '<', Carbon::now()->subDays(3))->delete();
    $this->info("Berhasil menghapus {$count} log yang lebih dari 3 hari.");
});

Schedule::command('logs:clear');
