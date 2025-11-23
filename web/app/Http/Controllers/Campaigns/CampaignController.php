<?php

namespace App\Http\Controllers\Campaigns;
use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use DB;
use Storage;
use App\Enums\MediaContext;
use App\Models\CampaignMedia;
use App\Models\Media;
use App\Models\CampaignManager;
use App\Models\CampaignUpdate;
use App\Models\Notification;
use App\Models\NotificationUpdate;
use App\Http\Requests\StoreCampaignRequest;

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
            'follows' => ['nullable'],
        ]);
    
        $search = $request->search;
        $categoryId = $request->category;
        $status = $request->status;
        $sort = $request->sort ?? 'newest';
    
        $categories = Category::orderBy('name')->get();
    
        $campaigns = Campaign::query()
            ->with(['creator', 'mediaItems.media'])
            ->when($search, function ($query, $search) {
                $query
                    ->whereRaw("search_vectors @@ plainto_tsquery('english', ?)", [$search])
                    ->orderByRaw("ts_rank(search_vectors, plainto_tsquery('english', ?)) DESC", [$search]);
            })
            ->when($categoryId, fn($q) => $q->where('category_id', $categoryId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($request->has('follows') && Auth::check(), function ($q) {
                $q->whereIn('id', Auth::user()->followedCampaigns()->pluck('campaign_id'));
            })
            ->when($sort, function ($query, $sort) {
                switch ($sort) {
                    case 'oldest':
                        $query->orderBy('created_at');
                        break;
                    case 'goal':
                        $query->orderByDesc('goal_amount');
                        break;
                    case 'raised':
                        $query->orderByDesc('raised_amount');
                        break;
                    case 'ending':
                        $query->orderBy('deadline');
                        break;
                    default:
                        $query->orderByDesc('created_at');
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
        $categories = Category::orderBy('name')->get();
        return view('pages.campaigns.create', compact('categories'));
    }

    /**
     * Store new campaign.
     */
    public function store(StoreCampaignRequest $request)
    {
        DB::beginTransaction();

        try {
            $campaign = Campaign::create([
                'creator_id' => auth()->id(),
                'category_id' => $request->category_id,
                'title' => $request->title,
                'description' => $request->description,
                'goal_amount' => $request->goal_amount,
                'raised_amount' => 0,
                'deadline' => $request->deadline,
            ]);

            CampaignManager::create([
                'campaign_id' => $campaign->id,
                'user_id' => auth()->id(),
                'is_creator' => true,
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

            return redirect()->route('campaigns.show', $campaign)
                ->withSuccess('Campaign created successfully!');

        } catch (ValidationException $e) {
            DB::rollBack();
            throw $e;

        } catch (\Throwable $e) {
            DB::rollBack();
            // Log full exception for debugging
            error_log('Campaign creation failed: '.$e->getMessage());
            
            return redirect()->back()
                ->withErrors(['campaign_error' => 'Could not create campaign. Please try again.'])
                ->withInput();
        }
    }

    /**
     * Edit form.
     */
    public function edit(Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $categories = Category::orderBy('name')->get();
        return view('pages.campaigns.edit', compact('campaign', 'categories'));
    }

    /**
     * Update campaign.
     */
    public function update(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $request->validate([
             'title' => ['required', 'string', 'max:255'],
             'description' => ['required', 'string'],
             'category_id' => ['nullable', 'integer', 'exists:categories,id'],
             'removed_media_ids' => ['nullable', 'array'],
             'removed_media_ids.*' => ['string', 'exists:media,id'],
             'media_order' => ['nullable', 'array'],
             'media_order.*' => ['string'],
             'media' => ['nullable', 'array'],
             'media.*' => [
                'file',
                'mimes:jpg,jpeg,png,webp,gif,mp4,avi,mov,mkv,quicktime,webm',
             ],
         ]);


        DB::beginTransaction();

        try {

            //Update basic campaign fields
            $campaign->update([
                'title' => $request->title,
                'description' => $request->description,
                'category_id' => $request->category_id,
            ]);

            //Remove selected media
            $removedIds = [];
            if ($request->filled('removed_media_ids')) {
                foreach ($request->removed_media_ids as $mediaId) {
                    $media = Media::find($mediaId);

                    if ($media) {
                        if (Storage::disk('public')->exists($media->relative_path)) {
                            Storage::disk('public')->delete($media->relative_path);
                        }

                        CampaignMedia::where('media_id', $mediaId)->delete();

                        $media->delete();
                        $removedIds[] = $mediaId;
                    }
                }
            }

            // Process combined order (media_order contains either existing media ids or uids for new files)
            $uploadedFiles = $request->file('media') ?? [];
            $newIndex = 0;
            $order = 0;

            if ($request->filled('media_order')) {
                foreach ($request->media_order as $entry) {
                    // uid_* => new file placeholder
                    if (is_string($entry) && str_starts_with($entry, 'uid_')) {
                        if (isset($uploadedFiles[$newIndex])) {
                            $uploaded = Media::upload($uploadedFiles[$newIndex], MediaContext::CAMPAIGN);

                            CampaignMedia::create([
                                'campaign_id' => $campaign->id,
                                'media_id' => $uploaded->id,
                                'display_order' => $order++,
                            ]);
                            $newIndex++;
                        }
                        else {
                            continue;
                        }
                    }
                    else {
                        if (in_array($entry, $removedIds, true)) {
                            continue;
                        }

                        CampaignMedia::where('campaign_id', $campaign->id)
                            ->where('media_id', $entry)
                            ->update(['display_order' => $order++]);
                    }
                }

                while (isset($uploadedFiles[$newIndex])) {
                    $uploaded = Media::upload($uploadedFiles[$newIndex], MediaContext::CAMPAIGN);
                    CampaignMedia::create([
                        'campaign_id' => $campaign->id,
                        'media_id' => $uploaded->id,
                        'display_order' => $order++,
                    ]);
                    $newIndex++;
                }
            }
            else {
                $existingCount = $campaign->mediaItems()->count();

                if ($request->filled('existing_media_order')) {
                    $ord = 0;
                    foreach ($request->existing_media_order as $mediaId) {
                        if (in_array($mediaId, $removedIds, true)) {
                            continue;
                        }
                        CampaignMedia::where('campaign_id', $campaign->id)
                            ->where('media_id', $mediaId)
                            ->update(['display_order' => $ord++]);
                    }
                    $existingCount = $ord;
                }

                if ($request->hasFile('media')) {
                    $displayOrder = $existingCount;
                    foreach ($request->file('media') as $file) {
                        $uploaded = Media::upload($file, MediaContext::CAMPAIGN);

                        CampaignMedia::create([
                            'campaign_id' => $campaign->id,
                            'media_id' => $uploaded->id,
                            'display_order' => $displayOrder++,
                        ]);
                    }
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

        return redirect()->route('campaigns.show', $campaign)
            ->withSuccess('Campaign updated successfully!');
    }

    /**
     * Delete campaign.
     */
    public function destroy(Campaign $campaign)
    {
        $this->authorize('delete', $campaign);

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

    public function createUpdate(Request $request, Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        DB::beginTransaction();

        try {
            $userId = auth()->id();

            $managerId = CampaignManager::where('campaign_id', $campaign->id)
                ->where('user_id', $userId)
                ->value('id');

            $update = CampaignUpdate::create([
                'campaign_id' => $campaign->id,
                'manager_id' => $managerId,
                'message' => $request->message,
                'created_at' => now(),
            ]);

            $message = 'Update on "' . $campaign->title . '": ' . $request->message;

            $followerIds = $campaign->followers()
                ->pluck('id')
                ->filter(fn($id) => $id !== $userId)
                ->all();

            foreach ($followerIds as $followerId) {
                $notification = Notification::create([
                    'user_id' => $followerId,
                    'message' => $message,
                    'is_read' => false,
                    'created_at' => now(),
                ]);
                
                NotificationUpdate::create([
                    'notification_id' => $notification->id,
                    'update_id' => $update->id,
                ]);
            }

            DB::commit();

        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withErrors(['notify_error' => 'Could not notify followers.'])
                ->withInput();
        }

        return redirect()->route('campaigns.show', $campaign)
            ->withSuccess('Followers notified successfully about the update!');
    }
}
