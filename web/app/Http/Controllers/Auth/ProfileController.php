<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Media;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Enums\MediaContext;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load('profilePicture');
        return view('pages.profile.show', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user()->load('profilePicture');
        return view('pages.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'picture' => ['nullable', 'image', 'max:2048'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'];

        if ($request->hasFile('picture')) {
            $old = null;
            if ($user->profile_picture) {
                $old = Media::find($user->profile_picture);
            }

            $media = Media::upload($request->file('picture'), MediaContext::PROFILE);

            $user->profile_picture = $media->id;
            $user->save();

            if ($old) {
                if (!empty($old->relative_path)) {
                    Storage::disk('public')->delete($old->relative_path);
                }
                $old->delete();
            }
        }

        if (!empty($validated['password'])) {
            $user->hashed_password = $validated['password'];
        }

        $user->save();

        return redirect()->route('profile.edit')
                         ->with('status', 'Profile updated successfully!');
    }

    public function destroy(Request $request) {
        $user = Auth::user();

        try {
            if ($user->managesActiveCampaigns()) {
                foreach ($user->managedCampaigns as $campaign) {
                    $campaign->managers()
                        ->where('user_id', $user->id)
                        ->delete();
                }
            }
            $user->is_deleted = true;
            $user->save();
        }
        catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('profile.show')
                             ->withErrors(['delete' => 'Cannot delete account: you have active campaigns. Please close or transfer them before deleting your account.']);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function contributions(Request $request)
    {
        $user = Auth::user();
        $this->authorize('nonAdminAccess', $user);
        
        $contributions = $user->contributions()
            ->with(['campaign.mediaItems.media', 'refund'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.profile.contributions', compact('contributions'));
    }


    public function bookmarkedCampaigns(Request $request)
    {
        $user = Auth::user();
        $this->authorize('nonAdminAccess', $user);

        $bookmarkedCampaigns = $user->bookmarkedCampaigns()
            ->with(['mediaItems.media', 'updates' => function ($query) {
                $query->orderBy('created_at', 'desc')->limit(3);
            }, 'updates.manager.user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.profile.bookmarked', compact('bookmarkedCampaigns'));
    }

    public function campaigns(Request $request)
    {
        $user = Auth::user();
        $this->authorize('nonAdminAccess', $user);
        
        $campaigns = $user->managedCampaigns()
            ->with('mediaItems')
            ->withCount([
                'contributions',
                'comments',
                'followers as followers_count',
            ])
            ->with(['contributions.user'])
            ->orderBy('created_at', 'desc')
            ->get();
    
        foreach ($campaigns as $campaign) {
            $grouped = $campaign->contributions->groupBy('user_id');
    
            $topByAmount = $grouped->map(function ($items, $userId) {
                return [
                    'user_id' => $userId,
                    'count'   => $items->count(),
                    'amount'  => $items->sum('amount'),
                    'user'    => $items->first()->user ?? null,
                ];
            })->sortByDesc('amount')->first();

            $campaign->top_donor_by_amount = $topByAmount;
        }
    
        return view('pages.profile.campaigns', compact('campaigns'));
    }
          
}
