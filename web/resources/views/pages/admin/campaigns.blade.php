@extends('layouts.app')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Manage Campaigns</h1>

    @if (session('status'))
        <div class="mb-4 px-4 py-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 px-4 py-3 rounded bg-red-100 text-red-800 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($campaigns as $campaign)
            <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition-shadow border border-gray-200">
                <div class="flex flex-col gap-3">
                    <div class="flex flex-wrap items-center gap-3 mb-2">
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

                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium text-gray-600">Contributions:</span>
                            <span class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">{{ $campaign->contributions_count }}</span>
                        </div>

                        <span class="ml-auto text-xs text-gray-500">Created: {{ $campaign->created_at->format('Y-m-d H:i') }}</span>
                    </div>

                    <div class="mb-2">
                        <a href="{{ route('campaigns.show', $campaign->id) }}" class="text-lg font-semibold text-green-700 hover:underline">
                            {{ $campaign->title }}
                        </a>
                        <p class="text-sm text-gray-600 mt-1">{{ \Illuminate\Support\Str::limit($campaign->description, 150) }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-2">
                        <div>
                            <div class="text-xs text-gray-500 mb-1">Creator</div>
                            @if ($campaign->creator)
                                <div class="flex items-center gap-2">
                                    @include('partials.avatar', ['user' => $campaign->creator, 'size' => 'sm'])
                                    <div class="text-sm font-semibold text-gray-900">{{ $campaign->creator->username ?? $campaign->creator->name }}</div>
                                </div>
                            @else
                                <span class="text-xs text-gray-500">Unknown</span>
                            @endif
                        </div>

                        <div>
                            <div class="text-xs text-gray-500 mb-1">Financial Info</div>
                            <div class="text-sm text-gray-700">
                                <span class="font-semibold">€{{ number_format($campaign->raised_amount ?? 0, 2) }}</span> 
                                / €{{ number_format($campaign->goal_amount, 2) }}
                            </div>
                            <div class="text-xs text-gray-500">
                                Deadline: {{ $campaign->deadline->format('Y-m-d') }}
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 pt-3 border-t border-gray-200">
                        @if ($campaign->status === 'active')
                            <form method="POST" action="{{ route('admin.campaigns.suspend', $campaign->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-orange-600 text-white rounded text-xs hover:bg-orange-700">
                                    Suspend
                                </button>
                            </form>
                        @elseif ($campaign->status === 'suspended')
                            <form method="POST" action="{{ route('admin.campaigns.activate', $campaign->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-green-700 text-white rounded text-xs hover:bg-green-800">
                                    Activate
                                </button>
                            </form>
                        @endif

                        @if ($campaign->status !== 'canceled')
                            @if ($campaign->contributions_count == 0)
                                <button type="button" class="px-3 py-1.5 bg-red-600 text-white rounded text-xs hover:bg-red-700"
                                    onclick="openModal('delete-campaign-modal-{{ $campaign->id }}')">
                                    Delete
                                </button>

                                <div id="delete-campaign-modal-{{ $campaign->id }}" class="modal fixed inset-0 flex items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                    <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                        <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                            onclick="closeModal('delete-campaign-modal-{{ $campaign->id }}')">&times;</button>
                                        <h3 class="text-lg font-semibold mb-2">Delete Campaign</h3>
                                        <p class="mb-4 text-sm text-gray-600">Are you sure you want to permanently delete this campaign? This action cannot be undone.</p>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                                onclick="closeModal('delete-campaign-modal-{{ $campaign->id }}')">Cancel</button>
                                            <form method="POST" action="{{ route('admin.campaigns.delete', $campaign->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <button type="button" class="px-3 py-1.5 bg-orange-600 text-white rounded text-xs hover:bg-orange-700"
                                    onclick="openModal('cancel-refund-campaign-modal-{{ $campaign->id }}')">
                                    Cancel & Refund
                                </button>

                                <div id="cancel-refund-campaign-modal-{{ $campaign->id }}" class="modal fixed inset-0 flex items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                    <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                        <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                            onclick="closeModal('cancel-refund-campaign-modal-{{ $campaign->id }}')">&times;</button>
                                        <h3 class="text-lg font-semibold mb-2">Cancel Campaign & Refund Contributors</h3>
                                        <p class="mb-4 text-sm text-gray-600">
                                            This campaign has <strong>{{ $campaign->contributions_count }} contribution(s)</strong>. 
                                            All contributors will be refunded and the campaign status will be set to <strong>canceled</strong>. 
                                            The campaign will remain in the database for record keeping.
                                        </p>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                                onclick="closeModal('cancel-refund-campaign-modal-{{ $campaign->id }}')">Back</button>
                                            <form method="POST" action="{{ route('admin.campaigns.cancelRefund', $campaign->id) }}">
                                                @csrf
                                                <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded hover:bg-orange-700">
                                                    Cancel & Refund
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif

                        <a href="{{ route('campaigns.show', $campaign->id) }}" target="_blank" class="px-3 py-1.5 bg-gray-600 text-white rounded text-xs hover:bg-gray-700">
                            View Campaign
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow p-8 text-center text-sm text-gray-500">
                No campaigns found.
            </div>
        @endforelse
    </div>

    @if (method_exists($campaigns, 'links'))
        <div class="mt-6">
            {{ $campaigns->links() }}
        </div>
    @endif
</div>
<script src="{{ asset('js/modal.js') }}" defer></script>
@endsection
