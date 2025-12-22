@extends('layouts.app')

@section('title', 'My saved campaigns – Fundly')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('profile.show') }}" class="text-green-800 hover:text-green-900 flex items-center gap-2 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                    clip-rule="evenodd" />
            </svg>
            Back to Profile
        </a>
        <h1 class="text-3xl font-bold">My Saved Campaigns</h1>
    </div>

    <div class="mb-4 flex flex-wrap gap-2">
        <button onclick="filterCampaigns('all')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
            data-filter="all">
            All
        </button>
        <button onclick="filterCampaigns('active')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-filter="active">
            Active
        </button>
        <button onclick="filterCampaigns('completed')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-filter="completed">
            Completed
        </button>
        <button onclick="filterCampaigns('has-updates')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-filter="has-updates">
            Has Updates
        </button>
        <span class="border-l border-gray-300 mx-2"></span>
        <button onclick="sortCampaigns('newest')" 
            class="sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
            data-sort="newest">
            Newest First
        </button>
        <button onclick="sortCampaigns('oldest')" 
            class="sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-sort="oldest">
            Oldest First
        </button>
    </div>

    <div class="bg-white border border-gray-300 shadow rounded-lg">
        @if($bookmarkedCampaigns->isEmpty())
            <div class="p-8 text-center text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="h-16 w-16 mx-auto mb-4 text-gray-300">
                    <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                </svg>
                <p class="text-lg font-medium">No saved campaigns yet</p>
                <p class="text-sm mt-2">Click the bookmark icon on any campaign to save it here for quick access.</p>
            </div>
        @else
            <div class="divide-y divide-gray-200" id="campaigns-list">
                @foreach($bookmarkedCampaigns as $campaign)
                    <div class="campaign-item p-6 hover:bg-gray-50 transition-colors" 
                        data-status="{{ $campaign->status }}"
                        data-date="{{ $campaign->created_at->timestamp }}"
                        data-has-updates="{{ $campaign->updates->count() > 0 ? 'true' : 'false' }}">
                        <div class="flex items-start gap-4">
                            <div class="shrink-0">
                                @if($campaign->mediaItems && $campaign->mediaItems->isNotEmpty() && $campaign->mediaItems->first()->media)
                                    @if($campaign->mediaItems->first()->media->is_video)
                                        <video class="w-20 h-20 rounded object-cover" autoplay muted loop playsinline
                                            src="{{ $campaign->mediaItems->first()->media->getUrl() }}"></video>
                                    @else
                                        <img src="{{ $campaign->mediaItems->first()->media->getUrl() }}" 
                                            alt="{{ $campaign->title }}" 
                                            class="w-20 h-20 rounded object-cover">
                                    @endif
                                @else
                                    <div class="w-20 h-20 rounded bg-gray-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-4 mb-2">
                                    <div>
                                        <a href="{{ route('campaigns.show', $campaign) }}" 
                                            class="text-lg font-semibold text-gray-900 hover:text-green-800 transition-colors">
                                            {{ $campaign->title }}
                                        </a>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Created {{ $campaign->created_at->format('M d, Y') }}
                                        </p>
                                    </div>
                                    
                                    <div class="text-right shrink-0">
                                        @if ($campaign->status === 'active')
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                Active
                                            </span>
                                        @elseif ($campaign->status === 'completed')
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                Completed
                                            </span>
                                        @elseif ($campaign->status === 'suspended')
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-orange-100 text-orange-800 text-xs font-medium rounded">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                </svg>
                                                Suspended
                                            </span>
                                        @elseif ($campaign->status === 'canceled')
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                                Canceled
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded">
                                                {{ ucfirst($campaign->status) }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                <div class="mb-3">
                                    <div class="flex justify-between text-xs text-gray-600 mb-1">
                                        <span class="font-semibold text-gray-900">€{{ number_format($campaign->raised_amount, 2) }}</span>
                                        <span>of €{{ number_format($campaign->goal_amount, 2) }}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full" style="width: {{ min(100, ($campaign->raised_amount / $campaign->goal_amount) * 100) }}%"></div>
                                    </div>
                                </div>

                                <!-- Campaign Updates Section -->
                                @if($campaign->updates->count() > 0)
                                    <div class="mt-3 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                                        <div class="flex items-center gap-2 mb-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-600" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M18 3a1 1 0 00-1.447-.894L8.763 6H5a3 3 0 000 6h.28l1.771 5.316A1 1 0 008 18h1a1 1 0 001-1v-4.382l6.553 3.276A1 1 0 0018 15V3z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="text-sm font-semibold text-blue-800">Recent Updates</span>
                                        </div>
                                        <div class="space-y-2">
                                            @foreach($campaign->updates->take(2) as $update)
                                                <div class="text-sm">
                                                    <p class="text-gray-700 line-clamp-2">{{ $update->message }}</p>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ \Carbon\Carbon::parse($update->created_at)->diffForHumans() }}
                                                        @if($update->manager)
                                                            by {{ $update->manager->user->name ?? 'Manager' }}
                                                        @endif
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                        @if($campaign->updates->count() > 2)
                                            <a href="{{ route('campaigns.show', $campaign) }}" class="text-xs text-blue-600 hover:text-blue-800 mt-2 inline-block">
                                                View all updates →
                                            </a>
                                        @endif
                                    </div>
                                @endif

                                <!-- Action Buttons -->
                                <div class="flex items-center gap-4 mt-3">
                                    <a href="{{ route('campaigns.show', $campaign) }}" 
                                        class="text-sm text-green-800 hover:text-green-900 font-medium">
                                        View Campaign
                                    </a>
                                    @if ($campaign->status === 'active')
                                        <a href="{{ route('contributions.create', $campaign) }}" 
                                            class="text-sm text-green-800 hover:text-green-900 font-medium">
                                            Donate Now
                                        </a>
                                    @endif
                                    <form method="POST" 
                                        class="bookmark-form inline-flex" 
                                        action="{{ route('campaigns.removeBookmark', $campaign->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bookmark-button text-sm text-red-600 hover:text-red-800 font-medium">
                                            Remove from Saved
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
let currentFilter = 'all';
let currentSort = 'newest';

