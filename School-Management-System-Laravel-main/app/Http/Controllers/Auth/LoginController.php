<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Login form dikhao
     */
    public function showLoginForm()
    {
        // Agar already logged in hai to redirect karo
        if (auth()->check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    /**
     * Login process karo
     */
    public function login(Request $request)
    {
        // Form validation
        $request->validate([
            'login_id' => 'required',
            'password' => 'required|min:6',
        ], [
            'login_id.required' => 'Email ya Roll No zaroori hai.',
            'password.required' => 'Password required hai.',
        ]);

        $login_id = $request->input('login_id');
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        // Check karo agar login_id email nahi hai, toh shayad Roll No hai
        if (!filter_var($login_id, FILTER_VALIDATE_EMAIL)) {
            // Roll No ke sath @school.com lagao jo humne database mein rakha hai
            $login_id = $login_id . '@school.com';
        }

        $credentials = ['email' => $login_id, 'password' => $password];

        // Auth attempt karo
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Check karo account active hai ya nahi
            if (auth()->user()->status !== 'active') {
                Auth::logout();
                return back()->with('error', 'Your account has been deactivated. Contact admin.');
            }

            // Role ke hisaab se redirect karo
            return $this->redirectByRole();
        }

        // Login fail
        return back()->with('error', 'Invalid email or roll number / password.')
                     ->withInput($request->only('login_id'));
    }

    /**
     * Logout karo
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Successfully logged out.');
    }

    /**
     * Role ke hisaab se dashboard redirect karo
     */
    private function redirectByRole()
    {
        $role = auth()->user()->role;

        return match ($role) {
            'admin'   => redirect()->route('admin.dashboard'),
            'teacher' => redirect()->route('teacher.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default   => redirect()->route('login')->with('error', 'Unknown role.'),
        };
    }
}
