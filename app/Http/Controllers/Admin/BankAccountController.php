<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BankAccount;
use Illuminate\Support\Facades\Log;

class BankAccountController extends Controller
{

    public function index()
    {
        $dataBank = BankAccount::all();

        return view('administrator.bank.index', compact('dataBank'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bank_name' => 'required|string|max:50',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);

        try {
            // Jika akun baru diaktifkan, nonaktifkan akun lainnya
            if ($data['status'] === 'active') {
                BankAccount::where('status', 'active')->update(['status' => 'inactive']);
            }

            BankAccount::create($data);

            return redirect()->back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data Akun Bank berhasil ditambahkan!',
            ]);
        } catch (\Throwable $th) {

            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Data Akun Bank gagal ditambahkan!',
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


    public function update(Request $request, BankAccount $bank)
    {
        $data = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        try {
            if ($data['status'] === 'active') {
                // Kalau akun ini diaktifkan, nonaktifkan semua akun lain
                BankAccount::where('id', '!=', $bank->id)
                    ->where('status', 'active')
                    ->update(['status' => 'inactive']);
            } else {
                // Kalau akun ini mau dinonaktifkan, cek apakah masih ada akun aktif lain
                $activeCount = BankAccount::where('status', 'active')
                    ->where('id', '!=', $bank->id)
                    ->count();

                if ($activeCount === 0) {
                    return redirect()->back()->with('toast', [
                        'variant' => 'danger',
                        'title' => 'Peringatan!',
                        'message' => 'Minimal harus ada satu akun bank yang aktif.',
                    ]);
                }
            }

            $bank->update($data);

            return redirect()->back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data akun bank berhasil diperbarui!',
            ]);
        } catch (\Throwable $th) {


            return redirect()->back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Terjadi kesalahan saat memperbarui akun bank.',
            ]);
        }
    }



    public function destroy(BankAccount $bank)
    {
        try {
            $bank->delete();

            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data bank berhasil dihapus!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Data bank gagal dihapus',
            ]);
        }
    }
}
