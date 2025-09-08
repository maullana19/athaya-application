<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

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
}
