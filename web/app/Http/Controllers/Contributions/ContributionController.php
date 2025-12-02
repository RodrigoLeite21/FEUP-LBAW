<?php

namespace App\Http\Controllers\Contributions;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Contribution;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreContributionRequest;

class ContributionController extends Controller
{
    public function index()
    {
        $contributions = Auth::user()
            ->contributions()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc');

        return response()->json([
            'contributions' => $contributions
        ]);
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
            Contribution::create([
                'campaign_id' => $campaign->id,
                'user_id' => Auth::id(),
                'amount' => $request->amount,
                'is_anonymous' => $request->boolean('is_anonymous'),
            ]);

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
