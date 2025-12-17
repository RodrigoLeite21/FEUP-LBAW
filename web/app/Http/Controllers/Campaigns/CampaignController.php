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
use App\Models\Comment;
use App\Models\Notification;
use App\Models\NotificationUpdate;
use App\Models\NotificationManagerRequest;
use App\Models\NotificationManagerChange;
use App\Models\NotificationManagerResponse;
use App\Models\NotificationCampaignDeletion;
use App\Http\Requests\StoreCampaignRequest;
use Carbon\Carbon;
use App\Models\User;

class CampaignController extends Controller
{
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
        $status = $request->status ?? 'active';
        $sort = $request->sort ?? 'newest';
    
        $categories = Category::orderBy('name')->get();
    
        $campaigns = $this->getCampaignsQuery($request)
            ->where('is_deleted', false)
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

    public function api(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['nullable', 'string', 'in:active,suspended,canceled,completed'],
            'sort' => ['nullable', 'string', 'in:newest,oldest,goal,raised,ending'],
            'follows' => ['nullable'],
        ]);

        $campaigns = $this->getCampaignsQuery($request)
            ->paginate(12)
            ->withQueryString();

        $campaignsHtml = '';
        if ($campaigns->count() > 0) {
            foreach ($campaigns as $campaign) {
                $campaignsHtml .= view('partials._campaign-card', compact('campaign'))->render();
            }
        } else {
            $campaignsHtml = '<div class="col-span-full text-left text-gray-500 text-sm"><p>No results match your filters, try adjusting them.</p></div>';
        }

        $paginationHtml = $campaigns->links('vendor.pagination.tailwind')->toHtml();

        return response()->json([
            'campaigns_html' => $campaignsHtml,
            'pagination_html' => $paginationHtml,
            'total' => $campaigns->total(),
        ]);
    }

    private function getCampaignsQuery(Request $request)
    {
        $search = $request->search;
        $categoryId = $request->category;
        $status = $request->status ?? 'active';
        $sort = $request->sort ?? 'newest';

        return Campaign::query()
            ->with(['creator', 'mediaItems.media', 'category'])
            ->when(Auth::check(), fn($q) => $q->whereDoesntHave('managers', fn($m) => $m->where('user_id', Auth::id())))
            ->whereNotIn('status', ['suspended', 'canceled'])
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
            });
    }
    
    public function show(Campaign $campaign)
    {
        $campaign->load([
            'creator',
            'mediaItems.media',
            'updates.manager.user',
            'comments' => function($query) {
                $query->orderBy('created_at', 'desc')->with('user');
            },
        ]);

        $hasPendingRequest = false;
        if (auth()->check()) {
            $hasPendingRequest = NotificationManagerRequest::where('campaign_id', $campaign->id)
                ->where('requester_id', auth()->id())
                ->whereHas('notification', function($query) {
                    $query->where('is_read', false);
                })
                ->exists();
        }

        $contributions = $campaign->contributions()
            ->whereNotIn('id', function($query) {
                $query->select('contribution_id')->from('refunds');
            })
            ->with('user')
            ->get();

        return view('pages.campaigns.show', compact('campaign', 'hasPendingRequest', 'contributions'));
    }

    public function create()
    {
        $this->authorize('create', Campaign::class);
        $categories = Category::orderBy('name')->get();
        return view('pages.campaigns.create', compact('categories'));
    }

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
            error_log('Campaign creation failed: '.$e->getMessage());
            
            return redirect()->back()
                ->withErrors(['campaign_error' => 'Could not create campaign. Please try again.'])
                ->withInput();
        }
    }

    public function edit(Campaign $campaign)
    {
        $this->authorize('update', $campaign);

        $categories = Category::orderBy('name')->get();
        return view('pages.campaigns.edit', compact('campaign', 'categories'));
    }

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
            $campaign->update([
                'title' => $request->title,
                'description' => $request->description,
                'category_id' => $request->category_id,
            ]);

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

            // media_order mixes existing media IDs with uid_* placeholders for newly uploaded files.
            $uploadedFiles = $request->file('media') ?? [];
            $newIndex = 0;
            $order = 0;

            if ($request->filled('media_order')) {
                foreach ($request->media_order as $entry) {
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

            $followers = $campaign->followers()->pluck('id')->all();
            $managers = $campaign->managers()->where('is_creator', false)->pluck('user_id')->all();
            $receivers = array_unique(array_merge($followers, $managers));

            $message = 'The campaign "' . $campaign->title . '" has been deleted.';
            foreach ($receivers as $userId) {
                $notification = Notification::create([
                    'user_id' => $userId,
                    'message' => $message,
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                NotificationCampaignDeletion::create([
                    'notification_id' => $notification->id,
                    'campaign_id' => $campaign->id,
                ]);
            }

            $campaign->followers()->detach();
            $campaign->managers()->delete();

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
                ->filter(fn($id) => $id !== $userId);

            $bookmarkedUserIds = $campaign->bookmarkedBy()
                ->pluck('id')
                ->filter(fn($id) => $id !== $userId);

            $usersToNotify = $followerIds->merge($bookmarkedUserIds)->unique()->all();

            foreach ($usersToNotify as $notifyUserId) {
                $notification = Notification::create([
                    'user_id' => $notifyUserId,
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
            ->withSuccess('Update posted and users notified successfully!');
    }
    
    public function requestManager(Campaign $campaign)
    {
        $user = auth()->user();
        
        if ($user->isManager($campaign)) {
            return redirect()->route('campaigns.show', $campaign)
                ->withErrors(['error' => 'You are already a manager of this campaign.']);
        }
        
        $existingRequest = NotificationManagerRequest::where('campaign_id', $campaign->id)
            ->where('requester_id', $user->id)
            ->whereHas('notification', function($query) {
                $query->where('is_read', false);
            })
            ->first();
            
        if ($existingRequest) {
            return redirect()->route('campaigns.show', $campaign)
                ->withErrors(['error' => 'You have already sent a manager request for this campaign.']);
        }
        
        DB::beginTransaction();
        
        try {
            $message = $user->name . ' has requested to become a manager of your campaign "' . $campaign->title . '".';
            
            $notification = Notification::create([
                'user_id' => $campaign->creator_id,
                'message' => $message,
                'is_read' => false,
                'created_at' => now(),
            ]);
            
            NotificationManagerRequest::create([
                'notification_id' => $notification->id,
                'campaign_id' => $campaign->id,
                'requester_id' => $user->id,
            ]);
            
            DB::commit();
            
            return redirect()->route('campaigns.show', $campaign)
                ->with('success', 'Your manager request has been sent to the campaign creator.');
                
        } catch (\Throwable $e) {
            DB::rollBack();
            
            return redirect()->route('campaigns.show', $campaign)
                ->withErrors(['error' => 'Could not send manager request. Please try again.']);
        }
    }
    
    public function acceptManagerRequest(Campaign $campaign, $userId)
    {
        if (auth()->id() !== $campaign->creator_id) {
            return redirect()->back()
                ->withErrors(['error' => 'Only the campaign creator can accept manager requests.']);
        }
        
        DB::beginTransaction();
        
        try {
            $user = \App\Models\User::findOrFail($userId);
            
            if ($user->isManager($campaign)) {
                return redirect()->back()
                    ->withErrors(['error' => 'This user is already a manager.']);
            }
            
            $managerRequest = NotificationManagerRequest::where('campaign_id', $campaign->id)
                ->where('requester_id', $userId)
                ->first();
                
            if (!$managerRequest) {
                return redirect()->back()
                    ->withErrors(['error' => 'Manager request not found.']);
            }
            
            CampaignManager::create([
                'campaign_id' => $campaign->id,
                'user_id' => $userId,
                'is_creator' => false,
            ]);

            if ($campaign->followers()->where('users.id', $userId)->exists()) {
                $campaign->followers()->detach($userId);
            }
            
            $managerRequest->notification->delete();
            
            $message = 'Your request to manage "' . $campaign->title . '" has been accepted!';
            $notification = Notification::create([
                'user_id' => $userId,
                'message' => $message,
                'is_read' => false,
                'created_at' => now(),
            ]);

            NotificationManagerResponse::create([
                'notification_id' => $notification->id,
                'campaign_id' => $campaign->id,
                'is_accepted' => true,
            ]);
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Manager request accepted successfully.');
                
        } catch (\Throwable $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['error' => 'Could not accept manager request. Please try again.']);
        }
    }
    
    public function rejectManagerRequest(Campaign $campaign, $userId)
    {
        if (auth()->id() !== $campaign->creator_id) {
            return redirect()->back()
                ->withErrors(['error' => 'Only the campaign creator can reject manager requests.']);
        }
        
        DB::beginTransaction();
        
        try {
            $managerRequest = NotificationManagerRequest::where('campaign_id', $campaign->id)
                ->where('requester_id', $userId)
                ->first();
                
            if (!$managerRequest) {
                return redirect()->back()
                    ->withErrors(['error' => 'Manager request not found.']);
            }
            
            $managerRequest->notification->delete();
            
            $user = \App\Models\User::findOrFail($userId);
            $message = 'Your request to manage "' . $campaign->title . '" has been declined.';
            $notification = Notification::create([
                'user_id' => $userId,
                'message' => $message,
                'is_read' => false,
                'created_at' => now(),
            ]);

            NotificationManagerResponse::create([
                'notification_id' => $notification->id,
                'campaign_id' => $campaign->id,
                'is_accepted' => false,
            ]);
            
            DB::commit();
            
            return redirect()->back()
                ->with('success', 'Manager request rejected.');
                
        } catch (\Throwable $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->withErrors(['error' => 'Could not reject manager request. Please try again.']);
        }
    }

    public function storeComment(Request $request, Campaign $campaign)
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $now = Carbon::now();
        $comment = $campaign->comments()->create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $comment->load('user');
        $comment->refresh();

        if ($request->wantsJson()) {
            $html = view('partials.comment', [
                'comment' => $comment,
                'isOwner' => true
            ])->render();

            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully.',
                'html' => $html
            ]);
        }

        return redirect()->back()
            ->with('success', 'Comment added successfully.');
    }

    public function updateComment(Request $request, $commentId)
    {
        $comment = Comment::findOrFail($commentId);
        
        if ($comment->user_id !== auth()->id()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action.'
                ], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'content' => ['required', 'string', 'max:1000'],
        ]);

        $comment->update([
            'content' => $validated['content'],
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment updated successfully.'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Comment updated successfully.');
    }

    public function destroyComment(Request $request, $commentId)
    {
        $comment = Comment::findOrFail($commentId);
        
        if ($comment->user_id !== auth()->id()) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action.'
                ], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        $comment->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully.'
            ]);
        }

        return redirect()->back()
            ->with('success', 'Comment deleted successfully.');
    }

    public function userSearch(Request $request)
    {
        $query = $request->input('query');
        $exclude = json_decode($request->input('exclude', '[]'), true);

        $exclude[] = $request->user()->id;

        $lowerq = mb_strtolower($query);

        $users = User::where(function($q) use ($lowerq) {
                $q->whereRaw('LOWER(name) LIKE ?', "%{$lowerq}%")
                ->orWhereRaw('LOWER(username) LIKE ?', "%{$lowerq}%");
            })
            ->whereNotIn('id', $exclude)
            ->where('is_admin', false)
            ->limit(10)
            ->with('profilePicture')
            ->get()
            ->map(function($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'username' => $u->username,
                    'profile_url' => $u->profilePicture ? Storage::url($u->profilePicture->relative_path) : null,
                ];
            });

        return response()->json($users);
    }

    public function manageTeam(Request $request, Campaign $campaign)
    {
        $this->authorize('manageTeam', $campaign);

        $request->validate([
            'listed_managers_ids' => ['nullable', 'array'],
            'listed_managers_ids.*' => ['integer', 'exists:users,id'],
        ]);

        DB::beginTransaction();

        try {
            $newList = $request->input('listed_managers_ids', []);

            if (!in_array($campaign->creator_id, $newList, true)) {
                $newList[] = $campaign->creator_id;
            }

            $existing = $campaign->managers()->pluck('user_id')->map(fn($v) => (int)$v)->all();

            $add = array_diff($newList, $existing);
            foreach ($add as $userId) {
                if (!$campaign->managers()->where('user_id', $userId)->exists()) {
                    CampaignManager::create([
                        'campaign_id' => $campaign->id,
                        'user_id' => $userId,
                        'is_creator' => false,
                    ]);

                    if ($campaign->followers()->where('users.id', $userId)->exists()) {
                        $campaign->followers()->detach($userId);
                    }
                    
                    $notification = Notification::create([
                        'user_id' => $userId,
                        'message' => 'You have been added as a manager to the campaign "' . $campaign->title . '".',
                        'is_read' => false,
                        'created_at' => now(),
                    ]);

                    NotificationManagerChange::create([
                        'notification_id' => $notification->id,
                        'campaign_id' => $campaign->id,
                    ]);
                }
            }

            $remove = array_diff($existing, $newList);
            if (!empty($remove)) {
                $campaign->managers()
                    ->whereIn('user_id', $remove)
                    ->where('is_creator', false)
                    ->delete();
            }

            foreach ($remove as $userId) {
                $notification = Notification::create([
                    'user_id' => $userId,
                    'message' => 'You are no longer a manager of the campaign "' . $campaign->title . '".',
                    'is_read' => false,
                    'created_at' => now(),
                ]);

                NotificationManagerChange::create([
                    'notification_id' => $notification->id,
                    'campaign_id' => $campaign->id,
                ]);
            }

        DB::commit();

        }
        catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withErrors(['team_error' => 'Could not update campaign team. Please try again.'])
                ->withInput();
        }

        return redirect()->route('campaigns.show', $campaign)
            ->withSuccess('Campaign team updated successfully!');        
    }
}
