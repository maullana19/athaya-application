<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Bill;
use App\Models\ManualPayment;
use App\Models\Post;

class HomePageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $students = $user->students;


        // Ambil semua manual payment dari bills milik user
        $manualPayments = ManualPayment::whereHas('bill.student', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with(['bill.service', 'bill.student', 'verifiedBy'])->latest()->get()->groupBy(function ($item) {
            // Group berdasarkan tanggal (misal: 07 Sep 2025)
            return $item->created_at->format('d M Y');
        });

        // Get bills through students
        $bills = Bill::whereHas('student', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with(['student', 'service', 'manualPayments'])->get();

        // Hanya cicilan milik user
        $anyInstallments = $bills->where('status', 'installment');

        // Total Tagihan
        $totalBills = $bills->sum('amount');

        // Siswa Yang terdaftar
        $registeredStudents = Auth::user()->students ?? collect();

        // Siswa dengan tagihan
        $studentsWithBills = $bills->pluck('student_id')->unique();

        // Siswa menunggu tagihan
        $studentsWaitingForBills = $registeredStudents->whereNotIn('id', $studentsWithBills);

        // Content informasi / Artikel
        $contentPost = Post::latest()->take(5)->get();


        return view('user.home-page', compact(
            'students',
            'bills',
            'totalBills',
            'anyInstallments',
            'manualPayments',
            'registeredStudents',
            'studentsWithBills',
            'studentsWaitingForBills',
            'contentPost',
        ));
    }
}
