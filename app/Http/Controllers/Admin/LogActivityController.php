<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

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
}
