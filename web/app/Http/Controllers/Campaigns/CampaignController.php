<?php

namespace App\Http\Controllers\Campaigns;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\Category;
use DB;
use Storage;
use App\Enums\MediaContext;
use App\Models\CampaignMedia;
use App\Models\Media;
class CampaignController extends Controller
{
    /**
     * Home page + search.
     */
    public function index(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'string', 'in:active,suspended,canceled,completed'],
            'sort' => ['nullable', 'string', 'in:newest,oldest,goal,raised,ending'],
        ]);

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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'string'],
            'goal_amount' => ['required', 'numeric', 'min:1'],
            'deadline' => ['required', 'date', 'after:today'],
            'media' => ['nullable', 'array'],
            'media.*' => ['file'],
        ]);

        DB::beginTransaction();

        try {
            $campaign = Campaign::create([
                'creator_id' => Auth::id(),
                'category_id' => $request->category_id,
                'title' => $request->title,
                'description' => $request->description,
                'goal_amount' => $request->goal_amount,
                'raised_amount' => 0,
                'deadline' => $request->deadline,
            ]);

            if ($request->hasFile('media')) {
                $displayOrder = 0;
                foreach ($request->file('media') as $file) {
                    $media = Media::upload($file, MediaContext::CAMPAIGN);
                    CampaignMedia::create([
                        'campaign_id' => $campaign->id,
                        'media_id' => $media->id,
                        'display_order' => $displayOrder++,
                    ]);
                }
            }

            DB::commit();

        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e; // let Laravel show proper validation errors

        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['campaign_error' => 'Could not create campaign. Please try again.'])
                ->withInput();
        }

        return redirect()->route('pages.campaigns.show', $campaign)
            ->withSuccess('Campaign created successfully!');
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
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'goal_amount' => ['required', 'numeric', 'min:1'],
            'deadline' => ['required', 'date', 'after:today'],
            'removed_media_ids' => ['nullable', 'array'],
            'removed_media_ids.*' => ['string', 'exists:media,id'],
            'media' => ['nullable', 'array'],
            'media.*' => ['file'],
        ]);


        DB::beginTransaction();

        try {

            //Update basic campaign fields
            $campaign->update([
                'title' => $request->title,
                'description' => $request->description,
                'goal_amount' => $request->goal_amount,
                'deadline' => $request->deadline,
            ]);

            //Remove selected media
            if ($request->filled('removed_media_ids')) {
                foreach ($request->removed_media_ids as $mediaId) {
                    $media = Media::find($mediaId);

                    if ($media) {
                        if (Storage::disk('public')->exists($media->relative_path)) {
                            Storage::disk('public')->delete($media->relative_path);
                        }

                        CampaignMedia::where('media_id', $mediaId)->delete();

                        $media->delete();
                    }
                }
            }

            //Add new uploaded media
            if ($request->hasFile('media')) {
                $displayOrder = $campaign->mediaItems()->max('display_order') + 1 ?? 1;

                foreach ($request->file('media') as $file) {
                    $uploaded = Media::upload($file, MediaContext::CAMPAIGN);

                    CampaignMedia::create([
                        'campaign_id' => $campaign->id,
                        'media_id' => $uploaded->id,
                        'display_order' => $displayOrder++,
                    ]);
                }
            }

            DB::commit();

        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;

        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withErrors(['campaign_error' => 'Could not update campaign. Please try again.'])
                ->withInput();
        }

        return redirect()->route('pages.campaigns.show', $campaign)
            ->withSuccess('Campaign updated successfully!');
    }

    /**
     * Delete campaign.
     */
    public function destroy(Campaign $campaign)
    {
        DB::beginTransaction();

        try {
            //Delete all associated media files + rows
            foreach ($campaign->mediaItems as $item) {
                $media = $item->media;

                if ($media) {
                    // Delete file
                    if (Storage::disk('public')->exists($media->relative_path)) {
                        Storage::disk('public')->delete($media->relative_path);
                    }

                    // Delete media row
                    $media->delete();
                }

                // Delete campaign_media row
                $item->delete();
            }

            $campaign->delete();

            DB::commit();

        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withErrors(['campaign_error' => 'Could not delete campaign. Please try again.']);
        }

        return redirect()->route('home')
            ->withSuccess('Campaign deleted successfully!');
    }

}