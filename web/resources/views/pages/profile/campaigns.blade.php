@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('profile.show') }}" class="text-green-800 hover:text-green-900 flex items-center gap-2 mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Back to Profile
        </a>
        <h1 class="text-3xl font-bold">My Managed Campaigns</h1>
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

        <button onclick="filterCampaigns('creator')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-filter="creator">
            Creator
        </button>

        <button onclick="filterCampaigns('manager')" 
            class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
            data-filter="manager">
            Manager Only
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
        @if($campaigns->isEmpty())
            <div class="p-8 text-center text-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-lg font-medium">No managed campaigns</p>
                <p class="text-sm mt-2">Create or manage campaigns to see them here.</p>
            </div>
        @else
            <div class="divide-y divide-gray-200" id="campaigns-list">
                @foreach($campaigns as $campaign)
                    @php
                        $role           = (auth()->id() === optional($campaign->creator)->id) ? 'creator' : 'manager';
                        $createdTs      = $campaign->created_at ? $campaign->created_at->timestamp : 0;

                        $contribCount   = $campaign->contributions_count ?? 0;
                        $commentsCount  = $campaign->comments_count ?? 0;
                        $followersCount = $campaign->followers_count ?? 0;

                        $topByAmount    = $campaign->top_donor_by_amount ?? null;
                    @endphp

                    <div class="campaign-item p-6 hover:bg-gray-50 transition-colors"
                        data-status="{{ $campaign->status }}"
                        data-role="{{ $role }}"
                        data-date="{{ $createdTs }}">
                        <div class="flex flex-col gap-4">
                            {{-- Linha de topo com status e meta info --}}
                            <div class="flex flex-wrap items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-medium text-gray-600">Status:</span>
                                    @if ($campaign->status === 'active')
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">Active</span>
                                    @elseif ($campaign->status === 'suspended')
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-red-100 text-red-800">Suspended</span>
                                    @elseif ($campaign->status === 'completed')
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">Completed</span>
                                    @elseif ($campaign->status === 'canceled')
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">Canceled</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">{{ ucfirst($campaign->status) }}</span>
                                    @endif
                                </div>

                                <div class="ml-auto text-xs text-gray-500 flex items-center gap-3">
                                    <span>Created: {{ $campaign->created_at ? $campaign->created_at->format('Y-m-d H:i') : '-' }}</span>
                                    <span class="px-2 py-0.5 text-xs rounded bg-gray-50 text-gray-600">{{ ucfirst($role) }}</span>
                                </div>
                            </div>

                            <div class="mb-2 flex gap-4">
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('campaigns.show', $campaign->id) }}" class="text-lg font-semibold text-green-700 hover:underline transition-colors">
                                        {{ $campaign->title }}
                                    </a>
                                    <p class="text-sm text-gray-600 mt-1">
                                        {{ \Illuminate\Support\Str::limit($campaign->description, 150) }}
                                    </p>

                                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        {{-- Financial Info à ESQUERDA --}}
                                        <div class="flex flex-col gap-2 p-3 rounded-lg bg-gray-50 border border-gray-200">
                                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                                Financial Info
                                            </div>
                                            <div class="text-sm text-gray-700">
                                                <span class="font-semibold">€{{ number_format($campaign->raised_amount ?? 0, 2) }}</span>
                                                <span class="text-gray-500">/ €{{ number_format($campaign->goal_amount ?? 0, 2) }}</span>
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                @if($campaign->deadline)
                                                    Deadline: {{ $campaign->deadline->format('Y-m-d') }}
                                                @else
                                                    No deadline
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-2 p-3 rounded-lg bg-gray-50 border border-gray-200">
                                            <div class="text-xs font-semibold text-gray-500 uppercase tracking-wide">
                                                Engagement
                                            </div>
                                            <ul class="space-y-1 text-sm text-gray-700">
                                                <li class="flex items-center justify-between">
                                                    <span class="text-xs text-gray-700">Contributions</span>
                                                    <span class="font-semibold">{{ $contribCount }}</span>
                                                </li>
                                                <li class="flex items-center justify-between">
                                                    <span class="text-xs text-gray-700">Comments</span>
                                                    <span class="font-semibold">{{ $commentsCount }}</span>
                                                </li>
                                                <li class="flex items-center justify-between">
                                                    <span class="text-xs text-gray-700">Followers</span>
                                                    <span class="font-semibold">{{ $followersCount }}</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-gray-200 pt-3 mt-1">
                                <div class="text-xs text-gray-500 mb-1 font-semibold">Top Donater</div>
                                @if($topByAmount && $topByAmount['user'])
                                    <div class="text-sm text-gray-700">
                                        {{ $topByAmount['user']->name ?? 'User #'.$topByAmount['user_id'] }}
                                        –
                                        <span class="font-semibold">€{{ number_format($topByAmount['amount'], 2) }}</span>
                                        in {{ $topByAmount['count'] }} contribution{{ $topByAmount['count'] === 1 ? '' : 's' }}
                                    </div>
                                @else
                                    <div class="text-sm text-gray-400 italic">
                                        No contributions yet
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200 items-center">
                                <a href="{{ route('campaigns.show', $campaign->id) }}" target="_blank"
                                    class="px-3 py-1.5 bg-gray-600 text-white rounded text-xs hover:bg-gray-700">
                                    View
                                </a>

                                @if($role === 'creator' || $role === 'manager')
                                    <a href="{{ route('campaigns.edit', $campaign->id) }}"
                                        class="px-3 py-1.5 bg-green-700 text-white rounded text-xs hover:bg-green-800">
                                        Edit
                                    </a>

                                    @if($role === 'creator')
                                        @if ($contribCount == 0 || $campaign->raised_amount == 0.0 || $campaign->raised_amount == $campaign->goal_amount)
                                            <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 bg-rose-900 text-white rounded text-xs hover:bg-rose-950 transition-colors">
                                                    Delete
                                                </button>
                                            </form>
                                        @else
                                            <div class="inline-block relative group">
                                                <button
                                                    class="px-3 py-1.5 bg-gray-400 text-white rounded text-xs cursor-not-allowed"
                                                    disabled>
                                                    Delete
                                                </button>
                                                <div
                                                    class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity text-[12px] bg-gray-800 text-white px-2 py-1 rounded whitespace-nowrap z-10 hidden sm:block">
                                                    An ongoing campaign cannot be deleted if it has received contributions.
                                                </div>
                                            </div>
                                        @endif
                                    @endif

                                    <button
                                        class="px-3 py-1.5 bg-blue-900 text-white text-xs rounded hover:bg-blue-700"
                                        onclick="openModal('campaign-update-modal-{{ $campaign->id }}')">
                                        Notify Update
                                    </button>

                                    <div id="campaign-update-modal-{{ $campaign->id }}"
                                        class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                        <div class="bg-white rounded-lg w-full max-w-2xl p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                            <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                                onclick="closeModal('campaign-update-modal-{{ $campaign->id }}')">&times;</button>
                                            <h3 class="text-xl font-bold mb-4">Notify Update</h3>
                                            <form method="POST" action="{{ route('campaigns.updates.store', $campaign) }}">
                                                @csrf
                                                <div class="mb-4">
                                                    <label for="message" class="block text-gray-700 font-bold mb-2"></label>
                                                    <textarea id="message" name="message" rows="4"
                                                        placeholder="Write an update to the followers..."
                                                        class="w-full p-2 border border-gray-300 rounded" required></textarea>
                                                </div>
                                                <div class="flex justify-end">
                                                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:opacity-90 mr-2"
                                                        onclick="closeModal('campaign-update-modal-{{ $campaign->id }}')">Cancel</button>
                                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:opacity-90">Send Update</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endif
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
    const items = Array.from(document.querySelectorAll('.campaign-item'));
    
    items.forEach(item => {
        const status = item.dataset.status;
        const role = item.dataset.role;
        let shouldShow = true;

        if (currentFilter === 'active') {
            shouldShow = status === 'active';
        } else if (currentFilter === 'creator') {
            shouldShow = role === 'creator';
        } else if (currentFilter === 'manager') {
            shouldShow = role === 'manager';
        } else {
            shouldShow = true;
        }

        item.style.display = shouldShow ? '' : 'none';
    });
    
    const visibleItems = items.filter(item => item.style.display !== 'none');
    visibleItems.sort((a, b) => {
        const dateA = parseInt(a.dataset.date) || 0;
        const dateB = parseInt(b.dataset.date) || 0;
        return currentSort === 'newest' ? dateB - dateA : dateA - dateB;
    });
    
    const container = document.getElementById('campaigns-list');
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
<script src="{{ asset('js/modal.js') }}" defer></script>
@endsection