<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\ManualPayment;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPaymentManual = ManualPayment::sum('amount');
        $totalBills = Bill::sum('amount');
        $totalStudent = Student::count();

        return view('administrator.dashboard.index', compact('totalPaymentManual', 'totalStudent', 'totalBills',));
    }
}
