<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LogActivities extends Controller
{

    public function index()
    {
        $dataLogs = ActivityLog::all();

        return view('administrator.log.index', compact('dataLogs'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }

    public function destroyAll()
    {
        ActivityLog::query()->delete();

        return redirect()->back()->with('toast', [
            'variant' => 'success',
            'title' => 'Sukses',
            'message' => 'Semua data log sistem berhasil dihapus!',
        ]);
    }
}
