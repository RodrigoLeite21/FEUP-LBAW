@extends('layouts.app')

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
            <h1 class="text-3xl font-bold">My saved campaigns</h1>
        </div>

        <div class="bg-white border border-gray-300 shadow rounded-lg">
            @if($bookmarkedCampaigns->isEmpty())
                <div class="p-8 text-center text-gray-500">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="h-16 w-16 mx-auto mb-4 text-gray-300">
                        <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                    </svg>

                    <p class="text-lg font-medium">No bookmarked campaigns yet</p>
                    <p class="text-sm mt-2">Start by clicking the bookmark button a a campaign to have a quick access list of
                        your saved campaigns.</p>
                </div>
            @else
                <div class="divide-y divide-gray-200" id="contributions-list">
                    @foreach($bookmarkedCampaigns as $bookmarkedCampaign)
                        <div class="w-full p-2 shadow-xs flex flex-row items-start justify-start gap-2">
                            @if($bookmarkedCampaign->mediaItems && $bookmarkedCampaign->mediaItems->isNotEmpty())
                                <img src="{{ asset('storage/' . $bookmarkedCampaign->mediaItems->first()->media->relative_path) }}"
                                    alt="{{ $bookmarkedCampaign->title }}"
                                    class="w-auto h-20 aspect-video shrink-0 rounded object-cover">
                            @else
                                <div class="w-auto h-20 aspect-video shrink-0  rounded bg-gray-200 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                            <div class="flex flex-col gap-0.5 items-start w-full">
                                <div class="w-full flex flex-row items-center justify-between">
                                    <h1 class="font-semibold sm:text-lg text-sm">{{ $bookmarkedCampaign->title }}</h1>
                                    <a href="{{ route('campaigns.show', $bookmarkedCampaign->id) }}"
                                        class="text-green-800 hover:text-green-900 font-medium sm:text-sm text-xs">View
                                        Campaign</a>
                                </div>
                                <div class="flex flex-wrap items-center gap-3 w-full">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-medium text-gray-600">Status:</span>
                                        @if ($bookmarkedCampaign->status === 'active')
                                            <span
                                                class="px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">Active</span>
                                        @elseif ($bookmarkedCampaign->status === 'suspended')
                                            <span
                                                class="px-2 py-1 text-xs font-semibold rounded bg-red-100 text-red-800">Suspended</span>
                                        @elseif ($bookmarkedCampaign->status === 'completed')
                                            <span
                                                class="px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">Completed</span>
                                        @elseif ($bookmarkedCampaign->status === 'canceled')
                                            <span
                                                class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">Canceled</span>
                                        @else
                                            <span
                                                class="px-2 py-1 text-xs font-semibold rounded bg-gray-100 text-gray-800">{{ ucfirst($bookmarkedCampaign->status) }}</span>
                                        @endif
                                    </div>

                                    <span class="ml-auto text-xs text-gray-500">Created:
                                        {{ $bookmarkedCampaign->created_at->format('Y-m-d') }}
                                    </span>

                                </div>
                                <div class="flex flex-row items-center w-full justify-between">
                                    <a href="{{ route('contributions.create', $bookmarkedCampaign->id) }}"
                                        class="text-green-800 hover:text-green-900 font-medium sm:text-sm text-xs">Donate now</a>
                                
                                <form method="POST" class=" text-sm w-fit flex items-center justify-center"
                                    action="{{ route('campaigns.removeBookmark', $bookmarkedCampaign->id)}}"
                                    data-campaign-id="{{ $bookmarkedCampaign->id }}">

                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-0">
                                        Remove Bookmark
                                    </button>


                                </form>    </div>
                                
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@endsection