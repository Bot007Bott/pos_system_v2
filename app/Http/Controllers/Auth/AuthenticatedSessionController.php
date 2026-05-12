<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login view.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
        // Rate limiting: max 5 attempts per minute per IP
        $ipKey = 'login:'.$request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($ipKey, 5)) {
            return back()->withErrors([
                'email' => 'Too many login attempts. Please try again later.',
            ]);
        }

        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            // Increment attempts on failure
            \Illuminate\Support\Facades\RateLimiter::hit($ipKey, 60);
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Successful login: clear attempts
        \Illuminate\Support\Facades\RateLimiter::clear($ipKey);
        Auth::login($user, $request->boolean('remember'));

        // Redirect based on role
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'cashier') {
            return redirect()->route('cashier.dashboard');
        }

        Auth::logout();
        return redirect()->route('login')->withErrors([
            'email' => 'Invalid role assigned to user.',
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Session::forget('cart');
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
