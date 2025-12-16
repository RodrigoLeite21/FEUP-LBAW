<?php

namespace App\Http\Controllers\Contributions;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Contribution;
use App\Models\Notification;
use App\Models\NotificationContribution;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreContributionRequest;

class ContributionController extends Controller
{
    public function index()
    {
        $contributions = Auth::user()
            ->contributions()
            ->with(['campaign', 'refund'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($contributions);
    }
    
    public function create($campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);

        if ($campaign->hasManager(Auth::id())) {
            return redirect()
                ->route('campaigns.show', $campaign->id)
                ->withErrors(['error' => 'Managers cannot contribute to their own campaign.']);
        }

        return view('pages.contributions.create', [
            'campaign' => $campaign,
        ]);
    }

    public function store(StoreContributionRequest $request, $campaignId)
    {
        $campaign = Campaign::findOrFail($campaignId);

        if ($campaign->hasManager(Auth::id())) {
            return redirect(route('campaigns.show', $campaign->id))
                ->withErrors(['error' => 'Managers cannot contribute to their own campaign.'])
                ->withInput();
        }

        $remaining = $campaign->goal_amount - $campaign->raised_amount;
        if ($request->amount > $remaining) {
            return redirect()
                ->back()
                ->withErrors(['amount' => 'Contribution cannot exceed the remaining goal amount of €' . number_format($remaining, 2) . '.'])
                ->withInput();
        }

        try {
            $contribution = Contribution::create([
                'campaign_id'  => $campaign->id,
                'user_id'      => Auth::id(),
                'amount'       => $request->amount,
                'is_anonymous' => $request->boolean('is_anonymous'),
            ]);

            $managerIds = $campaign->managers()->pluck('user_id')->map(fn ($v) => (int) $v)->all();
            $recipientIds = array_values(array_unique(array_merge([$campaign->creator_id], $managerIds)));

            $message = sprintf(
                'Your campaign "%s" received a new contribution of €%0.2f.',
                $campaign->title,
                $contribution->amount
            );

            foreach ($recipientIds as $userId) {
                $notification = Notification::create([
                    'user_id'    => $userId,
                    'message'    => $message,
                    'is_read'    => false,
                    'created_at' => now(),
                ]);

                NotificationContribution::create([
                    'notification_id' => $notification->id,
                    'contribution_id' => $contribution->id,
                ]);
            }

            return redirect()
                ->route('campaigns.show', $campaign->id)
                ->with('success', 'Thank you for your contribution!');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withErrors(['error' => 'Could not process your contribution. Please try again.'])
                ->withInput();
        }
    }
}
