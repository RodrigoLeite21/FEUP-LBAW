@extends('layouts.app')

@section('title', 'Contribution history – Fundly')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('profile.show') }}" class="text-green-800 hover:text-green-900 flex items-center gap-2 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Back to Profile
        </a>
        <h1 class="text-3xl font-bold">Contribution History</h1>
    </div>

    <div class="mb-4 flex flex-wrap gap-2">
        <button onclick="filterContributions('all')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
            data-filter="all">
            All
        </button>
        <button onclick="filterContributions('active')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-filter="active">
            Active
        </button>
        <button onclick="filterContributions('refunded')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-filter="refunded">
            Refunded
        </button>
        <span class="border-l border-gray-300 mx-2"></span>
        <button onclick="sortContributions('newest')" 
            class="sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
            data-sort="newest">
            Newest First
        </button>
        <button onclick="sortContributions('oldest')" 
            class="sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-sort="oldest">
            Oldest First
        </button>
    </div>

    <div class="bg-white border border-gray-300 shadow rounded-lg">
        @if($contributions->isEmpty())
            <div class="p-8 text-center text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-lg font-medium">No contributions yet</p>
                <p class="text-sm mt-2">Start supporting campaigns to see your contribution history here.</p>
            </div>
        @else
            <div class="divide-y divide-gray-200" id="contributions-list">
                @foreach($contributions as $contribution)
                    @if($contribution->campaign)
                    <div class="contribution-item p-6 hover:bg-gray-50 transition-colors" 
                        data-status="{{ $contribution->refund ? 'refunded' : 'active' }}"
                        data-date="{{ $contribution->created_at->timestamp }}">
                        <div class="flex items-start gap-4">
                            <div class="shrink-0">
                                @if($contribution->campaign->mediaItems && $contribution->campaign->mediaItems->isNotEmpty() && $contribution->campaign->mediaItems->first()->media)
                                    @if($contribution->campaign->mediaItems->first()->media->is_video)
                                        <video class="w-20 h-20 rounded object-cover" autoplay muted loop playsinline
                                            src="{{ $contribution->campaign->mediaItems->first()->media->getUrl() }}"></video>
                                    @else
                                        <img src="{{ $contribution->campaign->mediaItems->first()->media->getUrl() }}" 
                                            alt="{{ $contribution->campaign->title }}" 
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
                                        @if(!$contribution->campaign->is_deleted)
                                            <a href="{{ route('campaigns.show', $contribution->campaign) }}" 
                                                class="text-lg font-semibold text-gray-900 hover:text-green-800 transition-colors">
                                                {{ $contribution->campaign->title }}
                                            </a>
                                        @else
                                            <span class="text-lg font-semibold text-gray-900">
                                                {{ $contribution->campaign->title }}
                                            </span>
                                        @endif
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ \Carbon\Carbon::parse($contribution->created_at)->format('M d, Y') }}
                                        </p>
                                    </div>
                                    
                                    <div class="text-right shrink-0">
                                        <div class="text-2xl font-bold text-gray-900">
                                            €{{ number_format($contribution->amount, 2) }}
                                        </div>
                                        @if($contribution->refund)
                                            <div class="mt-1 inline-flex items-center gap-1 px-2 py-1 bg-blue-100 text-blue-800 text-xs font-medium rounded">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" />
                                                </svg>
                                                Refunded
                                            </div>
                                        @else
                                            <div class="mt-1 inline-flex items-center gap-1 px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                                Active
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if($contribution->is_anonymous)
                                    <div class="inline-flex items-center gap-1 text-xs text-gray-500 mb-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M3.707 2.293a1 1 0 00-1.414 1.414l14 14a1 1 0 001.414-1.414l-1.473-1.473A10.014 10.014 0 0019.542 10C18.268 5.943 14.478 3 10 3a9.958 9.958 0 00-4.512 1.074l-1.78-1.781zm4.261 4.26l1.514 1.515a2.003 2.003 0 012.45 2.45l1.514 1.514a4 4 0 00-5.478-5.478z" clip-rule="evenodd" />
                                            <path d="M12.454 16.697L9.75 13.992a4 4 0 01-3.742-3.741L2.335 6.578A9.98 9.98 0 00.458 10c1.274 4.057 5.065 7 9.542 7 .847 0 1.669-.105 2.454-.303z" />
                                        </svg>
                                        Anonymous contribution
                                    </div>
                                @endif

                                <div class="flex items-center gap-4 text-sm">
                                    <span class="text-gray-600">
                                        Campaign Status: 
                                        <span class="font-medium capitalize 
                                            {{ $contribution->campaign->status === 'active' ? 'text-green-600' : '' }}
                                            {{ $contribution->campaign->status === 'completed' ? 'text-blue-600' : '' }}
                                            {{ $contribution->campaign->status === 'canceled' ? 'text-red-600' : '' }}
                                            {{ $contribution->campaign->status === 'suspended' ? 'text-orange-600' : '' }}">
                                            {{ $contribution->campaign->status }}
                                        </span>
                                    </span>
                                    
                                    @if($contribution->refund)
                                        <span class="text-gray-400">•</span>
                                        <span class="text-gray-600">
                                            Refunded on {{ \Carbon\Carbon::parse($contribution->refund->created_at)->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    @if($contributions->isNotEmpty())
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex gap-3">
                <div class="shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="text-sm text-blue-800">
                    <p class="font-medium mb-1">About Refunds</p>
                    <p>Contributions are automatically refunded when a campaign is canceled or fails to reach its funding goal by the deadline.</p>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
let currentFilter = 'all';
let currentSort = 'newest';

function filterContributions(filter) {
    currentFilter = filter;
    applyFiltersAndSort();
    updateFilterButtons();
}

function sortContributions(sort) {
    currentSort = sort;
    applyFiltersAndSort();
    updateSortButtons();
}

function applyFiltersAndSort() {
    const items = Array.from(document.querySelectorAll('.contribution-item'));
    
    items.forEach(item => {
        const status = item.dataset.status;
        const shouldShow = currentFilter === 'all' || status === currentFilter;
        item.style.display = shouldShow ? '' : 'none';
    });
    
    const visibleItems = items.filter(item => item.style.display !== 'none');
    visibleItems.sort((a, b) => {
        const dateA = parseInt(a.dataset.date);
        const dateB = parseInt(b.dataset.date);
        return currentSort === 'newest' ? dateB - dateA : dateA - dateB;
    });
    
    const container = document.getElementById('contributions-list');
    visibleItems.forEach(item => container.appendChild(item));
}

function updateFilterButtons() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        if (btn.dataset.filter === currentFilter) {
            btn.className = 'filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white';
        } else {
            btn.className = 'filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300';
        }
    });
}

function updateSortButtons() {
    document.querySelectorAll('.sort-btn').forEach(btn => {
        if (btn.dataset.sort === currentSort) {
            btn.className = 'sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white';
        } else {
            btn.className = 'sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300';
        }
    });
}
</script>
@endsection
