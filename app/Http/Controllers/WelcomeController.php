<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bill;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function searchAjax(Request $request)
    {
        $nisn = $request->query('nisn');

        if (empty($nisn)) {
            return response()->json([]);
        }

        $bills = Bill::with(['student', 'service'])
            ->whereHas('student', function ($query) use ($nisn) {
                $query->where('nisn', $nisn);
            })
            ->whereIn('status', ['unpaid', 'installment'])
            ->where('end_date', '>=', now())
            ->orderBy('end_date', 'asc')
            ->get();

        return response()->json($bills);
    }
}
