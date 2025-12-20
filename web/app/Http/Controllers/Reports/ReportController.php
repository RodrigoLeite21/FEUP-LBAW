<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Comment;
use App\Models\Notification;
use App\Models\User;
use App\Models\NotificationReport;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function storeCampaign(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        DB::beginTransaction();

        try {
            $report = Report::create([
                'reporter_id'          => Auth::id(),
                'reported_campaign_id' => $campaign->id,
                'reported_comment_id'  => null,
                'reason'               => $data['reason'],
                'status'               => 'pending',
            ]);

            $adminIds = User::where('is_admin', true)
                ->where('is_deleted', false)
                ->pluck('id')
                ->all();

            foreach ($adminIds as $adminId) {
                $notification = Notification::create([
                    'user_id' => $adminId,
                    'message' => 'New campaign report submitted for "' . $campaign->title . '".',
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                NotificationReport::create([
                    'notification_id' => $notification->id,
                    'report_id' => $report->id,
                ]);
            }

            $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
            $recipientIds = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));

            foreach ($recipientIds as $recipientId) {
                $notification = Notification::create([
                    'user_id' => $recipientId,
                    'message' => 'Your campaign "' . $campaign->title . '" has been reported and will be reviewed by an administrator.',
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                NotificationReport::create([
                    'notification_id' => $notification->id,
                    'report_id' => $report->id,
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['report' => 'Could not submit report. Please try again.']);
        }

        return back()->with('status', 'Thank you for your report. Our team will review it.');
    }

    public function storeComment(Request $request, Comment $comment)
    {
        $data = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        DB::beginTransaction();

        try {
            $report = Report::create([
                'reporter_id'          => Auth::id(),
                'reported_campaign_id' => null,
                'reported_comment_id'  => $comment->id,
                'reason'               => $data['reason'],
                'status'               => 'pending',
            ]);

            $adminIds = User::where('is_admin', true)
                ->where('is_deleted', false)
                ->pluck('id')
                ->all();

            foreach ($adminIds as $adminId) {
                $notification = Notification::create([
                    'user_id' => $adminId,
                    'message' => 'New comment report submitted.',
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                NotificationReport::create([
                    'notification_id' => $notification->id,
                    'report_id' => $report->id,
                ]);
            }

            $comment->loadMissing('campaign');
            $notification = Notification::create([
                'user_id' => $comment->user_id,
                'message' => 'Your comment on "' . $comment->campaign->title . '" has been reported and will be reviewed by an administrator.',
                'is_read' => false,
                'created_at' => now(),
            ]);

            NotificationReport::create([
                'notification_id' => $notification->id,
                'report_id' => $report->id,
            ]);

            $campaign = $comment->campaign;
            $managerUserIds = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();
            $recipientIds = array_values(array_unique(array_merge([$campaign->creator_id], $managerUserIds)));
            foreach ($recipientIds as $recipientId) {
                $notification = Notification::create([
                    'user_id' => $recipientId,
                    'message' => 'A comment on your campaign "' . $campaign->title . '" has been reported and will be reviewed by an administrator.',
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                NotificationReport::create([
                    'notification_id' => $notification->id,
                    'report_id' => $report->id,
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors(['report' => 'Could not submit report. Please try again.']);
        }

        return back()->with('status', 'Thank you for your report. Our team will review it.');
    }
}