<?php
namespace App\Http\Controllers\Campaigns;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;

class FollowController extends Controller
{
    public function follow(Request $request, $campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);
        $this->authorize('follow', $campaign);
        
        $user = Auth::user();
        $user->followedCampaigns()->syncWithoutDetaching([$campaignId]);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Campaign followed!',
                'is_followed' => true
            ]);
        }
        
        return back()->with('status', 'Campaign followed!');
    }

    public function unfollow(Request $request, $campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);
        $this->authorize('follow', $campaign);
        
        $user = Auth::user();
        $user->followedCampaigns()->detach($campaignId);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Campaign unfollowed.',
                'is_followed' => false
            ]);
        }
        
        return back()->with('status', 'Campaign unfollowed.');
    }
}
