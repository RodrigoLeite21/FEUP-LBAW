<?php

namespace App\Http\Controllers\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Enums\MediaContext;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

use App\Models\User;

class RegisterController extends Controller
{
    /**
     * Show the user registration form.
     */
    public function showRegistrationForm(): View
    {
        // Render the registration view.
        return view('auth.register');
    }

    /**
     * Handle a new user registration request.
     *
     * This method:
     * - Validates the registration input data.
     * - Creates a new user with a hashed password.
     * - Logs the user in automatically after registration.
     * - Regenerates the session to prevent fixation attacks.
     * - Redirects the user to the cards page with a success message.
     */
    public function register(Request $request)
    {
        DB::beginTransaction();

        try {
            // Validate registration input.
            $mediaId = null;

            $request->validate([
                'name' => ['required', 'string', 'max:250'],
                'username' => ['required', 'string', 'max:64', 'unique:users'],
                'email' => ['required', 'email', 'max:250', 'unique:users'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
                'picture' => ['nullable', 'file'],
            ]);

            if ($request->hasFile('picture')) {
                $media = Media::upload($request->file('picture'), MediaContext::PROFILE);
                $mediaId = $media->id;
            }
            // Create the new user.
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'username' => $request->username,
                'hashed_password' => $request->password,
                'profile_picture' => $mediaId ?? ""
            ]);

            DB::commit();
        } catch (ValidationException $e) {
            DB::rollBack();
            error_log($e->getMessage());
            throw $e;
        } catch (\Exception $e) {
            // Rollback database changes
            DB::rollBack();
            error_log($e->getMessage());
            // Re-throw or return an error
            return redirect()->back()
                ->withErrors(['register_error' => 'Registration failed, please try again.']);
        }

        // Attempt login for the newly registered user.
        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);

        // Regenerate session for security (protection against session fixation).
        $request->session()->regenerate();

        return redirect()->route('home')
            ->withSuccess('You have successfully registered & logged in!');
    }
}
