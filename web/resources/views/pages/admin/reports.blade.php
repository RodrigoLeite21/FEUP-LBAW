@extends('layouts.app')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Handle Reports</h1>

    @if (session('status'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($reports as $report)
            <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition-shadow border border-gray-200">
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
                            @php $status = $report->status ?? 'pending'; @endphp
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
                                @php
                                    $owner = null;
                                    if ($report->reportedComment && $report->reportedComment->user) {
                                        $owner = $report->reportedComment->user;
                                    } elseif ($report->reportedCampaign && $report->reportedCampaign->creator) {
                                        $owner = $report->reportedCampaign->creator;
                                    }
                                @endphp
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
@endsection



