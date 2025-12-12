<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // input validation
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        //check email existance
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Invalid email or password']);
        }

        if ($user->password !== $request->password) {
            return back()->withErrors(['email' => 'Invalid email or password']);
        }

        Auth::login($user);

        // Prevent session fixation attack
        $request->session()->regenerate();

        // redirection based on role
        if ($user->role === 'admin') {
            return redirect()->route('admin.users.index');
        }

        if ($user->role === 'employee') {
            return redirect()->route('employee.index');
        }

        Auth::logout();
        return back()->withErrors(['email' => 'This email is not allowed to login']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
