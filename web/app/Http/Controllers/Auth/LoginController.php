<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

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
            'email' => ['required', 'email'],
            'password' => ['required'],
            'return_url' => ['nullable', 'string'],
        ]);


        // Attempt to authenticate and log in the user.
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            // Regenerate the session ID to prevent session fixation attacks.
            $request->session()->regenerate();

            $returnUrl = $request->input('return_url');

            // Safe routes that users are allowed to redirect into
            $allowedRouteNames = [
                'home',
                #'profile.index' # for example,
            ];

            // Convert the allowed route names into real paths (e.g. '/campaigns')
            $allowedPrefixes = array_map(
                fn($name) => parse_url(route($name, [], false), PHP_URL_PATH),
                $allowedRouteNames
            );

            $isAllowed = false;

            if ($returnUrl && str_starts_with($returnUrl, '/')) {
                foreach ($allowedPrefixes as $prefix) {
                    if (str_starts_with($returnUrl, $prefix)) {
                        $isAllowed = true;
                        break;
                    }
                }
            }

            if ($isAllowed) {
                return redirect()->to($returnUrl);
            }

            return redirect()->intended(route('home'));
        }

        // Authentication failed: return back with an error message.
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
}
