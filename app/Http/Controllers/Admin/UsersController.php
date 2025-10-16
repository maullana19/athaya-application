<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;

class UsersController extends Controller
{

    public function index()
    {
        $dataUsers = User::all();

        return view('administrator.user.index', compact('dataUsers',));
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


    public function destroy(User $user)
    {
        try {
            $user->delete();

            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data user ini berhasil dihapus!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Data user gagal terhapus!',
            ]);
        }
    }

    public function exportExcel()
    {
        return Excel::download(new UserExport, 'Data-User-athaya.xlsx');
    }
}
