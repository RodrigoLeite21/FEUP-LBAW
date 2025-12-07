<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Display the profile page.
     */
    public function show()
    {
        $user = Auth::user();
        return view('pages.profile.show', compact('user'));
    }

    /**
     * Show the profile edit form.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('pages.profile.edit', compact('user'));
    }

    /**
     * Update the user's profile in the database.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->hashed_password = $validated['password'];
        }

        $user->save();

        return redirect()->route('profile.edit')
                         ->with('status', 'Profile updated successfully!');
    }

    public function contributions(Request $request)
    {
        $user = Auth::user();
        
        $contributions = $user->contributions()
            ->with(['campaign.mediaItems', 'refund'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.profile.contributions', compact('contributions'));
    }
}

