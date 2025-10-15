<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bill;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        $billsUnpaid = Bill::with(['services', 'student'])
            ->whereIn('status', ['unpaid', 'installment'])
            ->whereHas('student', fn($q) => $q->where('user_id', $user->id))
            ->latest()
            ->get()
            ->groupBy(function ($bill) {
                return $bill->created_at->translatedFormat('d F Y');
            });

        return view('user.bills.show', compact('billsUnpaid'));
    }
}
