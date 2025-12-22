@extends('layouts.app')

section('title', 'Manage reports – Fundly')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Handle Reports</h1>

    @if (session('status'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <div class="mb-4 flex flex-col gap-3">
        <div class="flex flex-wrap gap-2 items-center">
            <button type="button" onclick="filterReports('all')"
                class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
                data-filter="all">
                All
            </button>
            <button type="button" onclick="filterReports('campaign')"
                class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-filter="campaign">
                Campaign
            </button>
            <button type="button" onclick="filterReports('comment')"
                class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-filter="comment">
                Comment
            </button>

            <span class="border-l border-gray-300 mx-2"></span>

            <button type="button" onclick="filterReports('pending')"
                class="status-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
                data-status="pending">
                Pending
            </button>
            <button type="button" onclick="filterReports('reviewed')"
                class="status-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-status="reviewed">
                Reviewed
            </button>
            <button type="button" onclick="filterReports('dismissed')"
                class="status-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-status="dismissed">
                Dismissed
            </button>

            <span class="border-l border-gray-300 mx-2"></span>

            <button type="button" onclick="sortReports('newest')"
                class="sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
                data-sort="newest">
                Newest
            </button>
            <button type="button" onclick="sortReports('oldest')"
                class="sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-sort="oldest">
                Oldest
            </button>
        </div>

        <div class="w-full max-w-xl">
            <input id="reportsSearch" type="text"
                class="w-full h-10 rounded-full pl-4 pr-4 text-sm bg-gray-100 focus:outline focus:outline-green-800 text-black focus:shadow"
                placeholder="Search by report id (e.g. report#12), campaign title, comment text, usernames, reason..." />
        </div>
    </div>

    <div class="space-y-4" id="reports-list">
        @forelse ($reports as $report)
            @php
                $type = $report->reportedCampaign ? 'campaign' : ($report->reportedComment ? 'comment' : 'unknown');
                $status = $report->status ?? 'pending';

                $reporterName = $report->reporter ? ($report->reporter->username ?? $report->reporter->name) : '';
                $owner = null;
                if ($report->reportedComment && $report->reportedComment->user) {
                    $owner = $report->reportedComment->user;
                } elseif ($report->reportedCampaign && $report->reportedCampaign->creator) {
                    $owner = $report->reportedCampaign->creator;
                }
                $ownerName = $owner ? ($owner->username ?? $owner->name) : '';

                $campaignTitle = $report->reportedCampaign ? ($report->reportedCampaign->title ?? '') : '';
                $commentText = $report->reportedComment ? ($report->reportedComment->content ?? '') : '';

                $searchHaystack = trim(strtolower(
                    'report#' . $report->id . ' ' .
                    $campaignTitle . ' ' .
                    $commentText . ' ' .
                    ($report->reason ?? '') . ' ' .
                    $reporterName . ' ' .
                    $ownerName
                ));

                $ts = $report->created_at ? $report->created_at->timestamp : 0;
            @endphp

            <div id="report-{{ $report->id }}" class="report-item bg-white rounded-lg shadow p-4 hover:shadow-md transition-shadow border border-gray-200"
                data-id="{{ $report->id }}"
                data-type="{{ $type }}"
                data-status="{{ $status }}"
                data-date="{{ $ts }}"
                data-search="{{ e($searchHaystack) }}">
                <div class="flex flex-col gap-3">

                    <div class="flex flex-wrap items-center gap-3 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium text-gray-600">Type:</span>
                            @if ($report->reportedCampaign)
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">Campaign</span>
                            @elseif ($report->reportedComment)
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-purple-100 text-purple-800">Comment</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">Unknown</span>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium text-gray-600">Status:</span>
                            @if ($status === 'pending')
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-yellow-100 text-yellow-800">Pending</span>
                            @elseif ($status === 'reviewed')
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">Reviewed</span>
                            @elseif ($status === 'dismissed')
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">Dismissed</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">{{ ucfirst($status) }}</span>
                            @endif
                        </div>

                        <span class="ml-auto text-xs text-gray-500">{{ $report->created_at ? $report->created_at->format('Y-m-d H:i') : '-' }}</span>
                    </div>

                    <div class="mb-3">
                        @if ($report->reportedCampaign)
                            <a href="{{ route('campaigns.show', $report->reportedCampaign->id) }}" class="text-green-700 hover:underline font-semibold">
                                {{ $report->reportedCampaign->title }}
                            </a>
                        @elseif ($report->reportedComment)
                            <div class="text-gray-800 text-sm mb-1">"{{ \Illuminate\Support\Str::limit($report->reportedComment->content, 100) }}"</div>
                            @if ($report->reportedComment->campaign ?? false)
                                <a href="{{ route('campaigns.show', $report->reportedComment->campaign->id) }}" class="text-xs text-green-700 hover:underline">
                                    View campaign
                                </a>
                            @endif
                        @else
                            <span class="text-xs text-gray-500">Item not available</span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-3">
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Reporter</div>
                            @if ($report->reporter)
                                <div class="flex items-center gap-2">
                                    @include('partials.avatar', ['user' => $report->reporter, 'size' => 'sm'])
                                    <div class="text-sm font-semibold text-gray-900">{{ $report->reporter->username ?? $report->reporter->name }}</div>
                                </div>
                            @else
                                <span class="text-xs text-gray-500">Unknown</span>
                            @endif
                        </div>

                        <div>
                            <div class="text-xs text-gray-500 mb-1">

                                @if ($report->reportedComment && $report->reportedComment->user && $owner && $owner->id === $report->reportedComment->user->id)
                                    Comment Author
                                @else
                                    Campaign Owner
                                @endif
                            </div>
                            @if ($owner)
                                <div class="flex items-center gap-2">
                                    @include('partials.avatar', ['user' => $owner, 'size' => 'sm'])
                                    <div class="text-sm font-semibold text-gray-900">{{ $owner->username ?? $owner->name }}</div>
                                </div>
                            @else
                                <span class="text-xs text-gray-500">N/A</span>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="text-xs text-gray-500 mb-1">Reason</div>
                        <p class="text-sm text-gray-700">{{ $report->reason ?? 'No reason provided.' }}</p>
                    </div>

                    @if (($report->status ?? 'pending') === 'pending')
                        <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200">
                            @if ($report->reportedComment)
                                <form method="POST" action="{{ route('admin.reports.deleteComment', $report->id) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                        Delete Comment
                                    </button>
                                </form>
                            @endif

                            @if ($report->reportedCampaign)
                                <form method="POST" action="{{ route('admin.reports.banCampaign', $report->id) }}">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-orange-600 text-white rounded text-xs hover:bg-orange-700">
                                        Suspend Campaign
                                    </button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('admin.reports.dismiss', $report->id) }}">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-gray-500 text-white rounded text-xs hover:bg-gray-600">
                                    Dismiss
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="text-xs text-gray-500 pt-3 border-t border-gray-200">
                            No actions available ({{ ucfirst($report->status) }}).
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow p-8 text-center text-sm text-gray-500">
                No reports found.
            </div>
        @endforelse
    </div>

    @if (method_exists($reports, 'links'))
        <div class="mt-4">
            {{ $reports->links() }}
        </div>
    @endif
