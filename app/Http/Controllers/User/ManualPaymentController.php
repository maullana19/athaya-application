<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ManualPayment;
use App\Models\Bill;
use App\Models\BankAccount;
use Barryvdh\DomPDF\Facade\Pdf;

class ManualPaymentController extends Controller
{
    public function form($billId)
    {
        $bill = Bill::with('student')->findOrFail($billId);

        if ($bill->status === 'paid') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        $bankAccounts = BankAccount::where('status', 'active')->get();

        $lastPayments = ManualPayment::where('bill_id', $bill->id)->latest()->first();


        return view('user.payment.manual.form', compact('bill', 'bankAccounts', 'lastPayments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bill_id' => 'required|exists:bills,id',
            'amount' => 'required|numeric|min:1000',
            'transfer_date' => 'required|date',
            'proof' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Ambil data tagihan
        $bill = Bill::with('student')->findOrFail($request->bill_id);

        // Cek apakah sudah lunas
        if ($bill->status === 'paid') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        // Cek apakah sudah ada pembayaran pending
        $existingPayment = ManualPayment::where('bill_id', $bill->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPayment) {
            return back()->with('error', 'Bukti pembayaran sudah dikirim. Mohon tunggu verifikasi admin.');
        }

        $proofPath = null;

        if ($request->hasFile('proof')) {
            $extension = $request->file('proof')->getClientOriginalExtension();
            $filename = "bill-{$bill->id}-" . time() . ".{$extension}";
            $proofPath = $request->file('proof')->storeAs('manual_proofs', $filename, 'public');
        }


        $payment = ManualPayment::create([
            'bill_id' => $request->bill_id,
            'amount' => $request->amount,
            'transfer_date' => $request->transfer_date,
            'proof' => $proofPath,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('user.payment.show-history', $payment->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Tunggu validasi admin.');
    }

    public function showHistoryPayment($id)
    {
        $historyPayment = ManualPayment::with(['bill'])->findOrFail($id);

        return view('user.payment.history.show', compact('historyPayment'));
    }

    public function download($id)
    {
        $historyPayment = ManualPayment::with(['bill.student', 'bill.service'])->findOrFail($id);

        $pdf = Pdf::loadView('user.payment.history.pdf.invoice', compact('historyPayment'))->setPaper('a4', 'portrait');

        return $pdf->download("transaksi-paud-athaya-{$historyPayment->id}.pdf");
    }
}
