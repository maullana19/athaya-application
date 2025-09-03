<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\UserProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    /**
     * Show user profile form
     */
    public function show()
    {
        $user = Auth::user();
        $profile = $user->profile; // Akan null jika belum ada

        return view('user.profile.show', compact('user', 'profile'));
    }

    /**
     * Show edit profile form
     */
    public function edit()
    {
        $user = Auth::user();
        $profile = $user->profile;

        return view('user.profile.edit', compact('user', 'profile'));
    }

    /**
     * Update user basic info and profile
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            // User table validation
            'name' => 'required|string|max:255',
            'password' => 'nullable|confirmed|min:8',

            // UserProfile table validation
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'birthdate' => 'nullable|date',
            'gender' => 'nullable|in:l,p'
        ]);

        try {
            // Update User table
            $userData = [
                'name' => $request->name,
            ];

            // Only update password if provided
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // Update atau create UserProfile
            $profileData = [
                'phone' => $request->phone,
                'address' => $request->address,
                'birthdate' => $request->birthdate,
                'gender' => $request->gender,
            ];

            if ($user->profile) {
                // Update existing profile
                $user->profile->update($profileData);
            } else {
                // Create new profile
                $user->profile()->create($profileData);
            }

            return redirect()->route('user.profile.show')
                ->with('success', 'Profil berhasil diupdate!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Profil gagal diupdate, mohon periksa kembali.: ' . $e->getMessage());
        }
    }

    /**
     * Alternative method - Update dengan DB Transaction
     */
    public function updateWithTransaction(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'birthdate' => 'nullable|date',
            'gender' => 'nullable|in:l,p'
        ]);

        DB::transaction(function () use ($request, $user) {
            // Update User
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $user->update($userData);

            // Update/Create Profile dengan updateOrCreate
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id], // kondisi pencarian
                [
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'birthdate' => $request->birthdate,
                    'gender' => $request->gender,
                ]
            );
        });

        return redirect()->route('user.profile.show')
            ->with('success', 'Profil berhasil diupdate!');
    }

    /**
     * Create profile for user yang belum punya profile
     */
    public function createProfile(Request $request)
    {
        $user = Auth::user();

        // Check if user already has profile
        if ($user->profile) {
            return redirect()->route('profile.edit')
                ->with('info', 'Anda sudah memiliki profil. Silakan edit sebaliknya.');
        }

        $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'birthdate' => 'required|date',
            'gender' => 'required|in:l,p'
        ]);

        $user->profile()->create([
            'phone' => $request->phone,
            'address' => $request->address,
            'birthdate' => $request->birthdate,
            'gender' => $request->gender,
        ]);

        return redirect()->route('user.profile.show')
            ->with('success', 'Profil berhasil dibuat!');
    }

    /**
     * Delete profile (keep user account)
     */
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
