<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Bill;
use App\Models\ManualPayment;
use App\Models\Post;
use App\Models\Student;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class HomePageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $students = $user->students ?? collect();

        // Siswa Yang terdaftar
        $registeredStudents = $students;

        // Ambil semua manual payment dari bills milik user
        $manualPayments = ManualPayment::with('bill.services')
            ->whereHas('bill.student', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->latest()
            ->take(6)
            ->get();


        // Mengambil data tagihan.
        $billsUnpaid = Bill::with(['services', 'student'])
            ->whereIn('status', ['unpaid', 'installment'])
            ->whereHas('student', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->take(3)
            ->get();


        // Mengambil data tagihan yang sudah lunas
        $billsPaid = Bill::with(['services', 'student'])
            ->where('status', 'paid')
            ->whereHas('student', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->latest()
            ->get();

        // Mengambil data pembayaran berdasarkan tanggal
        $groupedPaymentByDates = $manualPayments
            ->sortByDesc('transfer_date')
            ->groupBy(fn($p) => Carbon::parse($p->transfer_date)->format('d-m-Y'));


        // Content informasi / Artikel
        $contentPost = Post::latest()->take(5)->get();

        $notifications = Auth::user()->notifications()->latest()->paginate(10);


        return view('user.home-page', compact(
            'students',
            'billsUnpaid',
            'billsPaid',
            'manualPayments',
            'registeredStudents',
            'contentPost',
            'notifications',
            'groupedPaymentByDates',
        ));
    }
}