function filterCampaigns(filter) {
    currentFilter = filter;
    applyFiltersAndSort();
    updateFilterButtons();
}

function sortCampaigns(sort) {
    currentSort = sort;
    applyFiltersAndSort();
    updateSortButtons();
}

function applyFiltersAndSort() {
    const items = document.querySelectorAll('.campaign-item');
    const list = document.getElementById('campaigns-list');
    
    const itemsArray = Array.from(items);
    
    itemsArray.sort((a, b) => {
        const dateA = parseInt(a.dataset.date);
        const dateB = parseInt(b.dataset.date);
        return currentSort === 'newest' ? dateB - dateA : dateA - dateB;
    });
    
    itemsArray.forEach(item => list.appendChild(item));
    
    items.forEach(item => {
        const status = item.dataset.status;
        const hasUpdates = item.dataset.hasUpdates === 'true';
        let show = false;
        
        switch(currentFilter) {
            case 'all':
                show = true;
                break;
            case 'active':
                show = status === 'active';
                break;
            case 'completed':
                show = status === 'completed';
                break;
            case 'has-updates':
                show = hasUpdates;
                break;
        }
        
        item.style.display = show ? '' : 'none';
    });
}

function updateFilterButtons() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        if (btn.dataset.filter === currentFilter) {
            btn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            btn.classList.add('bg-green-800', 'text-white');
        } else {
            btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            btn.classList.remove('bg-green-800', 'text-white');
        }
    });
}

function updateSortButtons() {
    document.querySelectorAll('.sort-btn').forEach(btn => {
        if (btn.dataset.sort === currentSort) {
            btn.classList.remove('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            btn.classList.add('bg-green-800', 'text-white');
        } else {
            btn.classList.add('bg-gray-200', 'text-gray-700', 'hover:bg-gray-300');
            btn.classList.remove('bg-green-800', 'text-white');
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    updateFilterButtons();
    updateSortButtons();
    
    document.querySelectorAll('.bookmark-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const url = this.action;
            const button = this.querySelector('.bookmark-button');
            const campaignItem = this.closest('.campaign-item');
            
            button.disabled = true;
            button.textContent = 'Removing...';
            
            sendAjaxRequest('POST', url, { _method: 'DELETE' }, (data) => {
                if (data.success) {
                    campaignItem.style.transition = 'opacity 0.3s, transform 0.3s';
                    campaignItem.style.opacity = '0';
                    campaignItem.style.transform = 'translateX(-20px)';
                    
                    setTimeout(() => {
                        campaignItem.remove();
                        
                        const remainingItems = document.querySelectorAll('.campaign-item');
                        if (remainingItems.length === 0) {
                            document.getElementById('campaigns-list').innerHTML = `
                                <div class="p-8 text-center text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="h-16 w-16 mx-auto mb-4 text-gray-300">
                                        <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                                    </svg>
                                    <p class="text-lg font-medium">No saved campaigns yet</p>
                                    <p class="text-sm mt-2">Click the bookmark icon on any campaign to save it here for quick access.</p>
                                </div>
                            `;
                        }
                    }, 300);
                } else {
                    button.disabled = false;
                    button.textContent = 'Remove from Saved';
                    alert(data.message || 'Failed to remove bookmark');
                }
            });
        });
    });
});
</script>
@endsection