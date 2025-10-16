<?php

namespace App\Http\Controllers\Admin;

use App\Exports\BillsExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bill;
use App\Models\Service;
use App\Models\Student;
use App\Notifications\NewBillNotification;
use Maatwebsite\Excel\Facades\Excel;


class BillsController extends Controller
{

    public function index()
    {
        $dataStudents = Student::all();

        $dataBills = Bill::all();

        $services = Service::all();

        return view('administrator.bill.index', compact('dataBills', 'dataStudents', 'services'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $request->validate([
            'students' => 'required|array|min:1',
            'students.*' => 'exists:students,id',
            'service_id' => 'required|array|min:1',
            'service_id.*' => 'exists:services,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|string'
        ]);

        try {
            foreach ($request->students as $studentId) {
                // Hitung total service
                $services = Service::whereIn('id', $request->service_id)->get();
                $total = $services->sum('price');

                // Buat bill untuk siswa ini
                $bill = Bill::create([
                    'student_id' => $studentId,
                    'amount' => $total,
                    'paid_amount' => 0,
                    'remaining_amount' => $total,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'status' => $request->status,
                ]);

                // Attach services
                foreach ($services as $svc) {
                    $bill->services()->attach($svc->id, ['price' => $svc->price]);
                }

                // 🔔 Kirim notifikasi ke siswa terkait
                $student = Student::find($studentId);

                if ($student && $student->user) {
                    $student->user->notify(new NewBillNotification($bill));
                }
            }

            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Tagihan berhasil dibuat untuk siswa terdaftar!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Tagihan gagal dibuat untuk siswa terdaftar!',
            ]);
        }
    }



    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'remaining_amount' => 'required|numeric|min:0',
            'status' => 'required|in:unpaid,installment,paid',
        ]);

        try {
            $bill = Bill::findOrFail($id);

            $bill->update([
                'amount' => $request->amount,
                'paid_amount' => $request->paid_amount,
                'remaining_amount' => $request->remaining_amount,
                'status' => $request->status,
            ]);


            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Berhasil',
                'message' => 'Tagihan berhasil diperbarui.',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal',
                'message' => 'Terjadi kesalahan saat memperbarui tagihan.',
            ]);
        }
    }




    public function destroy(Bill $bill)
    {
        try {
            $bill->delete();

            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data tagihan berhasil dihapus!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Data tagihan gagal dihapus!',
            ]);
        }
    }

    public function destroyAll()
    {
        try {
            Bill::query()->delete();
            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Semua data tagihan berhasil terhapus!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Semua data tagihan gagal dihapus!',
            ]);
        }
    }

    public function exportExcel()
    {
        return Excel::download(new BillsExport, 'semua-tagihan-athaya.xlsx');
    }
}
