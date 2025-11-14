@extends('layouts.app')

@section('content')
    <div class="w-full flex flex-col gap-4 items-center">
        <h1 class="text-4xl font-bold text-center">Find fundraisers</h1>
        <h2 class="text text-gray-600 text-center">Find fundraisers by person&apos;s name, location, title, or keyword</h2>
        <form method="get" class="w-full max-w-lg relative flex items-center">
            <input name="search" id="search"
                class="w-full h-12 rounded-full pl-6 text-sm bg-gray-100 focus:outline focus:outline-green-800 text-black focus:shadow"
                placeholder="Search for a campaign" value="{{ old('search', request('search')) }}" />
            <button type="submit" id="searchSubmitButton"
                class="items-center justify-center hover:scale-105 transition-transform hover:cursor-pointer h-3 w-6 hidden shadow-xl absolute right-4 z-10">
                <img src="{{url('/images/enter.png')}}" />
            </button>
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const input = document.getElementById("search");
                    const button = document.getElementById("searchSubmitButton");

                    const originalValue = input.value;

                    function updateButtonVisibility() {
                        if (input.value.trim() !== originalValue.trim()) {
                            button.classList.remove("hidden");
                            button.classList.add("flex");
                        } else {
                            button.classList.add("hidden");
                            button.classList.remove("flex");
                        }
                    }

                    input.addEventListener("input", updateButtonVisibility);

                    updateButtonVisibility();
                });
            </script>
        </form>
        <div class="flex flex-col gap-6 w-full mt-4">
            <form method="get" class="flex flex-col gap-2 items-start w-full">
                <div class="w-full flex flex-row gap-2 flex-wrap items-end">
                    <div class="grow sm:max-w-3xs flex flex-col gap-0.5 items-start">
                        <label for="category" class="text-sm font-semibold">Filter by category</label>
                        <select name="category" class="w-full text-sm border border-gray-300 px-2 shadow h-8 rounded-lg"
                            onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grow sm:max-w-[150px] flex flex-col gap-0.5 items-start">
                        <label for="status" class="text-sm font-semibold">Filter by status</label>
                        <select name="status" class="w-full text-sm border border-gray-300 px-2 shadow h-8 rounded-lg"
                            onchange="this.form.submit()">
                            <option value="">Any status</option>
                            <option value="active" @selected(request('status') == 'active')>Active</option>
                            <option value="completed" @selected(request('status') == 'completed')>Completed</option>
                            <option value="closed" @selected(request('status') == 'closed')>Closed</option>
                        </select>
                    </div>

                    <div class="grow sm:max-w-[150px] flex flex-col gap-0.5 items-start">
                        <label for="status" class="text-sm font-semibold">Sort by</label>
                        <select name="sort" class="w-full text-sm border border-gray-300 px-2 shadow h-8 rounded-lg"
                            onchange="this.form.submit()">
                            <option value="newest" @selected(request('sort') == 'newest')>Newest</option>
                            <option value="oldest" @selected(request('sort') == 'oldest')>Oldest</option>
                            <option value="goal" @selected(request('sort') == 'goal')>Highest Goal</option>
                            <option value="raised" @selected(request('sort') == 'raised')>Most Raised</option>
                            <option value="ending" @selected(request('sort') == 'ending')>Ending Soon</option>
                        </select>
                    </div>
                    @if (request()->hasAny(['category', 'status', 'sort', 'search']))

                        <a href="{{ route('home') }}"
                            class="sm:max-w-fit grow sm:ml-auto flex flex-row justify-between items-center gap-2 text-sm font-semibold shrink-0 bg-gray-50 hover:bg-gray-100 hover:border-gray-200 transition-colors transiton border border-gray-100 shadow h-8 px-3 rounded-lg">
                            Clear filters
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-trash2-icon lucide-trash-2 w-4 h-4">
                                <path d="M10 11v6" />
                                <path d="M14 11v6" />
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                <path d="M3 6h18" />
                                <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                            </svg>

                        </a>


                    @endif
                </div>
                {{-- Preserve search --}}
                <input type="hidden" name="search" value="{{ request('search') }}" />
            </form>
            @if ($search)
                <div class="w-full flex flex-row items-start -mt-4">
                    <p class="text-gray-600 text-sm">Showing results for: <b>{{ $search }}</b></p>
                    <form method="get" class="flex items-center justify-center">
                        @if (request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}" />
                        @endif
                        @if (request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}" />
                        @endif
                        @if (request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}" />
                        @endif
                        <button type="submit" class="w-3 h-3 items-center hover:cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-x-icon lucide-x">
                                <path d="M18 6 6 18" />
                                <path d="m6 6 12 12" />
                            </svg>
                        </button>
                    </form>
                </div>
            @endif
            <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-4">
                @forelse ($campaigns as $campaign)
                    @include('partials._campaign-card', ['campaign' => $campaign])
                @empty
                    <div class="col-span-full text-left text-gray-500 text-sm">
                        <p class="">No results match your filters, try adjusting them.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $campaigns->links('vendor.pagination.tailwind') }}
            </div>
        </div>
    </div>
@endsection