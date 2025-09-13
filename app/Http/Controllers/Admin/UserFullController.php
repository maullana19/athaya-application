<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UserExport;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UserFullController extends Controller
{
    public function index(Request $request)
    {

        $search = $request->input('search');

        $dataUsers = User::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        })->paginate(10)->withQueryString();

        return view('administrator.user.index', compact('dataUsers', 'search'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->back()->with('success', 'Data user berhasil dihapus');
    }

    public function exportExcel()
    {
        return Excel::download(new UserExport, 'data-user-all-paud-athaya.xlsx');
    }
}
