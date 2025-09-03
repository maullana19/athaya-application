<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {

        $totalBills = Bill::sum('amount');
        $totalStudent = Student::count();

        return view('administrator.dashboard', compact('totalStudent', 'totalBills',));
    }
}
