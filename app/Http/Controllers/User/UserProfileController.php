<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return view('user.profile.show', compact('user', 'profile'));
    }

    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return view('user.profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $message = [
            'name.regex' => 'Nama hanya mengandung karakter huruf!',
        ];

        $request->validate([
            'name' => 'required|string|max:255|regex:/^[\p{L}\s\-]+$/u',
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'birthdate' => 'nullable|date',
            'gender' => 'nullable|in:l,p'
        ], $message);

        try {
            // Update user data
            $userData = ['name' => $request->name];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // Update/create profile
            $profileData = $request->only(['phone', 'address', 'birthdate', 'gender']);

            $user->profile()->updateOrCreate(['user_id' => $user->id], $profileData);

            return redirect()->route('user.profile.show')
                ->with('success', 'Profil berhasil diupdate!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Profil gagal diupdate: ' . $e->getMessage());
        }
    }

    public function createProfile(Request $request)
    {
        $user = Auth::user();

        if ($user->profile) {
            return redirect()->route('user.profile.show')
                ->with('info', 'Anda sudah memiliki profil. Silakan edit profil yang ada.');
        }

        $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'birthdate' => 'required|date',
            'gender' => 'required|in:l,p'
        ]);

        $user->profile()->create($request->only(['phone', 'address', 'birthdate', 'gender']));

        return redirect()->route('user.profile.show')
            ->with('success', 'Profil berhasil dibuat!');
    }

    public function deleteProfile()
    {
        $user = Auth::user();

        if ($user->profile) {
            $user->profile->delete();

            return redirect()->route('user.profile.show')
                ->with('success', 'Profil berhasil dihapus!');
        }

        return back()->with('error', 'Tidak ada profil untuk dihapus.');
    }
}
