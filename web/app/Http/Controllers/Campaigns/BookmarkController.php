<?php
namespace App\Http\Controllers\Campaigns;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;

class BookmarkController extends Controller
{
    public function bookmark(Request $request, $campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);
        $this->authorize('bookmark', $campaign);

        $user = Auth::user();
        $user->bookmarkedCampaigns()->syncWithoutDetaching([$campaignId]);
        
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Campaign bookmarked!',
                'is_bookmarked' => true
            ]);
        }
        
        return back()->with('status', 'Campaign bookmarked!');
    }

    public function removeBookmark(Request $request, $campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);
        $this->authorize('bookmark', $campaign);

        $user = Auth::user();
        $user->bookmarkedCampaigns()->detach($campaignId);
        
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Campaign unbookmarked.',
                'is_bookmarked' => false
            ]);
        }
        
        return back()->with('status', 'Campaign unbookmarked.');
    }
}
