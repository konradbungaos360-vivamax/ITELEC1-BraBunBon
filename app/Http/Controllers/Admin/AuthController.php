<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Display the administrator login form.
    public function create()
    {
        if (Auth::check() && Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return response()
            ->view('admin.auth.login')
            ->header('Cache-Control', 'no-store, private');
    }

    // Authenticate an administrator.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
                'max:72',
            ],
        ], [
            'email.required' =>
                'Please enter your email address.',

            'email.email' =>
                'Please enter a valid email address.',

            'password.required' =>
                'Please enter your password.',
        ]);

        // Only administrator accounts can log in here.
        if (Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_admin' => true,
        ])) {
            $request->session()->regenerate();

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Successfully signed in.');
        }

        return back()
            ->withErrors([
                'email' =>
                    'Invalid administrator credentials.',
            ])
            ->onlyInput('email');
    }

    // End the administrator session.
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'Successfully signed out.');
    }
}
