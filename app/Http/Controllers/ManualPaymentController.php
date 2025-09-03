<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManualPayment;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Bill;
use App\Models\BankAccount;
use App\Events\ManualPaymentCreated;
use App\Notifications\PaymentReceived;

class ManualPaymentController extends Controller
{
    public function form($billId)
    {
        $bill = Bill::with('student')->findOrFail($billId);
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
            'proof' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Cek apakah ada pembayaran yang masih pending untuk bill ini
        $existingPayment = ManualPayment::where('bill_id', $request->bill_id)->where('status', 'pending')->first();

        if ($existingPayment) {
            return back()->with('error', 'Bukti pembayaran sudah dikirim. Mohon tunggu verifikasi admin.');
        }

        $proofPath = null;
        if ($request->hasFile('proof')) {
            $proofPath = $request->file('proof')->store('manual_proofs', 'public');
        }

        $payment = ManualPayment::create([
            'bill_id' => $request->bill_id,
            'amount' => $request->amount,
            'transfer_date' => $request->transfer_date,
            'proof' => $proofPath,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil dikirim. Tunggu validasi admin.');
    }
}
