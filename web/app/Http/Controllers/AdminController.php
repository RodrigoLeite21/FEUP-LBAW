<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Campaign;
use App\Models\Report;
use App\Models\Comment;

class AdminController extends Controller
{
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

    public function showReportsManagement()
    {
        $this->authorize('adminAccess', auth()->user());

        $reports = Report::with([
                'reporter',
                'reportedCampaign.owner',                 
                'reportedComment.user',                   
                'reportedComment.campaign.owner',         
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.admin.reports', compact('reports'));
    }

    public function deleteCommentFromReport(Report $report)
    {
        $this->authorize('adminAccess', auth()->user());
    
        if ($report->reportedComment) {
            $report->reportedComment->content = '[deleted by admin]';
            $report->reportedComment->save();
        }
    
        $report->status = 'reviewed';
        $report->save();
    
        return back()->with('status', 'Comment deleted and report marked as reviewed.');
    }
        
    public function banCampaignFromReport(Report $report)
    {
        $this->authorize('adminAccess', auth()->user());
    
        if ($report->reportedCampaign) {
            $report->reportedCampaign->status = 'suspended';
            $report->reportedCampaign->save();
        }
    
        $report->status = 'reviewed';
        $report->save();
    
        return back()->with('status', 'Campaign suspended and report marked as reviewed.');
    }
    
    public function dismissReport(Report $report)
    {
        $this->authorize('adminAccess', auth()->user());
    
        $report->status = 'dismissed';
        $report->save();
    
        return back()->with('status', 'Report dismissed.');
    }    
}

