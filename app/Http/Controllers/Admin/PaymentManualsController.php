<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ManualPaymentExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ManualPayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use App\Helpers\ActivityLogger;

class PaymentManualsController extends Controller
{
    public function index()
    {
        $payments = ManualPayment::with(['bill.student', 'bill.service'])->latest()->get();
        return view('administrator.payment.index', compact('payments'));
    }

    public function updateStatus(Request $request, ManualPayment $manualPayment)
    {

        $request->validate([
            'status' => 'required|in:verified,rejected',
        ]);

        $manualPayment->update([
            'status' => $request->status,
            'verified_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $payment = ManualPayment::findOrFail($id);

        // Hapus file bukti transfer kalau ada
        if ($payment->proof && Storage::exists($payment->proof)) {
            Storage::delete($payment->proof);
        }

        // Hapus data dari database
        $payment->delete();

        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }

    public function destroyAll()
    {
        try {
            // Hitung jumlah data sebelum dihapus
            $totalPayments = ManualPayment::count();

            ManualPayment::query()->delete();

            // Reset auto increment jika diperlukan
            DB::statement('ALTER TABLE manual_payments AUTO_INCREMENT = 1');

            // Log aktivitas
            ActivityLogger::log(
                'DATA PEMBAYARAN',
                "Admin menghapus semua pembayaran ($totalPayments payments)"
            );

            return redirect()->back()->with('success', "Berhasil menghapus $totalPayments pembayaran.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    // EXPORT TO EXCEL
    public function exportExcel()
    {
        return Excel::download(new ManualPaymentExport, 'data-pembayaran-masuk-paud-athaya.xlsx');
    }
}
