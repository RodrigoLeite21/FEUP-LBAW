<?php
namespace App\Http\Controllers\Campaigns;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;

class FollowController extends Controller
{
    public function follow($campaignId)
    {
        $user = Auth::user();
        $user->followedCampaigns()->syncWithoutDetaching([$campaignId]);
        return back()->with('status', 'Campaign followed!');
    }

    public function unfollow($campaignId)
    {
        $user = Auth::user();
        $user->followedCampaigns()->detach($campaignId);
        return back()->with('status', 'Campaign unfollowed.');
    }
}
