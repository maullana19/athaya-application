<?php

namespace App\Http\Controllers\Auth;

use App\Helpers\ActivityLogger;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class AuthenticatedSessionController extends Controller
{

    public function create(): View
    {
        return view('auth.login');
    }

    //LOGIN LOGIC
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => __('auth.failed'),
            ]);
        }


        Log::info('Login attempt', $request->only('email'));
        Log::info('User logged in', ['user' => Auth::user()]);

        $request->session()->regenerate();

        // Redirect berdasarkan role
        $role = Auth::user()->role;

        if ($role === 'administrator') {
            ActivityLogger::log('Login', 'Berhasil masuk ke sistem');
            return redirect()->intended('/administrator/dashboard');
        } else {
            ActivityLogger::log('Login', 'Berhasil masuk ke sistem');
            return redirect()->intended('home');
        }
    }

    // LOGOUT
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        session()->flash('success', 'Anda telah logout!');

        return redirect('login');
    }
}
