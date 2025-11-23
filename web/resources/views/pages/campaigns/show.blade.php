@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-4">{{ $campaign->title }}</h1>


    <div class="flex gap-2 mb-2">

        <div>
            <span class="inline-block bg-green-300 text-green-800 text-sm px-3 py-1 rounded-full">{{ $campaign->category->name }}</span>
        </div>

        <div class="ml-auto flex gap-2">
            @if(auth()->check())
                @if(auth()->user()->isManager($campaign))
                    <a href="{{ route('campaigns.edit', $campaign) }}" class="px-4 py-2 bg-green-600 text-white rounded hover:opacity-90">Edit</a>

                    @if(auth()->user()->isCreator($campaign))
                        <a href="{{ route('campaigns.destroy', $campaign) }}" class="px-4 py-2 bg-red-600 text-white rounded hover:opacity-90">Delete</a>
                    @endif
                @else
                    @if (auth()->user()->follows($campaign))
                        <form action="{{ route('campaigns.unfollow', $campaign) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded hover:opacity-90">Unfollow</button>
                        </form>
                    @else
                        <form action="{{ route('campaigns.follow', $campaign) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded hover:opacity-90">Follow</button>
                        </form>
                    @endif
                @endif
            @else
                @if (auth()->user()->follows($campaign))
                    <form action="{{ route('campaigns.unfollow', $campaign) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded hover:opacity-90">Unfollow</button>
                    </form>
                @else
                    <form action="{{ route('campaigns.follow', $campaign) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-gray-600 text-white rounded hover:opacity-90">Follow</button>
                    </form>
                @endif
            @endif
        </div>

    </div>

    <div class="text-xs italic mb-6">Created at {{ $campaign->created_at->format('d/m/Y') }}</div>

    <div class="flex gap-3 mb-6">

        <div class="relative w-2/3 overflow-hidden">
            <div class="flex transition-transform duration-500 ease-in-out" id="carousel-track">
                @foreach($campaign->mediaItems as $item)
                    <div class="flex-shrink-0 w-full aspect-[16/9] overflow-hidden rounded-lg bg-black">
                        @if($item->media && $item->media->is_video)
                            <video controls class="w-full h-full object-contain">
                                <source src="{{ Storage::url($item->media->relative_path) }}">
                            </video>
                        @else
                            <img src="{{ Storage::url($item->media->relative_path) }}" alt="" class="w-full h-full object-contain">
                        @endif
                    </div>
                @endforeach
            </div>
            @if($campaign->mediaItems->count() > 1)
            <button id="prev" class="absolute top-1/2 -translate-y-1/2 left-2 bg-black/50 text-white px-3 py-1 rounded-lg hover:bg-black/70">‹</button>
            <button id="next" class="absolute top-1/2 -translate-y-1/2 right-2 bg-black/50 text-white px-3 py-1 rounded-lg hover:bg-black/70">›</button>
            @endif
        </div>

        <div class="w-1/3 p-4 border border-gray-300 rounded-lg">

            <div class="flex gap-2 mb-12 mt-4">

                <div class="w-1/3 h-20">
                    <svg viewBox="0 0 36 36" class="w-full h-full">
                        <path
                            d="M18 2.0845
                            a 15.9155 15.9155 0 0 1 0 31.831
                            a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none"
                            stroke="#e5e7eb"
                            stroke-width="4"
                        />
                        <path
                            d="M18 2.0845
                            a 15.9155 15.9155 0 0 1 0 31.831
                            a 15.9155 15.9155 0 0 1 0 -31.831"
                            fill="none"
                            stroke="#3bc74eff"
                            stroke-width="4"
                            stroke-dasharray="100"
                            stroke-dashoffset="{{ 100 - ($campaign->raised_amount / $campaign->goal_amount) * 100 }}"
                            stroke-linecap="round"
                        />
                    </svg>
                </div>

                <div class="w-2/3">
                    <span class="text-[35px] font-bold">{{ $campaign->raised_amount > 0 ? number_format($campaign->raised_amount, 2) . '€' : '0€' }}</span><br>
                    <span class="text-[15px]">{{ number_format($campaign->goal_amount, 2) }}€ goal until {{ $campaign->deadline->format('d/m/Y') }}</span>
                </div>

            </div>

            @if (auth()->check() && !auth()->user()->isManager($campaign))
            <button class="w-full px-4 py-2 bg-green-900 text-white rounded hover:opacity-90 mb-6">Donate Now</button>
            @endif

            <div class="mt-8">
                @if($campaign->contributions()->count() > 0)
                <span class="text-center text-green-900 font-bold block">{{ $campaign->contributions()->count() === 1 ? '1 Contribution' : $campaign->contributions()->count() . ' Contributions' }}</span>

                <div id="contribution-list" class="max-h-48 overflow-y-auto mb-4 mt-2">
                    @foreach($campaign->contributions()->latest()->get() as $contribution)
                        <div class="border-b border-gray-200 py-2 contribution-item" data-amount="{{ $contribution->amount }}">
                            <span class>{{ $contribution->user->profile_photo_path ? '' : '' }}</span>
                            <span>{{ $contribution->is_anonymous ? 'Anonymous' : $contribution->user->name }}</span><br>
                            <span class="font-semibold">{{ number_format($contribution->amount, 2) }}€</span>
                            <span class="text-xs text-gray-500">{{ $contribution->created_at }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex gap-2">
                    <button id="see-all" class="w-1/2 px-4 py-2 bg-green-900 text-white rounded hover:opacity-90">See All</button>
                    <button id="see-top" class="w-1/2 px-4 py-2 bg-green-900 text-white rounded hover:opacity-90">See Top 3</button>
                </div>
            </div>
                @else
                <p class="text-center mt-30"><strong>NO CONTRIBUTIONS YET</strong></p>
            </div>
                @endif
        </div>
    </div>

    <p class="mb-6">{{ $campaign->description }}</p>

    <div class="mb-6">
        <h2 class="text-2xl font-bold mb-4">Comments</h2>
        <p class="text-gray-500">No comments yet. Be the first to comment!</p>
    </div>

</div>
@endsection


<script src="{{ asset('js/campaign_page.js') }}" defer></script>
