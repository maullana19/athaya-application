<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class StudentDataController extends Controller
{
    // VIEW
    public function index(Request $request)
    {

        $dataUsers = User::all();

        $search = $request->input('search');

        $dataStudent = Student::when($search, function ($query, $search) {
            $query->where('name_student', 'like', "%{$search}%")
                ->orWhere('nisn', 'like', "%{$search}%");
        })->paginate(10);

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
}
