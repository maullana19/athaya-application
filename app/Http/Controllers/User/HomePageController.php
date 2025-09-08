<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Bill;
use App\Models\ManualPayment;

class HomePageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $students = $user->students;


        // Ambil semua manual payment dari bills milik user
        $manualPayments = ManualPayment::whereHas('bill.student', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with(['bill.service', 'bill.student', 'verifiedBy'])->get();

        // Get bills through students
        $bills = Bill::whereHas('student', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with(['student', 'service', 'manualPayments'])->get();

        // Hanya cicilan milik user
        $anyInstallments = $bills->where('status', 'installment');

        $totalBills = $bills->sum('amount');

        $registeredStudents = Auth::user()->students ?? collect();

        $studentsWithBills = $bills->pluck('student_id')->unique();

        $studentsWaitingForBills = $registeredStudents->whereNotIn('id', $studentsWithBills);


        return view('user.home-page', compact(
            'students',
            'bills',
            'totalBills',
            'anyInstallments',
            'manualPayments',
            'registeredStudents',
            'studentsWithBills',
            'studentsWaitingForBills',
        ));
    }
}