</div>

<script>
let currentFilter = 'all';
let currentStatus = 'pending';
let currentSort = 'newest';

function filterReports(value) {
    if (['all', 'campaign', 'comment', 'unknown'].includes(value)) {
        currentFilter = value;
    } else if (['pending', 'reviewed', 'dismissed'].includes(value)) {
        currentStatus = value;
    }
    applyFiltersAndSort();
    updateButtons();
}

function sortReports(value) {
    currentSort = value;
    applyFiltersAndSort();
    updateButtons();
}

function applyFiltersAndSort() {
    const items = Array.from(document.querySelectorAll('.report-item'));
    const search = (document.getElementById('reportsSearch')?.value || '').trim().toLowerCase();

    items.forEach(item => {
        const type = item.dataset.type;
        const status = item.dataset.status;
        const haystack = item.dataset.search || '';

        const typeOk = currentFilter === 'all' || type === currentFilter;
        const statusOk = currentStatus === 'all' || status === currentStatus;
        const searchOk = !search || haystack.includes(search);

        item.style.display = (typeOk && statusOk && searchOk) ? '' : 'none';
    });

    const visible = items.filter(item => item.style.display !== 'none');
    visible.sort((a, b) => {
        const dateA = parseInt(a.dataset.date || '0');
        const dateB = parseInt(b.dataset.date || '0');
        return currentSort === 'newest' ? (dateB - dateA) : (dateA - dateB);
    });

    const container = document.getElementById('reports-list');
    visible.forEach(item => container.appendChild(item));
}

function updateButtons() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        if (btn.dataset.filter === currentFilter) {
            btn.className = 'filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white';
        } else {
            btn.className = 'filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300';
        }
    });

    document.querySelectorAll('.status-btn').forEach(btn => {
        if (btn.dataset.status === currentStatus) {
            btn.className = 'status-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white';
        } else {
            btn.className = 'status-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300';
        }
    });

    document.querySelectorAll('.sort-btn').forEach(btn => {
        if (btn.dataset.sort === currentSort) {
            btn.className = 'sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white';
        } else {
            btn.className = 'sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300';
        }
    });
}

function prefillFromQuery() {
    const params = new URLSearchParams(window.location.search);
    const search = params.get('search');
    const status = params.get('status');
    const reportId = params.get('report_id');

    if (status && ['all', 'pending', 'reviewed', 'dismissed'].includes(status)) {
        currentStatus = status;
    }

    if (search) {
        const el = document.getElementById('reportsSearch');
        if (el) el.value = search;
    }

    updateButtons();
    applyFiltersAndSort();

    if (reportId) {
        const target = document.getElementById('report-' + reportId);
        if (target) {
            target.classList.add('ring-2', 'ring-green-700', 'ring-offset-2');
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const searchEl = document.getElementById('reportsSearch');
    if (searchEl) {
        searchEl.addEventListener('input', () => applyFiltersAndSort());
    }
    prefillFromQuery();
});
</script>
@endsection



