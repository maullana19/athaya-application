<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Service;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Helpers\ActivityLogger;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BillsExport;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    public function index(Request $request)
    {

        $dataStudent = Student::all();

        $dataService = Service::where('is_active', 'active')->get();

        $search = $request->input('search');

        $perPage = $request->input('per_page', 10);

        $dataBills = Bill::with(['student', 'service'])
            ->when($search, function ($query, $search) {
                $query->whereHas('student', fn($q) => $q->where('name_student', 'like', "%{$search}%"))
                    ->orWhereHas('service', fn($q) => $q->where('name_service', 'like', "%{$search}%"))
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            })->orderBy('start_date', 'desc')->paginate($perPage)->appends(['search' => $search]);


        return view('administrator.bill.index', compact('dataStudent', 'dataBills', 'dataService', 'search'));
    }

    // CREATE BILL STUDENT
    // public function store(Request $request)
    // {
    //     [$start, $end] = explode(' - ', $request->date_range);

    //     $startDate = \Carbon\Carbon::parse(trim($start))->format('Y-m-d');

    //     $endDate   = \Carbon\Carbon::parse(trim($end))->format('Y-m-d');


    //     $request->validate([
    //         'student_id' => 'required|string',
    //         'service_id' => 'required|string',
    //         'amount' => 'required|numeric',
    //         'date_range' => 'required|string',
    //     ]);

    //     $amount = $request->amount;

    //     Bill::create([
    //         'student_id' => $request->student_id,
    //         'service_id' => $request->service_id,
    //         'amount' => $amount,
    //         'paid_amount' => 0,
    //         'remaining_amount' => $amount,
    //         'start_date' => $startDate,
    //         'end_date' => $endDate,
    //         'status' => 'unpaid',
    //     ]);

    //     ActivityLogger::log('Tagihan', 'User Membuat Tagihan');

    //     return redirect()->back()->with('success', 'Tagihan Berhasil Ditambahkan');
    // }

    public function store(Request $request)
    {
        // Parse tanggal
        [$start, $end] = explode(' - ', $request->date_range);
        $startDate = \Carbon\Carbon::parse(trim($start))->format('Y-m-d');
        $endDate = \Carbon\Carbon::parse(trim($end))->format('Y-m-d');

        // Validasi dasar
        $rules = [
            'service_id' => 'required|exists:services,id',
            'amount' => 'required|numeric|min:1',
            'date_range' => 'required|string',
            'all_students' => 'nullable|boolean'
        ];

        // Validasi conditional
        if (!$request->has('all_students')) {
            $rules['student_id'] = 'required|exists:students,id';
        }

        $request->validate($rules);

        try {
            DB::beginTransaction();

            $amount = $request->amount;
            $createdCount = 0;
            $skippedCount = 0;

            if ($request->has('all_students') && $request->all_students) {
                // Untuk semua siswa
                $students = Student::all();

                foreach ($students as $student) {
                    // Cek duplikasi
                    $existing = Bill::where('student_id', $student->id)
                        ->where('service_id', $request->service_id)
                        ->where('start_date', $startDate)
                        ->where('end_date', $endDate)
                        ->exists();

                    if ($existing) {
                        $skippedCount++;
                        continue; // Skip kalau sudah ada
                    }

                    Bill::create([
                        'student_id' => $student->id,
                        'service_id' => $request->service_id,
                        'amount' => $amount,
                        'paid_amount' => 0,
                        'remaining_amount' => $amount,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'status' => 'unpaid',
                    ]);

                    $createdCount++;
                }
            } else {
                // Untuk siswa individual
                // Cek duplikasi
                $existing = Bill::where('student_id', $request->student_id)
                    ->where('service_id', $request->service_id)
                    ->where('start_date', $startDate)
                    ->where('end_date', $endDate)
                    ->exists();

                if ($existing) {
                    return redirect()->back()
                        ->withErrors(['student_id' => 'Tagihan untuk siswa ini pada periode yang sama sudah ada.'])
                        ->withInput();
                }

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

                $createdCount = 1;
            }

            DB::commit();

            // Log aktivitas
            ActivityLogger::log(
                'Tagihan',
                $request->has('all_students')
                    ? "Admin membuat tagihan untuk semua siswa ($createdCount berhasil, $skippedCount duplikat)"
                    : "Admin membuat tagihan untuk 1 siswa"
            );

            // Pesan sukses yang informatif
            $message = $createdCount > 0 ? "Berhasil membuat $createdCount tagihan." : '';
            if ($skippedCount > 0) {
                $message .= " $skippedCount tagihan dilewati karena sudah ada.";
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Gagal membuat tagihan: ' . $e->getMessage())
                ->withInput();
        }
    }


    // UPDATE BILL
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

        return redirect()->back()->with('success', 'Tagihan berhasil diupdate!');
    }

    // UPDATED STATUS BILLS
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
                    'status' => 'verified',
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
                    'paid' => 'verified',
                    'unpaid' => 'pending',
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

    // DELETE DATA
    public function destroy($id)
    {
        $billing = Bill::findOrFail($id);

        $billing->delete();

        return redirect()->back()->with('success', 'Tagihan berhasil dihapus.');
    }

    public function destroyAll()
    {
        try {
            // Hitung jumlah data sebelum dihapus
            $totalBills = Bill::count();
            $totalPayments = \App\Models\ManualPayment::count();

            // Menggunakan delete() alih-alih truncate() untuk memanfaatkan cascade
            \App\Models\ManualPayment::query()->delete();
            Bill::query()->delete();

            // Reset auto increment jika diperlukan
            DB::statement('ALTER TABLE manual_payments AUTO_INCREMENT = 1');
            DB::statement('ALTER TABLE bills AUTO_INCREMENT = 1');

            // Log aktivitas
            ActivityLogger::log(
                'Tagihan',
                "Admin menghapus semua tagihan ($totalBills bills, $totalPayments payments)"
            );

            return redirect()->back()->with('success', "Berhasil menghapus $totalBills tagihan dan $totalPayments pembayaran.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }


    // EXPORT TO EXCEL
    public function exportExcel()
    {
        return Excel::download(new BillsExport, 'data-tagihan-paud-athaya.xlsx');
    }
}
