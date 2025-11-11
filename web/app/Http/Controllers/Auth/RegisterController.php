<?php

namespace App\Http\Controllers\Auth;

use Storage;
use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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
        // Validate registration input.
        $request->validate([
            'name' => 'required|string|max:250',
            'username' => 'required|string|max:64|unique:users',
            'email' => 'required|email|max:250|unique:users',
            'password' => 'required|min:8|confirmed',
            'picture' => 'nullable|array',
            'picture.base64' => 'required_with:picture|string',
            'picture.filename' => 'required_with:picture|string|max:255',
        ]);

        $mediaId = null;

        if ($request->picture) {
            $base64Data = $request->picture->base64;
            $timestamp = now()->format('Ymd_His');
            $filename = $timestamp . '_' . $request->picture->filename;
    
            $imageData = base64_decode($base64Data);
    
            if ($imageData === false) {
                return response()->json(['error' => 'Invalid base64 image data'], 400);
            }
            
            $path = 'uploads/' . $filename;
            Storage::disk('public')->put($path, $imageData);
    
            $media = Media::create([
                'is_video'=>false,
                'relative_path'=>$path,   
            ]);
    
            $mediaId = $media->id;
        }

        // Create the new user.
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'profile_picture' => $mediaId ?? ""
        ]);

        // Attempt login for the newly registered user.
        $credentials = $request->only('email', 'password');
        Auth::attempt($credentials);

        // Regenerate session for security (protection against session fixation).
        $request->session()->regenerate();

        return redirect()->route('profile.index')
            ->withSuccess('You have successfully registered & logged in!');
    }
}
