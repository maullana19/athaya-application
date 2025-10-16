<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Notifications\NewStudentNotification;
use Illuminate\Support\Facades\Notification;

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
        $messages = [
            'name_student.regex' => 'Nama hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
            'place_of_birth.regex' => 'Tempat lahir hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
            'hobbies.regex' => 'Hobi hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
            'aspiration.regex' => 'Cita-cita hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
            'address.regex' => 'Alamat hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
        ];

        $data = $request->validate([
            'name_student' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'nisn' => [
                'required',
                'digits:10',
                function ($value, $fail) {
                    if ($value !== '0000000000' && Student::where('nisn', $value)->exists()) {
                        $fail('NISN sudah digunakan.');
                    }
                }
            ],
            'place_of_birth' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:l,p',
            'religion' => 'required|in:islam,christian,hindu,budha,konghucu',
            'address' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'hobbies' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'aspiration' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'images_src' => 'nullable|file|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'nullable|in:active,inactive',
        ], $messages);


        $user = Auth::user();

        $data['user_id'] = Auth::id();

        $data['code_student'] = Student::generateCode();

        if ($request->hasFile('images_src')) {
            $path = $request->file('images_src')->store('students', 'public');
            $data['images_src'] = $path;
        }

        $student = Student::create($data);

        $bill = $student->bills()->latest()->first();

        Notification::send($user, new NewStudentNotification($student, $bill));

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

        $messages = [
            'name_student.regex' => 'Nama hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
            'place_of_birth.regex' => 'Tempat lahir hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
            'hobbies.regex' => 'Hobi hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
            'aspiration.regex' => 'Cita-cita hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
            'address.regex' => 'Alamat hanya boleh berisi huruf, angka, spasi, dan tanda baca umum.',
        ];

        $data = $request->validate([
            'name_student' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'nisn' => [
                'required',
                'digits:10',
                Rule::unique('students', 'nisn')->ignore($student->id),
            ],
            'place_of_birth' => [
                'required',
                'string',
                'max:100',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:l,p',
            'religion' => 'required|in:islam,christian,hindu,budha,konghucu',
            'address' => [
                'required',
                'string',
                'max:255',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'hobbies' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'aspiration' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[\p{L}\p{N}\s\.\,\-\'"]+$/u'
            ],
            'images_src' => 'nullable|file|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'nullable|in:active,inactive',
        ], $messages);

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
