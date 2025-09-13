<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('user.student.show', compact('student'));
    }

    public function form()
    {
        return view('user.student.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_student' => 'required|string|max:255',
            'nisn' => [
                'required',
                'digits:10',
                function ($attribute, $value, $fail) {
                    // kalau bukan 10 nol, cek unik
                    if ($value !== '0000000000' && Student::where('nisn', $value)->exists()) {
                        $fail('NISN sudah digunakan.');
                    }
                }
            ],


            'place_of_birth' => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:l,p',
            'religion' => 'required|in:islam,kristen,katolik,hindu,buddha,konghucu',
            'address' => 'required|string|max:255',
            'hobbies' => 'nullable|string|max:100',
            'aspiration' => 'nullable|string|max:100',
            'images_src' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|in:active,non_active',
        ]);

        $data['user_id'] = Auth::id();

        $data['code_student'] = Student::generateCode();

        if ($request->hasFile('images_src')) {
            $path = $request->file('images_src')->store('students', 'public');
            $data['images_src'] = $path;
        }

        Student::create($data);

        return redirect()->route('user.home.view')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('user.student.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $data = $request->validate([
            'name_student' => 'required|string|max:255',
            'nisn' => [
                'required',
                'digits:10',
                function ($attribute, $value, $fail) {
                    // kalau bukan 10 nol, cek unik
                    if ($value !== '0000000000' && Student::where('nisn', $value)->exists()) {
                        $fail('NISN sudah digunakan.');
                    }
                }
            ],
            'place_of_birth' => 'required|string|max:100',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:l,p',
            'religion' => 'required|in:islam,kristen,katolik,hindu,buddha,konghucu',
            'address' => 'required|string|max:255',
            'hobbies' => 'nullable|string|max:100',
            'aspiration' => 'nullable|string|max:100',
            'images_src' => 'nullable|file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'nullable|in:active,non_active',
        ]);

        // Update user_id kalau perlu
        $data['user_id'] = Auth::id();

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

        return redirect()->route('user.home.view')->with('success', 'Data siswa berhasil diperbarui!');
    }
}
