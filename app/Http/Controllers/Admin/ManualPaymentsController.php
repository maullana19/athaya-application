<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManualPayment;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Service;
use App\Notifications\PaymentRejectNotification;
use App\Notifications\PaymentReceivedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ManualPaymentsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dataManualPayments = ManualPayment::with(['bill.student', 'bill.services'])->latest()->take(10)->get();

        return view('administrator.payment.index', compact('dataManualPayments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManualPayment $manual_payment)
    {
        try {
            $manual_payment->delete();

            return redirect()->back()->with('success', 'Layanan berhasil dihapus');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Gagal menghapus layanan');
        }
    }

    // Validation Function
    public function verify($id)
    {
        $payment = ManualPayment::with('bill')->findOrFail($id);

        // ✅ Hapus file bukti transfer jika ada
        if ($payment->proof && Storage::disk('public')->exists($payment->proof)) {
            Storage::disk('public')->delete($payment->proof);
            $payment->proof = null; // Kosongkan kolom agar tidak referensi file yang sudah dihapus
        }

        $payment->status = 'verified';
        $payment->verified_by = Auth::id();
        $payment->save();

        // Recalculate tagihan
        if ($payment->bill) {
            $payment->bill->recalculatePaymentStatus();
        }

        // Kirim notifikasi
        if ($payment->bill && $payment->bill->student && $payment->bill->student->user) {
            $payment->bill->student->user->notify(new PaymentReceivedNotification($payment->bill, $payment));
        }

        return back()->with('toast', [
            'variant' => 'success',
            'title' => 'Sukses',
            'message' => 'Pembayaran berhasil diverifikasi!',
        ]);
    }



    public function reject($id)
    {
        $payment = ManualPayment::with('bill')->findOrFail($id);

        // ✅ Hapus file bukti transfer jika ada
        if ($payment->proof && Storage::disk('public')->exists($payment->proof)) {
            Storage::disk('public')->delete($payment->proof);
            $payment->proof = null; // Kosongkan kolom agar tidak referensi file yang sudah dihapus
        }

        $payment->status = 'rejected';
        $payment->verified_by = Auth::id();
        $payment->save();

        // Recalculate tagihan
        if ($payment->bill) {
            $payment->bill->recalculatePaymentStatus();
        }

        // Kirim notifikasi
        if ($payment->bill && $payment->bill->user) {
            $payment->bill->user->notify(new PaymentRejectNotification($payment));
        }

        return back()->with('toast', [
            'variant' => 'danger',
            'title' => 'Ditolak',
            'message' => 'Pembayaran ini ditolak!',
        ]);
    }

    public function exportExcel()
    {
        return Excel::download(new ManualPayment, 'Data-pembayaran-masuk-athaya.xlsx');
    }
}
