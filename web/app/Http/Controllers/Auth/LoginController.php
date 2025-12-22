<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return view('pages.campaigns.index');
        } else {

            $previous = url()->previous();
            $current = url()->current();

            if (
                $previous &&
                $previous !== $current &&
                !Str::contains($previous, [
                    '/login',
                    '/logout',
                    '/admin',
                    '/profile'
                ])
            ) {
                session(['url.intended' => $previous]);
            }
            return view('auth.login');
        }
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'account' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $request->input('account'))->orWhere('username', $request->input('account'))->first();
        if ($user && $user->is_banned) {
            return back()
                ->withErrors(['account' => 'Your account has been banned. Please contact support@fundly.com.'])
                ->onlyInput('account');
        }

        if (
            Auth::attempt(['email' => $request->input('account'), 'password' => $request->input('password')], $request->filled('remember')) ||
            Auth::attempt(['username' => $request->input('account'), 'password' => $request->input('password')], $request->filled('remember'))
        ) {
            $request->session()->regenerate();

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'account' => 'The provided credentials do not match our records.',
        ])->onlyInput('account');
    }
}
