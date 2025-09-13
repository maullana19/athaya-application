<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LogActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('keyword')) {
            $query->where('action', 'like', '%' . $request->keyword . '%')
                ->orWhere('ip_address', 'like', '%' . $request->keyword . '%');
        }

        $logs = $query->paginate(10)->withQueryString();

        return view('administrator.log.show', compact('logs'));
    }

    public function destroyAll()
    {
        try {
            // Hitung jumlah data sebelum dihapus
            $totalLogs = ActivityLog::count();

            // Menggunakan delete() alih-alih truncate() untuk memanfaatkan cascade
            ActivityLog::query()->delete();

            // Reset auto increment jika diperlukan
            DB::statement('ALTER TABLE activity_logs AUTO_INCREMENT = 1');

            // Log aktivitas
            ActivityLog::log(
                'DATA LOGS',
                "Admin menghapus semua Data Log : ($totalLogs activityLogs)"
            );

            return redirect()->back()->with('success', "Berhasil menghapus $totalLogs");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
