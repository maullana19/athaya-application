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
        $codeStudent = $request->query('code_student');

        if (empty($codeStudent)) {
            return response()->json([]);
        }

        $bills = Bill::with(['student', 'service'])
            ->whereHas('student', function ($query) use ($codeStudent) {
                $query->where('code_student', $codeStudent);
            })
            ->whereIn('status', ['unpaid', 'installment'])
            ->where('end_date', '>=', now())
            ->orderBy('end_date', 'asc')
            ->get();

        return response()->json($bills);
    }
}
