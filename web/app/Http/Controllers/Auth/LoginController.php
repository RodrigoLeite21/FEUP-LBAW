<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class LoginController extends Controller
{

    /**
     * Show the login form.
     *
     * If the user is already authenticated, redirect them
     * to the cards dashboard instead of showing the form.
     */
    public function showLoginForm()
    {   
        if (Auth::check()) {
            return view('pages.campaigns.index');
        } else {
            session(['url.intended' => url()->previous()]);
            return view('auth.login');
        }
    }

    /**
     * Process an authentication attempt.
     *
     * Validates the incoming request, checks the provided
     * credentials, and logs the user in if successful.
     * The session is regenerated to protect against session fixation.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        // Validate the request data.
        $credentials = $request->validate([
            'account' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Check if the user exists and is banned before attempting authentication.
        $user = User::where('email', $request->input('account'))->orWhere('username', $request->input('account'))->first();
        if ($user && $user->is_banned) {
            return back()
                ->withErrors(['account' => 'Your account has been banned. Please contact an administrator.'])
                ->onlyInput('account');
        }

        // Attempt to authenticate and log in the user.
        if (Auth::attempt(['email' => $request->input('account'), 'password' => $request->input('password')], $request->filled('remember')) ||
            Auth::attempt(['username' => $request->input('account'), 'password' => $request->input('password')], $request->filled('remember'))) {
            // Regenerate the session ID to prevent session fixation attacks.
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        // Authentication failed: return back with an error message.
        return back()->withErrors([
            'account' => 'The provided credentials do not match our records.',
        ])->onlyInput('account');
    }
}
