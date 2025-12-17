<div data-id="{{ $campaign->id }}" class="col-span-1 flex flex-col gap-1 relative">
    @auth
        @php
            $isFollowed = Auth::user()->followedCampaigns->contains($campaign->id);
            $isBookmarked = Auth::user()->bookmarkedCampaigns->contains($campaign->id);
        @endphp
        @if ($campaign->managers->contains('user_id', auth()->id()))
            <a href="{{ route('campaigns.edit', $campaign->id) }}"
                class="absolute top-2 right-2 z-10 p-2 bg-white/90 hover:bg-white rounded-full shadow-md hover:shadow-lg transition-all group"
                title="Edit campaign">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-pencil-icon lucide-pencil w-4 h-4 group-hover:text-green-700 transition-colors">
                    <path
                        d="M21.174 6.812a1 1 0 0 0-3.986-3.987L3.842 16.174a2 2 0 0 0-.5.83l-1.321 4.352a.5.5 0 0 0 .623.622l4.353-1.32a2 2 0 0 0 .83-.497z" />
                    <path d="m15 5 4 4" />
                </svg>
            </a>
        @endif
        @if (!auth()->user()->is_admin)
        <form method="POST"
            action="{{ $isFollowed ? route('campaigns.unfollow', $campaign->id) : route('campaigns.follow', $campaign->id) }}"
            class="follow-form absolute left-2 top-2 z-20" data-campaign-id="{{ $campaign->id }}">

            @csrf
            @if ($isFollowed)
                @method('DELETE')
            @endif

            <button type="submit"
                class="follow-button flex items-center justify-center w-8 h-8 rounded-full bg-white/70 backdrop-blur-sm shadow-md transition hover:scale-110 outline-none focus:ring-2 focus:ring-green-600">

                @if ($isFollowed)
                    <!-- FULL HEART -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-heart-icon lucide-heart w-5 h-5 text-red-600">
                        <path
                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                    </svg>
                @else
                    <!-- OUTLINE HEART -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-heart-icon lucide-heart w-5 h-5">
                        <path
                            d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                    </svg>
                @endif

            </button>
        </form>
        @endif
    @endauth

    @if ($campaign->mediaItems->first())
        @if ($campaign->mediaItems->first()->media->is_video)
            <video class="w-full h-auto aspect-video object-cover rounded shadow" autoplay muted loop
                src="{{ $campaign->mediaItems->first()->media->getUrl() }}"></video>
        @else
            <img class="w-full h-auto aspect-video object-cover rounded shadow"
                src="{{ $campaign->mediaItems->first()->media->getUrl() }}"
                alt="{{ $campaign->title }}">
        @endif
    @else
        <div class="w-full aspect-video rounded shadow bg-gray-300 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="lucide lucide-image-icon lucide-image w-6 h-6 text-gray-500">
                <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                <circle cx="9" cy="9" r="2" />
                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
            </svg>
        </div>
    @endif

    <div class="w-full flex flex-col items-start mt-1 gap-0.5">
        <div class="w-full flex flex-row items-center justify-between gap-1">
            <a href="{{ route('campaigns.show', $campaign->id) }}"
                class="font-bold text-gray-900 hover:underline truncate">{{ $campaign->title }}</a>
            @auth
                @if (!auth()->user()->is_admin)
                <form method="POST"
                    class="bookmark-form w-4 h-4 shrink-0 flex items-center justify-center"
                    action="{{ $isBookmarked ? route('campaigns.removeBookmark', $campaign->id) : route('campaigns.bookmark', $campaign->id) }}"
                    data-campaign-id="{{ $campaign->id }}">

                    @csrf
                    @if ($isBookmarked)
                        @method('DELETE')
                        <button type="submit" class="bookmark-button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="currentColor" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-bookmark-icon lucide-bookmark w-4 h-4 text-green-800 shrink-0">
                                <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                        </button>

                        </svg>
                    @else
                        <button type="submit" class="bookmark-button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-bookmark-icon lucide-bookmark w-4 h-4 shrink-0">
                                <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                            </svg>
                        </button>

                    @endif

                </form>
                @endif
            @endauth

        </div>


        <div class="mb-1">
            @if ($campaign->status === 'active')
                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded bg-green-100 text-green-800">
                    Active
                </span>
            @elseif ($campaign->status === 'suspended')
                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded bg-yellow-100 text-yellow-800">
                    Suspended
                </span>
            @elseif ($campaign->status === 'completed')
                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded bg-blue-100 text-blue-800">
                    Completed
                </span>
            @elseif ($campaign->status === 'canceled')
                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded bg-red-100 text-red-800">
                    Canceled
                </span>
            @endif
        </div>

        <p class="text-gray-600 text-sm truncate w-full mb-2">{{ $campaign->description }}</p>

        @php
            $progress = ($campaign->raised_amount / $campaign->goal_amount) * 100;
            $displayWidth = $progress > 0 && $progress < 3 ? 3 : $progress;

            if ($displayWidth < 5) {
                $barColor = 'bg-green-700';
            } elseif ($displayWidth < 15) {
                $barColor = 'bg-gradient-to-r from-green-400 to-green-600';
            } else {
                $barColor = 'bg-gradient-to-r from-green-500 to-green-700';
            }
        @endphp

        <div class="w-full flex items-center justify-start rounded-full h-3 bg-gray-300 overflow-hidden">
            <div class="h-3 transition-all {{ $barColor }}" style="width: {{ $displayWidth }}%;"></div>
        </div>

        <div class="w-full flex items-center justify-between gap-2 mt-1">
            @if ($campaign->raised_amount > 0)
                <p class="inline-block text-xs font-bold text-green-800">
                    €{{ number_format($campaign->raised_amount, 0) }} raised
                </p>
            @else
                <p class="inline-block text-xs font-bold text-green-800">
                    No contributions yet
                </p>
            @endif

            @if (!(auth()->user() && auth()->user()->is_admin))
                @if ($campaign->status === 'active')
                    <a href="{{ route('contributions.create', $campaign->id) }}"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-green-700 hover:text-green-800 hover:underline transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-hand-heart-icon lucide-hand-heart w-3.5 h-3.5">
                            <path d="M11 14h2a2 2 0 0 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
                            <path
                                d="m14.45 13.39 5.05-4.694C20.196 8 21 6.85 21 5.75a2.75 2.75 0 0 0-4.797-1.837.276.276 0 0 1-.406 0A2.75 2.75 0 0 0 11 5.75c0 1.2.802 2.248 1.5 2.946L16 11.95" />
                            <path d="m2 15 6 6" />
                            <path d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a1 1 0 0 0-2.75-2.91" />
                        </svg>
                        Donate
                    </a>
                @else
                    <p class="text-[11px] text-gray-500 italic">
                        Suspended – donations disabled
                    </p>
                @endif
            @endif
        </div>
    </div>
</div>
