<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\ManualPayment;
use App\Models\Bill;
use App\Models\BankAccount;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PaymentSendNotification;

class ManualPaymentController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        $dataPayments = ManualPayment::with('bill')
            ->whereHas('bill.student', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->latest()
            ->get()
            ->groupBy(function ($payment) {
                return $payment->created_at->translatedFormat('d F Y');
            });


        return view('user.payment.show', compact('dataPayments'));
    }


    public function form($billId)
    {
        $bill = Bill::with('student', 'services')->findOrFail($billId);

        if ($bill->status === 'paid') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        $bankAccounts = BankAccount::where('status', 'active')->get();

        $lastPayment = $bill->manualPayments()->latest()->first();


        return view('user.payment.manual.form', compact('bill', 'bankAccounts', 'lastPayment'));
    }

    public function store(Request $request)
    {
        // Cek validasi
        $request->validate([
            'bill_id' => 'required|exists:bills,id',
            'amount' => 'required|numeric|min:1000',
            'transfer_date' => 'required|date',
            'proof' => 'required|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Ambil data tagihan berdasarkan siswa
        $bill = Bill::with('student')->findOrFail($request->bill_id);

        // Ambil data pembayaran dengan status VERIFIED
        $totalPaid = $bill->manualPayments()
            ->where('status', 'verified')
            ->sum('amount');

        // Sisa Tagihan.
        $remainBills = $bill->amount - $totalPaid;

        // 1. Cek status lunas dulu
        if ($bill->status === 'paid') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        // 2. Cek pembayaran pending
        $existingPayment = ManualPayment::where('bill_id', $bill->id)
            ->where('status', 'pending')
            ->first();

        if ($existingPayment) {
            return back()->with('error', 'Bukti pembayaran sudah dikirim. Mohon tunggu verifikasi admin.');
        }

        // 3. Validasi nominal (cek dulu sebelum create)
        if ($request->amount > $remainBills) {
            return back()->with('error', 'Nominal transfer melebihi sisa tagihan. Sisa tagihan saat ini: Rp '
                . number_format($remainBills, 0, ',', '.'));
        }

        // 4. Upload file
        $proofPath = null;
        if ($request->hasFile('proof')) {
            $extension = $request->file('proof')->getClientOriginalExtension();
            $filename = "bill-{$bill->id}-" . time() . ".{$extension}";
            $proofPath = $request->file('proof')->storeAs('manual_proofs', $filename, 'public');
        }

        // 5. Simpan pembayaran
        $payment = ManualPayment::create([
            'bill_id' => $bill->id,
            'amount' => $request->amount,
            'transfer_date' => $request->transfer_date,
            'proof' => $proofPath,
            'status' => 'pending',
        ]);

        $admins = User::where('role', 'administrator')->get();
        Notification::send($admins, new PaymentSendNotification($payment, $bill));

        // 6. Redirect ke riwayat
        return redirect()
            ->route('user.payment.show-history', $payment->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Tunggu validasi admin.');
    }


    public function showHistoryPayment($id)
    {
        $historyPayment = ManualPayment::with(['bill.services'])->findOrFail($id);

        return view('user.payment.history.show', compact('historyPayment'));
    }

    public function invoicePaidBill(Bill $bill)
    {
        $lastPart = substr(strrchr($bill->id, '-'), 1);
        $formattedId = 'BPA-' . strtoupper($lastPart);

        $statusLabel = [
            'unpaid' => 'Belum lunas',
            'paid' => 'Lunas',
            'installment' => 'Menyicil',
        ];

        $pdf = Pdf::loadView('user.payment.invoice.bill', compact('bill'));

        return $pdf->download("Invoice-{$formattedId}.pdf");
    }

    public function invoiceVerifiedPayment(ManualPayment $payment)
    {
        $lastPart = substr(strrchr($payment->id, '-'), 1);
        $formattedId = 'PPA-' . strtoupper($lastPart);

        $statusLabel = [
            'verified' => 'Diterima',
            'rejected' => 'Ditolak',
            'pending' => 'Menunggu Verifikasi',
        ];

        $pdf = Pdf::loadView('user.payment.invoice.payment-received', [
            'payment' => $payment,
            'formattedId' => $formattedId,
            'statusLabel' => $statusLabel,
        ]);

        return $pdf->download("Invoice-{$formattedId}.pdf");
    }
}
