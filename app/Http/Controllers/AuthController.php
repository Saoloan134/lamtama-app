<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('login.index');
    }

    public function login(Request $request)
    {
        try {
            $credentials = $request->only('username', 'password');

            // Find the user by username
            $user = User::where('username', $credentials['username'])->first();

            // Check if user exists and password is correct
            if ($user && Hash::check($credentials['password'], $user->password)) {
                Auth::login($user);
                // Redirect to admin dashboard (use named admin route)
                return redirect()->intended(route('admin.dashboard'));
            }

            return back()->withErrors([
                'username' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
            ]);
        } catch (\Exception $e) {
            // Handle database connection errors
            return back()->withErrors([
                'database' => 'Database connection error. Please ensure MySQL is running and try again.',
            ])->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}