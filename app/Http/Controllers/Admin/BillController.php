<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Service;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Validated;
use App\Helpers\ActivityLogger;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    public function index(Request $request)
    {

        $dataStudent = Student::all();
        $dataService = Service::where('is_active', 'active')->get();

        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        // Query Bills
        $dataBills = Bill::with(['student', 'service'])
            ->when($search, function ($query, $search) {
                $query->whereHas('student', fn($q) => $q->where('name_student', 'like', "%{$search}%"))
                    ->orWhereHas('service', fn($q) => $q->where('name_service', 'like', "%{$search}%"))
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            })->orderBy('start_date', 'desc')->paginate($perPage)->appends(['search' => $search]);


        return view('administrator.bill.show', [
            'dataStudent' => $dataStudent,
            'dataBills' => $dataBills,
            'dataService' => $dataService,
            'search' => $search,
        ]);
    }

    public function store(Request $request)
    {
        [$start, $end] = explode(' - ', $request->date_range);

        $startDate = \Carbon\Carbon::parse(trim($start))->format('Y-m-d');

        $endDate   = \Carbon\Carbon::parse(trim($end))->format('Y-m-d');


        $request->validate([
            'student_id' => 'required|string',
            'service_id' => 'required|string',
            'amount' => 'required|numeric',
            'date_range' => 'required|string',
        ]);

        $amount = $request->amount;

        Bill::create([
            'student_id' => $request->student_id,
            'service_id' => $request->service_id,
            'amount' => $amount,
            'paid_amount' => 0,
            'remaining_amount' => $amount,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => 'unpaid',
        ]);

        ActivityLogger::log('Tagihan', 'User Membuat Tagihan');

        return redirect()->route('admin.bill.show')->with('success', 'Tagihan Berhasil Ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required|string',
            'service_id' => 'required|string',
            'amount' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'status' => 'required|string',

        ]);

        $billing = Bill::findOrFail($id);

        $billing->update([
            'student_id' => $request->student_id,
            'service_id' => $request->service_id,
            'amount' => $request->amount,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.bill.show')->with('success', 'Tagihan berhasil diupdate!');
    }

    public function updateStatus(Request $request, Bill $bill)
    {
        $request->validate([
            'status' => 'required|in:unpaid,installment,paid',
            'paid_amount' => 'nullable|numeric|min:0'
        ]);

        $currentPaid = $bill->paid_amount ?? 0;
        $lastPayment = $bill->manualPayments()->orderByDesc('updated_at')->first();

        if ($request->status === 'installment' && $request->filled('paid_amount')) {
            $newPaid = $currentPaid + $request->paid_amount;
            $remaining = $bill->amount - $newPaid;

            $bill->update([
                'status' => $remaining <= 0 ? 'paid' : 'installment',
                'paid_amount' => $newPaid,
                'remaining_amount' => max($remaining, 0),
            ]);

            if ($lastPayment) {
                $lastPayment->update([
                    'status' => 'verified', // ✅ Gunakan 'verified' bukan 'paid'
                    'verified_by' => Auth::user()->id,
                ]);
            }
        } else {
            $bill->update([
                'status' => $request->status,
                'paid_amount' => $request->status === 'paid' ? $bill->amount : $currentPaid,
                'remaining_amount' => $request->status === 'paid' ? 0 : $bill->remaining_amount,
            ]);

            if ($lastPayment) {
                $paymentStatus = match ($request->status) {
                    'paid' => 'verified',    // ✅ Lunas = verified
                    'unpaid' => 'pending',   // ✅ Belum bayar = pending
                    default => 'pending'
                };

                $lastPayment->update([
                    'status' => $paymentStatus,
                    'verified_by' => $request->status === 'paid' ? Auth::user()->id : null
                ]);
            }
        }

        ActivityLogger::log(
            'Tagihan',
            "Admin mengubah status tagihan menjadi {$bill->status}"
        );

        return back()->with('success', 'Status tagihan berhasil diperbarui.');
    }



    public function destroy($id)
    {
        $billing = Bill::findOrFail($id);

        $billing->delete();

        return redirect()->route('admin.bill.show')->with('success', 'Tagihan berhasil dihapus.');
    }
}
