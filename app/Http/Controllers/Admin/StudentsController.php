<?php

namespace App\Http\Controllers\Admin;

use App\Exports\StudentsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Student\StoreStudentRequest;
use App\Http\Requests\Admin\Student\UpdateStudentRequest;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Student;

class StudentsController extends Controller
{

    public function index()
    {
        $dataUserStudent = User::select('id', 'name')->get();

        $dataStudent = Student::with('user')->get();

        return view('administrator.student.index', compact('dataStudent', 'dataUserStudent'));
    }

    public function create()
    {
        //
    }


    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();

        // Generate code_student otomatis
        $data['code_student'] = Student::generateCode();

        // Upload file jika ada
        if ($request->hasFile('images_src')) {
            $data['images_src'] = $request->file('images_src')->store('students', 'public');
        }

        // Simpan data
        Student::create($data);

        return redirect()->back()->with('success', 'Data Siswa Berhasil Ditambahkan!');
    }


    public function show(string $id)
    {
        //
    }


    public function edit(string $id)
    {
        //
    }


    public function update(UpdateStudentRequest $request, Student $student)
    {

        try {
            $data = $request->validated();

            // kalau ada file baru, hapus lama dan simpan baru
            if ($request->hasFile('images_src')) {
                // Hapus gambar lama kalau ada
                if ($student->images_src && Storage::disk('public')->exists($student->images_src)) {
                    Storage::disk('public')->delete($student->images_src);
                }

                // Simpan gambar baru
                $data['images_src'] = $request->file('images_src')->store('students', 'public');
            }

            $student->update($data);

            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data Siswa berhasil diupdate!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Data Siswa gagal diupdate!',
            ]);
        }
    }


    public function destroy(Student $student)
    {
        try {
            $student->delete();

            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data siswa berhasil dihapus!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Data siswa gagal dihapus!',
            ]);
        }
    }

    public function destroyAll()
    {
        try {
            Student::query()->delete();
            return back()->with('toast', [
                'variant' => 'success',
                'title' => 'Sukses',
                'message' => 'Semua data siswa berhasil terhapus!',
            ]);
        } catch (\Throwable $th) {
            return back()->with('toast', [
                'variant' => 'danger',
                'title' => 'Gagal!',
                'message' => 'Semua data siswa gagal dihapus!',
            ]);
        }
    }


    public function exportExcel()
    {
        return Excel::download(new StudentsExport, 'Data-siswa-athaya.xlsx');
    }
}
