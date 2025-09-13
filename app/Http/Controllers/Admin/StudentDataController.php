<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Exports\StudentsExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use App\Helpers\ActivityLogger;

class StudentDataController extends Controller
{
    // VIEW
    public function index(Request $request)
    {

        // Ambil data users hanya nama ID dan Nama
        $dataUsers = User::select('id', 'name', 'email')->get();

        // Variable Searching
        $search = $request->input('search');

        // Data Siswa Berpaginate
        $dataStudent = Student::when($search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name_student', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        })->paginate(10)->appends(['search' => $search]);


        // Direturn pada view index
        return view('administrator.student.index', compact('dataStudent', 'dataUsers', 'search'));
    }

    // CREATE STUDENT
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name_student' => 'required|string|max:255',
            'nisn' => 'required|digits:10|unique:students,nisn',
            'place_of_birth' => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:l,p',
            'religion' => 'required|in:islam,kristen,katolik,hindu,buddha,konghucu',
            'address' => 'required|string|max:255',
            'hobbies' => 'nullable|string|max:100',
            'aspiration' => 'nullable|string|max:100',
            'images_src' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|in:active,inactive',
        ]);

        $data['code_student'] = Student::generateCode();

        if ($request->hasFile('images_src')) {
            $path = $request->file('images_src')->store('students', 'public');
            $data['images_src'] = $path;
        }

        Student::create($data);

        return redirect()->back()->with('success', 'Siswa berhasil ditambahkan!');
    }

    // UPDATE DATA STUDENT
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $data = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name_student' => 'required|string|max:255',
            'code_student' => 'required|string',
            'nisn' => [
                'required',
                'digits:10',
                Rule::unique('students', 'nisn')->ignore($student->id),
            ],
            'place_of_birth' => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:l,p',
            'religion' => 'required|in:islam,kristen,katolik,hindu,buddha,konghucu',
            'address' => 'required|string|max:255',
            'hobbies' => 'nullable|string|max:100',
            'aspiration' => 'nullable|string|max:100',
            'images_src' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|in:active,inactive',
        ]);

        // Handling image upload
        if ($request->hasFile('images_src')) {
            // Hapus foto lama jika ada
            if ($student->images_src && Storage::disk('public')->exists($student->images_src)) {
                Storage::disk('public')->delete($student->images_src);
            }

            // Simpan foto baru
            $data['images_src'] = $request->file('images_src')->store('students', 'public');
        } else {
            // Tetap gunakan foto lama kalau tidak ada upload baru
            $data['images_src'] = $student->images_src;
        }

        $student->update($data);

        return redirect()->back()->with('success', 'Data siswa berhasil diperbarui!');
    }

    // DELETE STUDENT DATA
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()->back()->with('success', 'Data siswa berhasil dihapus');
    }

    public function destroyAll()
    {
        try {
            // Hitung jumlah data sebelum dihapus
            $totalStudents = Student::count();

            // Menggunakan delete() alih-alih truncate() untuk memanfaatkan cascade
            Student::query()->delete();

            DB::statement('ALTER TABLE students AUTO_INCREMENT = 1');

            // Log aktivitas
            ActivityLogger::log(
                'Tagihan',
                "Admin menghapus semua data ($totalStudents siswa)"
            );

            return redirect()->back()->with('success', "Berhasil menghapus $totalStudents siswa.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }

    // EXPORT DATA STUDENT TO EXCEL
    public function exportExcel()
    {
        return Excel::download(new StudentsExport, 'data-siswa-paud-athaya.xlsx');
    }
}
