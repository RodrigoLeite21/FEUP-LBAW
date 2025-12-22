@extends('layouts.app')

@section('title', 'Contribute to ' . $campaign->title . ' – Fundly')

@section('content')
    <div class="w-full grid grid-cols-1 lg:grid-cols-7 gap-6">
        <div class="w-full lg:col-span-4 rounded-lg shadow border border-gray-300 p-6">
            <h2 class="text-2xl font-bold mb-4">Campaign Details</h2>

            @if ($campaign->mediaItems->first())
                <div class="mb-6">
                    @if ($campaign->mediaItems->first()->media->is_video)
                        <video class="w-full h-auto aspect-video object-cover rounded-lg shadow" controls
                            src="{{ $campaign->mediaItems->first()->media->getUrl() }}"></video>
                    @else
                        <img class="w-full h-auto aspect-video object-cover rounded-lg shadow"
                            src="{{ $campaign->mediaItems->first()->media->getUrl() }}"
                            alt="{{ $campaign->title }}">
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

            <h3 class="text-xl font-bold mb-3">{{ $campaign->title }}</h3>

            <div class="flex items-center gap-2 mb-4 text-gray-600">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="lucide lucide-user-icon lucide-user w-4 h-4">
                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
                <span class="text-sm">Created by <strong>{{ $campaign->creator->name }}</strong></span>
            </div>

            <p class="text-gray-700 mb-6">{{ $campaign->description }}</p>

            @php
                $progress = $campaign->goal_amount > 0 ? ($campaign->raised_amount / $campaign->goal_amount) * 100 : 0;
                $displayWidth = $progress > 0 && $progress < 3 ? 3 : $progress;

                if ($displayWidth < 5) {
                    $barColor = 'bg-green-700';
                } elseif ($displayWidth < 15) {
                    $barColor = 'bg-gradient-to-r from-green-400 to-green-600';
                } else {
                    $barColor = 'bg-gradient-to-r from-green-500 to-green-700';
                }
            @endphp
            <div class="w-full flex items-center justify-start rounded-full h-4 bg-gray-300 overflow-hidden mb-4">
                <div class="h-4 transition-all {{ $barColor }}" style="width: {{ $displayWidth }}%;">
                </div>
            </div>

            <div class="grid min-[500px]:grid-cols-5 grid-cols-2 gap-4 mb-4">
                <div class="w-full min-[500px]:col-span-3">
                    <p class="text-2xl font-bold text-green-700">€{{ number_format($campaign->raised_amount, 2) }}</p>
                    <p class="text-sm text-gray-600">raised of €{{ number_format($campaign->goal_amount, 2) }}</p>
                </div>
                <div class="w-full flex flex-col min-[500px]:items-start items-end col-span-1">
                    <p class="text-2xl font-bold text-gray-800">{{ number_format($progress, 1) }}%</p>
                    <p class="text-sm text-gray-600">funded</p>
                </div>
                <div class="w-full col-span-1">
                    <p class="text-2xl font-bold text-gray-800">
                        {{ $campaign->deadline ? max(0, (int) now()->diffInDays(\Carbon\Carbon::parse($campaign->deadline), false)) : 'N/A' }}
                    </p>
                    <p class="text-sm text-gray-600">days to go</p>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-gray-200">
                @if ($campaign->category)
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
                <span class="inline-flex items-center gap-1 text-sm text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                        <line x1="16" y1="2" x2="16" y2="6" />
                        <line x1="8" y1="2" x2="8" y2="6" />
                        <line x1="3" y1="10" x2="21" y2="10" />
                    </svg>
                    <strong>Deadline:</strong>
                    {{ $campaign->deadline ? \Carbon\Carbon::parse($campaign->deadline)->format('M d, Y') : 'No deadline' }}
                </span>
            </div>
        </div>


        <form class="w-full lg:col-span-3 rounded-lg shadow border border-gray-300 p-6 flex flex-col h-fit" method="POST"
            action="{{ route('contributions.store', $campaign->id) }}">
            @csrf
            <input type="hidden" name="campaign_id" value="{{ $campaign->id }}">

            <h2 class="text-2xl font-bold mb-6">Make a Contribution</h2>

            <div class="flex flex-col gap-2 mb-4">
                <label for="amount" class="text-sm font-semibold text-gray-700">Contribution Amount (€)</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 font-medium">€</span>
                    <input type="number" step="0.01" min="0.01" name="amount" id="amount" value="{{ old('amount') }}"
                        class="appearance-none w-full pl-8 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                        style="@error('amount') border-color: #ef4444; @enderror" placeholder="0.00" required>
                </div>
                @error('amount')
                    <span id="amount-error" class="text-xs text-red-600" role="alert">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-start gap-3 mb-6 p-4 bg-gray-50 rounded-lg">
                <input type="hidden" name="is_anonymous" value="0">
                <input type="checkbox" name="is_anonymous" id="is_anonymous" value="1" {{ old('is_anonymous') ? 'checked' : '' }}
                    class="mt-1 w-4 h-4 text-green-700 border-gray-300 rounded focus:ring-green-500">
                <label for="is_anonymous" class="text-sm text-gray-700 cursor-pointer select-none">
                    <span class="font-semibold">Contribute anonymously</span>
                    <p class="text-xs text-gray-500 mt-1">Your name will not be displayed publicly with this contribution.</p>
                </label>
            </div>

            <button type="submit"
                class="w-full py-3 px-4 bg-green-700 text-white font-bold rounded-lg hover:bg-green-800 transition-colors focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                Submit Contribution
            </button>

            @if ($errors->has('error'))
                <p class="text-sm text-red-600 text-center mt-3">
                    {{ $errors->first('error') }}
                </p>
            @endif

            <p class="text-xs text-gray-500 text-center mt-4">
                By contributing, you agree to our terms of service
            </p>
        </form>
    </div>
@endsection