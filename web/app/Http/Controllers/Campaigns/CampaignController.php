<?php

namespace App\Http\Controllers\Campaigns;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
class CampaignController extends Controller
{
    /**
     * Home page + search.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $categoryId = $request->category;
        $status = $request->status;
        $sort = $request->sort ?? 'newest';

        $categories = Category::orderBy('name')->get();

        $campaigns = Campaign::query()
            ->with(['creator', 'mediaItems.media'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'ILIKE', "%{$search}%")
                        ->orWhere('description', 'ILIKE', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($sort, function ($query, $sort) {
                switch ($sort) {
                    case 'oldest':
                        $query->orderBy('created_at', 'asc');
                        break;
                    case 'goal':
                        $query->orderBy('goal_amount', 'desc');
                        break;
                    case 'raised':
                        $query->orderBy('raised_amount', 'desc');
                        break;
                    case 'ending':
                        $query->orderBy('deadline', 'asc');
                        break;
                    default: // newest
                        $query->orderBy('created_at', 'desc');
                }
            })
            ->paginate(12)
            ->withQueryString();

        return view('pages.campaigns.index', compact(
            'campaigns',
            'search',
            'status',
            'sort',
            'categories'
        ));
    }

    /**
     * Show one campaign.
     */
    public function show(Campaign $campaign)
    {
        $campaign->load([
            'creator',
            'mediaItems.media',
            'updates.manager.user',
        ]);

        return view('pages.campaigns.show', compact('campaign'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('pages.campaigns.create');
    }

    /**
     * Store new campaign.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'goal_amount' => 'required|numeric|min:1',
            'deadline' => 'required|date|after:today',
        ]);

        $campaign = Campaign::create([
            'creator_id' => Auth::id(),
            'category_id' => null,
            'title' => $request->title,
            'description' => $request->description,
            'goal_amount' => $request->goal_amount,
            'raised_amount' => 0,
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('pages.campaigns.show', $campaign);
    }

    /**
     * Edit form.
     */
    public function edit(Campaign $campaign)
    {
        return view('pages.campaigns.edit', compact('campaign'));
    }

    /**
     * Update campaign.
     */
    public function update(Request $request, Campaign $campaign)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'goal_amount' => 'required|numeric|min:1',
            'deadline' => 'required|date|after:today',
        ]);

        $campaign->update($request->all());

        return redirect()->route('pages.campaigns.show', $campaign);
    }

    /**
     * Delete campaign.
     */
    public function destroy(Campaign $campaign)
    {
        $campaign->delete();

        return redirect()->route('home');
    }
}