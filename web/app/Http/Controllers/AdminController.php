<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Campaign;
use App\Models\Report;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\NotificationReport;
use App\Models\NotificationCampaignDeletion;
use App\Models\NotificationBan;
use App\Models\NotificationCampaignStatus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    private function notifyReport(Report $report, array $recipientIds, string $message): void
    {
        $recipientIds = array_values(array_unique(array_filter($recipientIds, fn($id) => !is_null($id))));
        foreach ($recipientIds as $userId) {
            $notification = Notification::create([
                'user_id'    => $userId,
                'message'    => $message,
                'is_read'    => false,
                'created_at' => now(),
            ]);

            NotificationReport::create([
                'notification_id' => $notification->id,
                'report_id'       => $report->id,
            ]);
        }
    }

    public function showManagement()
    {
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

        $notification = Notification::create([
            'user_id'    => $user->id,
            'message'    => $user->is_banned
                ? 'Your account has been banned by an administrator.'
                : 'Your account has been unbanned and you can use the platform again.',
            'is_read'    => false,
            'created_at' => now(),
        ]);

        NotificationBan::create([
            'notification_id' => $notification->id,
            'is_banned'       => $user->is_banned,
        ]);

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

        DB::beginTransaction();

        try {
            $report->loadMissing(['reporter', 'reportedComment.user', 'reportedComment.campaign']);

            if ($report->reportedComment) {
                $report->reportedComment->content = '[deleted by admin]';
                $report->reportedComment->save();
            }

            $report->status = 'reviewed';
            $report->save();

            $this->notifyReport(
                $report,
                [$report->reporter_id],
                'Your report was reviewed: the reported comment was removed by an administrator.'
            );

            if ($report->reportedComment) {
                $this->notifyReport(
                    $report,
                    [$report->reportedComment->user_id],
                    'An administrator reviewed a report on your comment and removed it.'
                );

                $campaign = $report->reportedComment->campaign;
                if ($campaign) {
                    $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
                    $recipientIds   = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));
                    $this->notifyReport(
                        $report,
                        $recipientIds,
                        'An administrator reviewed a report about a comment on your campaign "' . $campaign->title . '" and removed the comment.'
                    );
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['report' => 'Could not process report. Please try again.']);
        }

        return back()->with('status', 'Comment deleted and report marked as reviewed.');
    }

    public function banCampaignFromReport(Report $report)
    {
        $this->authorize('adminAccess', auth()->user());

        DB::beginTransaction();

        try {
            $report->loadMissing(['reporter', 'reportedCampaign']);

            if ($report->reportedCampaign) {
                $report->reportedCampaign->status = 'suspended';
                $report->reportedCampaign->save();
            }

            $report->status = 'reviewed';
            $report->save();

            if ($report->reportedCampaign) {
                $this->notifyReport(
                    $report,
                    [$report->reporter_id],
                    'Your report was reviewed: the campaign "' . $report->reportedCampaign->title . '" was suspended by an administrator.'
                );

                $campaign       = $report->reportedCampaign;
                $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
                $recipientIds   = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));
                $this->notifyReport(
                    $report,
                    $recipientIds,
                    'An administrator reviewed a report and suspended your campaign "' . $campaign->title . '".'
                );
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['report' => 'Could not process report. Please try again.']);
        }

        return back()->with('status', 'Campaign suspended and report marked as reviewed.');
    }

    public function dismissReport(Report $report)
    {
        $this->authorize('adminAccess', auth()->user());

        DB::beginTransaction();

        try {
            $report->loadMissing(['reporter', 'reportedCampaign', 'reportedComment.user', 'reportedComment.campaign']);

            $report->status = 'dismissed';
            $report->save();

            $this->notifyReport(
                $report,
                [$report->reporter_id],
                'Your report was reviewed and dismissed by an administrator.'
            );

            if ($report->reportedCampaign) {
                $campaign       = $report->reportedCampaign;
                $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
                $recipientIds   = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));
                $this->notifyReport(
                    $report,
                    $recipientIds,
                    'An administrator reviewed a report about your campaign "' . $campaign->title . '" and dismissed it.'
                );
            }

            if ($report->reportedComment) {
                $commentOwnerId = $report->reportedComment->user_id;
                $this->notifyReport(
                    $report,
                    [$commentOwnerId],
                    'An administrator reviewed a report about your comment and dismissed it.'
                );

                $campaign = $report->reportedComment->campaign;
                if ($campaign) {
                    $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
                    $recipientIds   = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));
                    $this->notifyReport(
                        $report,
                        $recipientIds,
                        'An administrator reviewed a report about a comment on your campaign "' . $campaign->title . '" and dismissed it.'
                    );
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['report' => 'Could not dismiss report. Please try again.']);
        }

        return back()->with('status', 'Report dismissed.');
    }

    public function showCampaignsManagement()
    {
        $this->authorize('adminAccess', auth()->user());

        $campaigns = Campaign::with(['creator', 'category', 'contributions'])
            ->withCount('contributions')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('pages.admin.campaigns', compact('campaigns'));
    }

    public function suspendCampaign(Campaign $campaign)
    {
        $this->authorize('adminAccess', auth()->user());

        DB::beginTransaction();

        try {
            $campaign->status = 'suspended';
            $campaign->save();

            $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
            $recipientIds   = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));
            foreach ($recipientIds as $userId) {
                $notification = Notification::create([
                    'user_id'    => $userId,
                    'message'    => 'An administrator suspended your campaign "' . $campaign->title . '".',
                    'is_read'    => false,
                    'created_at' => now(),
                ]);

                NotificationCampaignStatus::create([
                    'notification_id' => $notification->id,
                    'campaign_id'     => $campaign->id,
                    'new_status'      => 'suspended',
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['campaign' => 'Could not suspend campaign. Please try again.']);
        }

        return back()->with('status', 'Campaign suspended successfully.');
    }

    public function activateCampaign(Campaign $campaign)
    {
        $this->authorize('adminAccess', auth()->user());

        DB::beginTransaction();

        try {
            $campaign->status = 'active';
            $campaign->save();

            $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
            $recipientIds   = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));
            foreach ($recipientIds as $userId) {
                $notification = Notification::create([
                    'user_id'    => $userId,
                    'message'    => 'An administrator activated your campaign "' . $campaign->title . '".',
                    'is_read'    => false,
                    'created_at' => now(),
                ]);

                NotificationCampaignStatus::create([
                    'notification_id' => $notification->id,
                    'campaign_id'     => $campaign->id,
                    'new_status'      => 'active',
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['campaign' => 'Could not activate campaign. Please try again.']);
        }

        return back()->with('status', 'Campaign activated successfully.');
    }

    public function cancelAndRefundCampaign(Campaign $campaign)
    {
        $this->authorize('adminAccess', auth()->user());

        DB::beginTransaction();

        try {
            $contributions = $campaign->contributions()->get();

            foreach ($contributions as $contribution) {
                if (!$contribution->refund) {
                    \App\Models\Refund::create([
                        'refund_amount'   => $contribution->amount,
                        'user_id'         => $contribution->user_id,
                        'contribution_id' => $contribution->id,
                        'created_at'      => now(),
                    ]);
                }
            }

            $campaign->status = 'canceled';
            $campaign->save();

            $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
            $recipientIds   = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));
            foreach ($recipientIds as $userId) {
                $notification = Notification::create([
                    'user_id'    => $userId,
                    'message'    => 'An administrator canceled your campaign "' . $campaign->title . '" and issued refunds to contributors.',
                    'is_read'    => false,
                    'created_at' => now(),
                ]);

                NotificationCampaignStatus::create([
                    'notification_id' => $notification->id,
                    'campaign_id'     => $campaign->id,
                    'new_status'      => 'canceled',
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['campaign' => 'Could not cancel/refund campaign. Please try again.']);
        }

        return redirect()->route('admin.campaigns')->with('status', 'Campaign canceled and all contributions refunded successfully.');
    }

    public function deleteCampaign(Campaign $campaign)
    {
        $this->authorize('adminAccess', auth()->user());

        if ($campaign->contributions()->count() > 0) {
            return back()->withErrors(['delete' => 'Cannot delete campaign with existing contributions. Please refund all contributions first.']);
        }

        $campaign->is_deleted = true;
        $campaign->save();

        foreach ($campaign->mediaItems as $item) {
            $media = $item->media;

            if ($media) {
                if (Storage::disk('public')->exists($media->relative_path)) {
                    Storage::disk('public')->delete($media->relative_path);
                }

                $media->delete();
            }

            $item->delete();
        }

        $bookmarkedUsers = $campaign->bookmarkedBy()->pluck('id')->all();
        $managers = $campaign->managers()->pluck('user_id')->all();
        $receivers = array_unique(array_merge($bookmarkedUsers, $managers));

        foreach ($receivers as $userId) {
            $notification = Notification::create([
                'user_id'    => $userId,
                'message'    => 'The campaign "' . $campaign->title . '" was deleted by an administrator.',
                'is_read'    => false,
                'created_at' => now(),
            ]);

            NotificationCampaignDeletion::create([
                'notification_id' => $notification->id,
                'campaign_id'     => $campaign->id,
            ]);
        }

        $campaign->bookmarkedBy()->detach();
        $campaign->managers()->delete();

        return redirect()->route('admin.campaigns')->with('status', 'Campaign deleted successfully.');
    }

    public function deleteComment(Request $request, Comment $comment)
    {
        $this->authorize('adminAccess', auth()->user());

        $comment->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully.',
            ]);
        }

        return back()->with('status', 'Comment deleted successfully.');
    }
}
