<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Comment;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function storeCampaign(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        Report::create([
            'reporter_id'          => Auth::id(),
            'reported_campaign_id' => $campaign->id,
            'reported_comment_id'  => null,
            'reason'               => $data['reason'],
            'status'               => 'pending',
        ]);

        return back()->with('status', 'Thank you for your report. Our team will review it.');
    }

    public function storeComment(Request $request, Comment $comment)
    {
        $data = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        Report::create([
            'reporter_id'          => Auth::id(),
            'reported_campaign_id' => null,
            'reported_comment_id'  => $comment->id,
            'reason'               => $data['reason'],
            'status'               => 'pending',
        ]);

        return back()->with('status', 'Thank you for your report. Our team will review it.');
    }
}