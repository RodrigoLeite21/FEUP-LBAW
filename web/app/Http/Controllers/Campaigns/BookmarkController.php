<?php
namespace App\Http\Controllers\Campaigns;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function bookmark(Request $request, $campaignId)
    {
        $user = Auth::user();
        $user->bookmarkedCampaigns()->syncWithoutDetaching([$campaignId]);
        
        if ($request->expectsJson()) {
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
        $user = Auth::user();
        $user->bookmarkedCampaigns()->detach($campaignId);
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Campaign unbookmarked.',
                'is_bookmarked' => false
            ]);
        }
        
        return back()->with('status', 'Campaign unbookmarked.');
    }
}
