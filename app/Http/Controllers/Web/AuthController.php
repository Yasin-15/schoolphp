<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            $user = Auth::user();

            // Check if user is active
            if ($user->status !== 'active') {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account is currently inactive.']);
            }

            // Check school subscription and status (only for non-super admins)
            if (!$user->isSuperAdmin() && $user->school_id) {
                $school = $user->school;
                
                if (!$school || $school->subscription_status === 'expired' || ($school->subscription_end && $school->subscription_end < now())) {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Your school subscription has expired. Please renew to continue.']);
                }
                
                if (!$school->is_active) {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Your school account is currently disabled. Please contact support.']);
                }
            }

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
