@extends('layouts.app')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Handle Reports</h1>

    @if (session('status'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
        <thead class="bg-green-700 text-white">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-medium">Type</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Reported Item</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Reporter</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Owner</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Reason</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Status</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Created At</th>
                <th class="px-4 py-3 text-center text-sm font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($reports as $report)
                <tr class="hover:bg-gray-50 align-top">

                    {{-- Type --}}
                    <td class="px-4 py-3 text-sm text-gray-700">
                        @if ($report->reportedCampaign)
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                                Campaign
                            </span>
                        @elseif ($report->reportedComment)
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-purple-100 text-purple-800">
                                Comment
                            </span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">
                                Unknown
                            </span>
                        @endif
                    </td>

                    {{-- Reported item --}}
                    <td class="px-4 py-3 text-sm text-gray-700">
                        @if ($report->reportedCampaign)
                            <a href="{{ route('campaigns.show', $report->reportedCampaign->id) }}"
                               class="text-green-700 hover:underline font-semibold">
                                {{ $report->reportedCampaign->title }}
                            </a>
                        @elseif ($report->reportedComment)
                            <div class="text-gray-800">
                                "{{ \Illuminate\Support\Str::limit($report->reportedComment->content, 80) }}"
                            </div>
                            @if ($report->reportedComment->campaign ?? false)
                                <a href="{{ route('campaigns.show', $report->reportedComment->campaign->id) }}"
                                   class="text-xs text-green-700 hover:underline">
                                    View campaign
                                </a>
                            @endif
                        @else
                            <span class="text-xs text-gray-500">Item not available</span>
                        @endif
                    </td>

                    {{-- Reporter --}}
                    <td class="px-4 py-3 text-sm text-gray-700">
                        @if ($report->reporter)
                            <div class="flex items-center gap-2">
                                @include('partials.avatar', ['user' => $report->reporter, 'size' => 'sm'])
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">
                                        {{ $report->reporter->username ?? $report->reporter->name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        Reporter
                                    </div>
                                </div>
                            </div>
                        @else
                            <span class="text-xs text-gray-500">Unknown</span>
                        @endif
                    </td>

                    {{-- Owner (campaign owner ou comment author) --}}
                    <td class="px-4 py-3 text-sm text-gray-700">
                        @php
                            $owner = null;
                            if ($report->reportedComment && $report->reportedComment->user) {
                                $owner = $report->reportedComment->user;
                            } elseif ($report->reportedCampaign && $report->reportedCampaign->creator) {
                                $owner = $report->reportedCampaign->creator;
                            }
                        @endphp

                        @if ($owner)
                            <div class="flex items-center gap-2">
                                @include('partials.avatar', ['user' => $owner, 'size' => 'sm'])
                                <div>
                                    <div class="text-sm font-semibold text-gray-900">
                                        {{ $owner->username ?? $owner->name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        @if ($report->reportedComment && $report->reportedComment->user && $owner->id === $report->reportedComment->user->id)
                                            Comment author
                                        @else
                                            Campaign owner
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <span class="text-xs text-gray-500">N/A</span>
                        @endif
                    </td>

                    {{-- Reason --}}
                    <td class="px-4 py-3 text-sm text-gray-700">
                        <div class="max-w-xs break-words">
                            <p class="leading-snug">
                                {{ $report->reason ?? 'No reason provided.' }}
                            </p>
                        </div>
                    </td>

                    {{-- Status --}}
                    <td class="px-4 py-3 text-sm">
                        @php
                            $status = $report->status ?? 'pending';
                        @endphp

                        @if ($status === 'pending')
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-yellow-100 text-yellow-800">
                                Pending
                            </span>
                        @elseif ($status === 'reviewed')
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">
                                Reviewed
                            </span>
                        @elseif ($status === 'dismissed')
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">
                                Dismissed
                            </span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">
                                {{ ucfirst($status) }}
                            </span>
                        @endif
                    </td>

                    {{-- Created at --}}
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $report->created_at ? $report->created_at->format('Y-m-d H:i') : '-' }}
                    </td>

                    {{-- Actions --}}
                    <td class="px-4 py-3 text-center text-sm">
                        @if (($report->status ?? 'pending') === 'pending')
                            <div class="flex flex-col gap-2 items-center">

                                {{-- Delete comment (comment reports) --}}
                                @if ($report->reportedComment)
                                    <form method="POST" action="{{ route('admin.reports.deleteComment', $report->id) }}">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                            Delete Comment
                                        </button>
                                    </form>
                                @endif

                                {{-- Ban campaign (campaign reports) --}}
                                @if ($report->reportedCampaign)
                                    <form method="POST" action="{{ route('admin.reports.banCampaign', $report->id) }}">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-1 bg-orange-600 text-white rounded text-xs hover:bg-orange-700">
                                            Suspend Campaign
                                        </button>
                                    </form>
                                @endif

                                {{-- Dismiss report --}}
                                <form method="POST" action="{{ route('admin.reports.dismiss', $report->id) }}">
                                    @csrf
                                    <button type="submit"
                                        class="px-3 py-1 bg-gray-500 text-white rounded text-xs hover:bg-gray-600">
                                        Dismiss
                                    </button>
                                </form>
                            </div>
                        @else
                            <span class="text-xs text-gray-500">
                                No actions available ({{ ucfirst($report->status) }}).
                            </span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-sm text-gray-500">
                        No reports found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (method_exists($reports, 'links'))
        <div class="mt-4">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection



