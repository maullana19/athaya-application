<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Support\Facades\Auth;
use App\Models\Bill;
use App\Models\ManualPayment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;


class DashboardsController extends Controller
{
    public function index()
    {

        // Total nominal tagihan
        $billsTotal = Bill::sum('amount');

        // Tagihan Aktif / belum lunas
        $billsActive = Bill::whereIn('status', ['unpaid', 'installment'])->count();

        // Total Tagihan yang sudah diverified
        $verifiedPaymentAmount = ManualPayment::where('status', 'verified')->sum('amount');

        // Total Siswa
        $studentTotal = Student::where('status', 'active')->count('status');

        // Total Users
        $userTotal = User::count();

        // Total Bank
        $bankTotal = BankAccount::count();

        // Fetch notifications from the database to avoid calling notifications() on User model
        $notifications = DatabaseNotification::where('notifiable_id', Auth::id())
            ->where('notifiable_type', User::class)
            ->latest()
            ->get();


        return view('administrator.dashboard.index', compact(
            'studentTotal',
            'userTotal',
            'bankTotal',
            'billsTotal',
            'billsActive',
            'verifiedPaymentAmount',
            'notifications',
        ));
    }
}
