@extends('layouts.app')

@section('content')

    <div class="w-full grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Campaign Content -->
        <h1 class="text-3xl font-bold col-span-full">{{ $campaign->title }}</h1>
        <div class="w-full lg:col-span-2">
            <!-- Media Carousel -->
            @if($campaign->mediaItems->count() > 0)
                <div class="relative overflow-hidden mb-6">
                    <div class="flex transition-transform duration-500 ease-in-out" id="carousel-track">
                        @foreach($campaign->mediaItems as $item)
                            <div class="shrink-0 w-full aspect-video overflow-hidden rounded-lg bg-black shadow">
                                @if($item->media && $item->media->is_video)
                                    <video controls class="w-full h-full object-contain">
                                        <source src="{{ Storage::url($item->media->relative_path) }}">
                                    </video>
                                @else
                                    <img src="{{ Storage::url($item->media->relative_path) }}" alt="{{ $campaign->title }}"
                                        class="w-full h-full object-contain">
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @if($campaign->mediaItems->count() > 1)
                        <button id="prev"
                            class="absolute top-1/2 -translate-y-1/2 left-2 bg-black/50 text-white px-3 py-1 rounded-lg hover:bg-black/70">‹</button>
                        <button id="next"
                            class="absolute top-1/2 -translate-y-1/2 right-2 bg-black/50 text-white px-3 py-1 rounded-lg hover:bg-black/70">›</button>
                    @endif
                </div>
            @else
                <div class="w-full aspect-video rounded-lg shadow bg-gray-200 flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-image-icon lucide-image w-6 h-6 text-gray-400">
                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2" />
                        <circle cx="9" cy="9" r="2" />
                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                    </svg>
                </div>
            @endif

            <!-- Creator & Category Info -->
            <div class="flex items-center gap-4 mb-6">
                <div class="flex items-center gap-2 flex-1">
                    @if($campaign->creator->profilePicture)
                        <img src="{{ asset('storage/' . $campaign->creator->profilePicture->relative_path) }}"
                            alt="{{ $campaign->creator->name }}" class="w-8 h-8 rounded-full object-cover">
                    @else
                        <div class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-user-icon lucide-user w-4 h-4 text-gray-600">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </div>
                    @endif
                    <span class="text-sm text-gray-600">
                        <strong>{{ $campaign->creator->name }}</strong>
                    </span>
                    
                    @if(auth()->check() && !auth()->user()->isManager($campaign))
                        @if ($hasPendingRequest)
                            <span class="text-xs text-gray-400 italic ml-2">
                                (Request Pending)
                            </span>
                        @else
                            <form action="{{ route('campaigns.request-manager', $campaign) }}" method="POST" class="inline ml-2">
                                @csrf
                                <button type="submit"
                                    class="text-xs text-blue-600 hover:text-blue-700 hover:underline">
                                    Request to Manage
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
                @if($campaign->category)
                    <span class="inline-flex items-center gap-1 text-sm text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            class="lucide lucide-list-icon lucide-list w-4 h-4">
                            <path d="M3 5h.01" />
                            <path d="M3 12h.01" />
                            <path d="M3 19h.01" />
                            <path d="M8 5h13" />
                            <path d="M8 12h13" />
                            <path d="M8 19h13" />
                        </svg>
                        {{ $campaign->category->name }}
                    </span>
                @endif
            </div>
            <div class="w-full h-px bg-gray-200 my-6"></div>
            <!-- Description -->
            <h2 class="text-2xl font-bold mb-4">Description</h2>
            <p class="text-gray-700 mb-6 leading-relaxed">{{ $campaign->description }}</p>

            <div class="w-full h-px bg-gray-200 my-6"></div>
            <!-- Comments Section -->
            <h2 class="text-xl font-bold mb-4">Comments</h2>
            <p class="text-gray-500">No comments yet. Be the first to comment!</p>
        </div>

        <!-- Right Column - Donation & Contributions Panel -->
        <div class="w-full lg:col-span-1 rounded-lg shadow border border-gray-300 p-6 h-fit">
            <!-- Circular Progress Bar -->
            <div class="flex gap-4 mb-4">
                <div class="w-16 h-16 shrink-0">
                    <svg viewBox="0 0 36 36" class="w-full h-full">
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none"
                            stroke="#e5e7eb" stroke-width="4" />
                        <path d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none"
                            stroke="#15803d" stroke-width="4" stroke-dasharray="100"
                            stroke-dashoffset="{{ 100 - ($campaign->raised_amount / $campaign->goal_amount) * 100 }}"
                            stroke-linecap="round" />
                    </svg>
                </div>

                <div class="flex-1">
                    <span class="text-2xl font-bold text-gray-900 block leading-tight">
                        €{{ number_format($campaign->raised_amount, 2) }} raised
                    </span>
                    <span class="text-xs text-gray-500 block mt-1">
                        €{{ number_format($campaign->goal_amount, 2) }} goal • {{ $campaign->contributions()->count() }}
                        {{ $campaign->contributions()->count() === 1 ? 'donation' : 'donations' }}
                    </span>
                </div>
            </div>

            <!-- Donate Button -->
            @if (!auth()->check() || (auth()->check() && !auth()->user()->isManager($campaign)))
                <a href="{{ route('contributions.create', $campaign) }}"
                    class="w-full block text-center px-4 py-2 bg-green-800 text-lime-100 font-bold text-sm rounded-full hover:bg-transparent hover:outline-2 hover:outline-green-800 hover:text-green-800 transition-colors mb-4">
                    Donate Now
                </a>
            @endif

            <!-- Manager Actions -->
            @if(auth()->check() && auth()->user()->isManager($campaign))
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <a href="{{ route('campaigns.edit', $campaign) }}"
                        class="flex col-span-1 items-center justify-center text-center px-3 py-1.5 bg-green-800 text-white text-sm rounded-lg hover:bg-green-900 transition-colors">
                        Edit
                    </a>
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
                                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90 mr-2"
                                        onclick="closeModal('campaign-update-modal-{{ $campaign->id }}')">Cancel</button>
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:opacity-90">Send
                                        Update</button>
                                </div>
                            </form>
                        </div>
                    </div>


                    @if(auth()->user()->isManager($campaign))
                        @if (($campaign->raised_amount == 0.0 || $campaign->raised_amount == $campaign->goal_amount) && auth()->user()->isCreator($campaign))
                            <button
                                class="col-span-1 w-full px-3 py-1.5 bg-rose-900 text-white text-sm rounded-lg hover:bg-rose-950 transition-colors"
                                onclick="openModal('delete-campaign-modal-{{ $campaign->id }}')">Delete</button>

                            <div id="delete-campaign-modal-{{ $campaign->id }}"
                                class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                    <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                        onclick="closeModal('delete-campaign-modal-{{ $campaign->id }}')">&times;</button>
                                    <p class="mb-4">Are you sure you want to delete this campaign?</p>
                                    <div class="flex justify-end gap-2">
                                        <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                            onclick="closeModal('delete-campaign-modal-{{ $campaign->id }}')">Cancel</button>
                                        <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-4 py-2 bg-red-600 text-white rounded hover:opacity-90">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="inline-block relative group col-span-1">
                                <button
                                    class="w-full px-3 py-1.5 bg-gray-400 text-white text-sm rounded-lg hover:bg-gray-500 transition-colors cursor-not-allowed"
                                    disabled>Delete</button>
                                <div
                                    class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity text-[12px] bg-gray-800 text-white px-2 py-1 rounded whitespace-nowrap z-10">
                                    @if (auth()->user()->isCreator($campaign))
                                        An ongoing campaign cannot be deleted if it has received contributions.
                                    @else
                                        You must be the owner of the campaign to delete it.
                                    @endif

                                </div>
                            </div>
                        @endif

                    @endif
                    <button
                        class="col-span-full w-full px-3 py-1.5 bg-blue-900 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors"
                        onclick="openModal('campaign-update-modal-{{ $campaign->id }}')">Notify Update</button>
                </div>
            @else
                <!-- Follow/Unfollow Button -->
                @if(auth()->check())
                    @if (auth()->user()->follows($campaign))
                        <form action="{{ route('campaigns.unfollow', $campaign) }}" method="POST" class="follow-form mb-4"
                            data-campaign-id="{{ $campaign->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="follow-button w-full px-4 py-2 bg-lime-100 text-green-800 text-sm font-bold rounded-full hover:bg-lime-50 hover:cursor-pointer transition-colors">
                                Unfollow
                            </button>
                        </form>
                    @else
                        <form action="{{ route('campaigns.follow', $campaign) }}" method="POST" class="follow-form mb-4"
                            data-campaign-id="{{ $campaign->id }}">
                            @csrf
                            <button type="submit"
                                class="follow-button w-full px-4 py-2 bg-lime-100 text-green-800 text-sm font-bold rounded-full hover:bg-lime-50 hover:cursor-pointer transition-colors">
                                Follow
                            </button>
                        </form>
                    @endif
                @else

                    <form action="{{ route('campaigns.follow', $campaign) }}" method="POST" class="mb-4">
                        @csrf
                        <button type="submit"
                            class="w-full px-4 py-2 bg-lime-100 text-green-800 text-sm font-semibold rounded-full hover:bg-lime-200 transition-colors">
                            Follow
                        </button>
                    </form>
                @endif
            @endif

            <!-- Contributions List -->
            @if($campaign->contributions()->count() > 0)
                <div class="border-t border-gray-200 pt-4">
                    @php
                        $topDonation = $campaign->contributions()->orderBy('amount', 'desc')->first();
                        $recentDonation = $campaign->contributions()->latest()->first();
                        $otherDonations = $campaign->contributions()
                            ->whereNotIn('id', [$topDonation->id, $recentDonation->id])
                            ->latest()
                            ->limit(2)
                            ->get();

                        $displayedDonations = collect([$topDonation]);
                        if ($topDonation->id !== $recentDonation->id) {
                            $displayedDonations->push($recentDonation);
                        }
                        $displayedDonations = $displayedDonations->merge($otherDonations);

                        $allContributions = $campaign->contributions()->latest()->get();
                        $visibleIds = $displayedDonations->pluck('id')->toArray();
                    @endphp

                    <div id="contribution-list" class="space-y-3 mb-4 max-h-48 overflow-hidden">
                        @foreach($allContributions as $contribution)
                            @php $isVisible = in_array($contribution->id, $visibleIds); @endphp
                            <div class="flex items-center gap-3 contribution-item {{ $isVisible ? '' : 'hidden extra-contribution' }}"
                                data-amount="{{ $contribution->amount }}">
                                @if($contribution->is_anonymous)
                                    <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="w-5 h-5 text-gray-600">
                                            <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                            <circle cx="12" cy="7" r="4" />
                                        </svg>
                                    </div>
                                @else
                                    @if($contribution->user->profilePicture)
                                        <img src="{{ asset('storage/' . $contribution->user->profilePicture->relative_path) }}"
                                            alt="{{ $contribution->user->name }}" class="w-10 h-10 rounded-full object-cover shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="w-5 h-5 text-gray-600">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                                <circle cx="12" cy="7" r="4" />
                                            </svg>
                                        </div>
                                    @endif
                                @endif

                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-700 font-normal truncate">
                                        {{ $contribution->is_anonymous ? 'Anonymous' : $contribution->user->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        <span
                                            class="font-semibold text-gray-900">€{{ number_format($contribution->amount, 2) }}</span>
                                        •
                                        @if($contribution->id === $topDonation->id)
                                            <span class="font-semibold text-gray-900">Top Donation</span>
                                        @elseif($contribution->id === $recentDonation->id)
                                            <span class="font-semibold text-gray-900">Recent Donation</span>
                                        @else
                                            {{ \Carbon\Carbon::parse($contribution->created_at)->format('M d, Y') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($campaign->contributions()->count() > 4)
                        <button id="see-all"
                            class="w-full px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                            See All {{ $campaign->contributions()->count() }} Donations
                        </button>
                    @endif
                </div>
            @else
                <div class="border-t border-gray-200 pt-4">
                    <p class="text-center text-gray-600 py-8">
                        <strong class="block mb-2">NO CONTRIBUTIONS YET</strong>
                        <span class="text-sm">Be the first to support!</span>
                    </p>
                </div>
            @endif
        </div>
    </div>
@endsection

<script src="{{ asset('js/campaign_page.js') }}" defer></script>