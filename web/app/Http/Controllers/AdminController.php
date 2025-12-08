<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Campaign;

class AdminController extends Controller {

    public function showManagement() {
        $this->authorize('adminAccess', auth()->user());

        return view('pages.admin.show');
    }

    public function showUsersManagement()
    {
        $this->authorize('adminAccess', auth()->user());

        $admins = User::where('is_deleted', false)
                    ->where('is_admin', true)
                    ->orderBy('id')
                    ->get();

        $users = User::where('is_deleted', false)
                    ->where('is_admin', false)
                    ->orderBy('id')
                    ->get();

        return view('pages.admin.users', compact('admins', 'users'));
    }
    
    public function toggleBanUser(User $user)
    {
        $this->authorize('adminAccess', auth()->user());

        $user->is_banned = !$user->is_banned;
        $user->save();

        return redirect()->route('admin.users')
                         ->with('status', 'User ban status updated successfully!');
    }
}
