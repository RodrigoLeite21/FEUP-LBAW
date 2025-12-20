<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationManagerChange;
use App\Models\NotificationReport;
use App\Models\NotificationUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->take(10)
            ->get()
            ->map(function ($notification) {
                $data = $notification->toArray();
                
                $managerRequest = \App\Models\NotificationManagerRequest::where('notification_id', $notification->id)->first();
                if ($managerRequest) {
                    $data['manager_request'] = [
                        'campaign_id' => $managerRequest->campaign_id,
                        'requester_id' => $managerRequest->requester_id,
                    ];
                }

                $managerChange = NotificationManagerChange::where('notification_id', $notification->id)->first();
                if ($managerChange) {
                    $data['campaign'] = [
                        'campaign_id' => $managerChange->campaign_id,
                    ];

                    $qs = http_build_query([
                        'search' => 'campaign#' . $managerChange->campaign_id,
                        'campaign_id' => $managerChange->campaign_id,
                    ]);
                    $data['url'] = '/admin/campaigns?' . $qs;
                }

                $notificationReport = NotificationReport::where('notification_id', $notification->id)->first();
                if ($notificationReport) {
                    $report = $notification->report()->with(['reportedCampaign', 'reportedComment'])->first();

                    $data['report'] = [
                        'report_id' => $notificationReport->report_id,
                        'reported_campaign_id' => $report?->reported_campaign_id,
                        'reported_comment_id' => $report?->reported_comment_id,
                    ];

                    $qs = http_build_query([
                        'status' => 'pending',
                        'search' => 'report#' . $notificationReport->report_id,
                        'report_id' => $notificationReport->report_id,
                    ]);
                    $data['url'] = '/admin/reports?' . $qs;
                }

                $notificationUpdate = NotificationUpdate::where('notification_id', $notification->id)->first();
                if ($notificationUpdate) {
                    $campaignUpdate = $notificationUpdate->campaignUpdate;
                    if ($campaignUpdate && $campaignUpdate->campaign) {
                        $data['campaign_update'] = [
                            'update_id' => $notificationUpdate->update_id,
                            'campaign_id' => $campaignUpdate->campaign_id,
                        ];
                        $data['url'] = '/campaigns/' . $campaignUpdate->campaign_id;
                    }
                }
                
                return $data;
            });

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => Auth::user()->notifications()->where('is_read', false)->count(),
        ]);
    }

    public function markAsRead($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Auth::user()->notifications()->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $notification->delete();

        return response()->json(['success' => true]);
    }
}
