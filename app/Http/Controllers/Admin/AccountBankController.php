<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class AccountBankController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $dataBank = BankAccount::when($search, function ($query, $search) {
            $query->where('bank_name', 'like', "%{$search}%")
                ->orWhere('account_number', 'like', "%{$search}%");
        })->paginate(10);

        return view('administrator.bank.show', compact('dataBank'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required',
            'account_number' => 'required',
            'account_name' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        BankAccount::create([
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.bank.show')->with('success', 'Akun Bank Berhasil Ditambahkan');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $bank = BankAccount::findOrFail($id);

        // Kalau mau nonaktifkan akun terakhir yang aktif → tolak
        if ($request->status === 'inactive') {
            $activeCount = BankAccount::where('status', 'active')->count();

            if ($activeCount <= 1 && $bank->status === 'active') {
                return redirect()->route('admin.bank.show')->with('error', 'Minimal harus ada 1 akun bank yang aktif.');
            }
        }

        // Kalau aktifkan akun baru → nonaktifkan yang lain
        if ($request->status === 'active') {
            BankAccount::where('id', '!=', $id)->update(['status' => 'inactive']);
        }

        // Update status akun yang dipilih
        $bank->update([
            'status' => $request->status,
        ]);

        return redirect()->route('admin.bank.show')->with('success', 'Status akun bank berhasil diperbarui');
    }

    public function destroy($id)
    {
        $bank = BankAccount::findOrFail($id);

        // Cek kalau ini adalah akun aktif terakhir
        $activeCount = BankAccount::where('status', 'active')->count();

        if ($bank->status === 'active' && $activeCount <= 1) {
            return redirect()->route('admin.bank.show')
                ->with('error', 'Tidak bisa menghapus akun bank terakhir yang aktif.');
        }

        $bank->delete();

        return redirect()->route('admin.bank.show')->with('success', 'Akun bank berhasil dihapus');
    }
}
