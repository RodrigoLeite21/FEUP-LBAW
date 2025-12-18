@extends('layouts.app')

@section('content')

    <div class="w-full grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="col-span-full flex flex-col md:flex-row md:items-start md:justify-between gap-3">
            <div>
                <h1 class="text-3xl font-bold">{{ $campaign->title }}</h1>
                <h2 class="text-mg text-gray-600">
                    Created on {{ $campaign->created_at->format('F j, Y') }} •
                    Until {{ $campaign->deadline->format('F j, Y') }}
                </h2>
                <div class="mt-1">
                    @if ($campaign->status === 'active')
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-green-100 text-green-800">
                            Active
                        </span>
                    @elseif ($campaign->status === 'suspended')
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-yellow-100 text-yellow-800">
                            Suspended
                        </span>
                    @elseif ($campaign->status === 'completed')
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                            Completed
                        </span>
                    @elseif ($campaign->status === 'canceled')
                        <span class="inline-block px-2 py-1 text-xs font-semibold rounded bg-red-100 text-red-800">
                            Canceled
                        </span>
                    @endif
                </div>
            </div>
        </div>

        @if ($campaign->status === 'completed')
            <div class="col-span-full bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-green-900">Campaign Successfully Funded!</h3>
                        <p class="text-sm text-green-800 mt-1">
                            This campaign reached its funding goal of
                            <strong>€{{ number_format($campaign->goal_amount, 2) }}</strong>.
                            Final amount raised: <strong>€{{ number_format($campaign->raised_amount, 2) }}</strong>
                            ({{ round(($campaign->raised_amount / $campaign->goal_amount) * 100, 1) }}% of goal).
                        </p>
                    </div>
                </div>
            </div>
        @elseif ($campaign->status === 'canceled')
            <div class="col-span-full bg-gray-50 border-l-4 border-gray-500 p-4 rounded-lg shadow">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Campaign Did Not Reach Funding Goal</h3>
                        <p class="text-sm text-gray-700 mt-1">
                            This campaign ended on {{ $campaign->deadline->format('F j, Y') }} without reaching its goal of
                            <strong>€{{ number_format($campaign->goal_amount, 2) }}</strong>.
                            Final amount raised: <strong>€{{ number_format($campaign->raised_amount, 2) }}</strong>
                            ({{ round(($campaign->raised_amount / $campaign->goal_amount) * 100, 1) }}% of goal).
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Left Column - Campaign Content -->
        <div class="w-full lg:col-span-2 order-1">
            <!-- Media Carousel -->
            @if($campaign->mediaItems->count() > 0)
                <div class="relative overflow-hidden mb-6">
                    <div class="flex transition-transform duration-500 ease-in-out" id="carousel-track">
                        @foreach($campaign->mediaItems as $item)
                            <div class="shrink-0 w-full aspect-video overflow-hidden rounded-lg bg-black shadow">
                                @if($item->media && $item->media->is_video)
                                    <video controls class="w-full h-full object-contain">
                                        <source src="{{ $item->media->getUrl() }}">
                                    </video>
                                @else
                                    <img src="{{ $item->media->getUrl() }}" alt="{{ $campaign->title }}"
                                         class="w-full h-full object-contain">
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @if($campaign->mediaItems->count() > 1)
                        <button id="prev"
                                class="absolute top-1/2 -translate-y-1/2 left-2 bg-black/50 text-white px-3 py-1 rounded-lg hover:bg-black/70">‹
                        </button>
                        <button id="next"
                                class="absolute top-1/2 -translate-y-1/2 right-2 bg-black/50 text-white px-3 py-1 rounded-lg hover:bg-black/70">›
                        </button>
                    @endif
                </div>
            @else
                <div class="w-full aspect-video rounded-lg shadow bg-gray-200 flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                         class="lucide lucide-image-icon lucide-image w-6 h-6 text-gray-400">
                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2"/>
                        <circle cx="9" cy="9" r="2"/>
                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>
                    </svg>
                </div>
            @endif

            <div class="flex items-center gap-4 mb-6">
                <div class="flex items-center gap-2 flex-1">
                    @include('partials.avatar', ['user' => $campaign->creator, 'size' => 'sm'])
                    <span class="text-sm text-gray-600">
                        <strong>{{ $campaign->creator->name }}</strong>
                    </span>

                    @auth
                        @if (!auth()->user()->isManager($campaign) && !auth()->user()->is_admin)
                            @if ($hasPendingRequest)
                                <span class="text-xs text-gray-400 italic ml-2">
                                    (Request Pending)
                                </span>
                            @else
                                <form action="{{ route('campaigns.request-manager', $campaign) }}" method="POST"
                                      class="inline ml-2">
                                    @csrf
                                    <button type="submit"
                                            class="text-xs text-blue-600 hover:text-blue-700 hover:underline">
                                        Request to Manage
                                    </button>
                                </form>
                            @endif
                        @else
                            @php
                                $otherManagers = $campaign->managers()
                                    ->where('user_id', '!=', $campaign->creator->id)
                                    ->with(['user.profilePicture'])
                                    ->get()
                                    ->map(fn($cm) => $cm->user)
                                    ->filter();
                            @endphp
                        @endif
                    @endauth
                </div>
                @if($campaign->category)
                    <span class="inline-flex items-center gap-1 text-sm text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                             class="lucide lucide-list-icon lucide-list w-4 h-4">
                            <path d="M3 5h.01"/>
                            <path d="M3 12h.01"/>
                            <path d="M3 19h.01"/>
                            <path d="M8 5h13"/>
                            <path d="M8 12h13"/>
                            <path d="M8 19h13"/>
                        </svg>
                        {{ $campaign->category->name }}
                    </span>
                @endif
            </div>

            @auth
                @if (auth()->user()->isCreator($campaign))
                    @if($otherManagers->count() > 0)
                        <div class="flex items-center gap-3 mb-4 lg:mb-0 lg:ml-4 col-span-full">
                            <span class="text-sm text-gray-600 mr-2">
                                <strong>Managers</strong>
                            </span>
                            <div class="flex items-center -space-x-2 ml-2">
                                @foreach($otherManagers as $manager)
                                    @if($manager->profilePicture)
                                        <img src="{{ $manager->getProfileImage() }}"
                                             alt="{{ $manager->name }}" title="{{ $manager->name }}"
                                             class="w-8 h-8 rounded-full object-cover border-2 border-white shadow-sm">
                                    @else
                                        <div
                                            class="w-8 h-8 rounded-full bg-gray-300 flex items-center justify-center border-2 border-white shadow-sm"
                                            title="{{ $manager->name }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                 viewBox="0 0 24 24" fill="none"
                                                 stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                 stroke-linejoin="round"
                                                 class="w-4 h-4 text-gray-600">
                                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                                <circle cx="12" cy="7" r="4"/>
                                            </svg>
                                        </div>
                                    @endif
                                @endforeach
                                <div
                                    class="w-8 h-8 rounded-full flex items-center justify-center ml-1 cursor-pointer"
                                    title="Manage Team"
                                    onclick="openModal('manage-team-modal-{{ $campaign->id }}')">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-700"
                                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 20h9"></path>
                                        <path
                                            d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @else
                        <button
                            class="col-span-1 px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-950 transition-colors"
                            onclick="openModal('manage-team-modal-{{ $campaign->id }}')">Manage Team
                        </button>
                    @endif
                    <div id="manage-team-modal-{{ $campaign->id }}"
                         class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                        <div
                            class="bg-white rounded-lg w-full max-w-2xl p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                            <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                    onclick="closeModal('manage-team-modal-{{ $campaign->id }}')">&times;</button>
                            <h3 class="text-xl font-bold mb-4">Manage Your Team</h3>
                            <form method="POST" action="{{ route('campaigns.manage.team', $campaign) }}">
                                @csrf
                                <div class="mb-4 relative">
                                    <input type="text" id="user_search" name="user_search"
                                           placeholder="Add a manager"
                                           class="w-full p-2 border border-gray-300 rounded">
                                    <div id="user_search_results"
                                         class="absolute left-0 right-0 bg-white border border-gray-300 rounded mt-1 max-h-48 overflow-y-auto z-10 w-full"></div>
                                </div>
                                <div class="mb-4">
                                    <div id="managers_list" class="flex flex-wrap gap-3">
                                        @forelse ($otherManagers as $manager)
                                            <div
                                                class="manager-item flex flex-col items-center p-2 border border-gray-200 rounded w-26"
                                                data-user-id="{{ $manager->id }}"
                                                data-user-name="{{ $manager->name }}"
                                                data-profile-url="{{ $manager->profilePicture ? $manager->getProfileImage() : '' }}">
                                                @if($manager->profilePicture)
                                                    <img src="{{ $manager->getProfileImage() }}"
                                                         alt="{{ $manager->name }}" title="{{ $manager->name }}"
                                                         class="w-10 h-10 rounded-full object-cover border-2 border-white shadow-sm mb-2">
                                                @else
                                                    <div
                                                        class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center border-2 border-white shadow-sm mb-2"
                                                        title="{{ $manager->name }}">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                             height="16" viewBox="0 0 24 24" fill="none"
                                                             stroke="currentColor" stroke-width="2"
                                                             stroke-linecap="round" stroke-linejoin="round"
                                                             class="w-4 h-4 text-gray-600">
                                                            <path
                                                                d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/>
                                                            <circle cx="12" cy="7" r="4"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                                <span
                                                    class="manager-name text-sm text-center truncate w-full">{{ $manager->name }}</span>
                                                <span
                                                    class="manager-username text-sm text-center truncate w-full">@ {{ $manager->username }}</span>
                                                <button type="button"
                                                        class="manager-remove text-red-500 text-xs mt-2 hover:underline">
                                                    Remove
                                                </button>
                                            </div>
                                        @empty
                                            <p class="text-gray-500" id="no-managers-msg">You're the only manager of
                                                this campaign.</p>
                                        @endforelse
                                    </div>
                                    <div id="managersHiddenInputs"></div>
                                </div>
                                <div class="flex justify-end gap-2">
                                    <button type="button"
                                            class="mr-4 px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors"
                                            onclick="closeModal('manage-team-modal-{{ $campaign->id }}')">Cancel
                                    </button>
                                    <button type="submit"
                                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                        Save Changes
                                    </button>
                                </div>
                            </form>
                            <script src="{{ asset('js/managers_team.js') }}" defer></script>
                        </div>
                    </div>
                @endif
            @endauth

            <div class="w-full h-px bg-gray-200 my-6"></div>
            <!-- Description -->
            <h2 class="text-2xl font-bold mb-4">Description</h2>
            <p class="text-gray-700 mb-6 leading-relaxed">{{ $campaign->description }}</p>
        </div>

        <!-- Right Column - Donation & Contributions Panel -->
        <div class="w-full lg:col-span-1 h-fit flex flex-col gap-2 items-end order-2">
            <div class="w-full lg:col-span-1 rounded-lg shadow border border-gray-300 p-6 h-fit">
                <!-- Circular Progress Bar -->
                <div class="flex gap-4 mb-4">
                    <div class="w-16 h-16 shrink-0">
                        <svg viewBox="0 0 36 36" class="w-full h-full">
                            <path
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none"
                                stroke="#e5e7eb" stroke-width="4"/>
                            <path
                                d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                fill="none"
                                stroke="#15803d" stroke-width="4" stroke-dasharray="100"
                                stroke-dashoffset="{{ 100 - ($campaign->raised_amount / $campaign->goal_amount) * 100 }}"
                                stroke-linecap="round"/>
                        </svg>
                    </div>

                    <div class="flex-1">
                        <span class="text-2xl font-bold text-gray-900 block leading-tight">
                            €{{ number_format($campaign->raised_amount, 2) }} raised
                        </span>
                        <span class="text-xs text-gray-500 block mt-1">
                            €{{ number_format($campaign->goal_amount, 2) }} goal • {{ $contributions->count() }}
                            {{ $contributions->count() === 1 ? 'donation' : 'donations' }}
                        </span>
                    </div>
                </div>

                @if (auth()->check() && auth()->user()->is_admin)
                    <div class="grid grid-cols-1 gap-3 mb-4">
                        @if ($campaign->status === 'active')
                            <form method="POST"
                                  action="{{ route('admin.campaigns.suspend', $campaign->id) }}"
                                  class="inline">
                                @csrf
                                <button type="submit"
                                        class="w-full block text-center px-4 py-2 bg-orange-100 text-orange-600 font-bold text-sm rounded-full hover:bg-orange-50 transition-colors">
                                    Suspend
                                </button>
                            </form>
                        @elseif ($campaign->status === 'suspended')
                            <form method="POST"
                                  action="{{ route('admin.campaigns.activate', $campaign->id) }}"
                                  class="inline">
                                @csrf
                                <button type="submit"
                                        class="w-full block text-center px-4 py-2 bg-green-700 text-white font-bold text-sm rounded-full hover:bg-green-800 transition-colors">
                                    Activate
                                </button>
                            </form>
                        @endif

                        @if ($campaign->status !== 'canceled')
                            @if ($campaign->contributions->count() == 0)
                                <button type="button"
                                        class="w-full block text-center px-4 py-2 bg-red-600 text-white font-bold text-sm rounded-full hover:bg-red-700 transition-colors"
                                        onclick="openModal('delete-campaign-modal-admin-{{ $campaign->id }}')">
                                    Delete
                                </button>

                                <div id="delete-campaign-modal-admin-{{ $campaign->id }}"
                                     class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                    <div
                                        class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                        <button
                                            class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                            onclick="closeModal('delete-campaign-modal-admin-{{ $campaign->id }}')">&times;
                                        </button>
                                        <h3 class="text-lg font-semibold mb-2">Delete Campaign</h3>
                                        <p class="mb-4 text-sm text-gray-600">Are you sure you want to permanently
                                            delete this campaign? This action cannot be undone.</p>
                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                    class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                                    onclick="closeModal('delete-campaign-modal-admin-{{ $campaign->id }}')">
                                                Cancel
                                            </button>
                                            <form method="POST"
                                                  action="{{ route('admin.campaigns.delete', $campaign->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <button type="button"
                                        class="w-full block text-center px-4 py-2 bg-orange-600 text-white font-bold text-sm rounded-full hover:bg-orange-700 transition-colors"
                                        onclick="openModal('cancel-refund-campaign-modal-admin-{{ $campaign->id }}')">
                                    Cancel & Refund
                                </button>

                                <div id="cancel-refund-campaign-modal-admin-{{ $campaign->id }}"
                                     class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                    <div
                                        class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                        <button
                                            class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                            onclick="closeModal('cancel-refund-campaign-modal-admin-{{ $campaign->id }}')">&times;
                                        </button>
                                        <h3 class="text-lg font-semibold mb-2">Cancel Campaign & Refund Contributors</h3>
                                        <p class="mb-4 text-sm text-gray-600">
                                            This campaign has
                                            <strong>{{ $campaign->contributions->count() }} contribution(s)</strong>.
                                            All contributors will be refunded and the campaign status will be set to
                                            <strong>canceled</strong>.
                                            The campaign will remain in the database for record keeping.
                                        </p>
                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                    class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                                    onclick="closeModal('cancel-refund-campaign-modal-admin-{{ $campaign->id }}')">
                                                Back
                                            </button>
                                            <form method="POST"
                                                  action="{{ route('admin.campaigns.cancelRefund', $campaign->id) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                                    Cancel & Refund
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>
                @else
                    <!-- Donate Button -->
                    @if ($campaign->status === 'active')
                        @if (!auth()->check() || !auth()->user()->isManager($campaign))
                            <a href="{{ route('contributions.create', $campaign) }}"
                            class="w-full block text-center px-4 py-2 bg-green-800 text-lime-100 font-bold text-sm rounded-full hover:bg-transparent hover:outline-2 hover:outline-green-800 hover:text-green-800 transition-colors mb-2">
                                Donate Now
                            </a>

                            @auth
                                @php
                                    $isBookmarked = auth()->user()
                                        ->bookmarkedCampaigns()
                                        ->where('campaign_id', $campaign->id)
                                        ->exists();
                                @endphp

                                @if ($isBookmarked)
                                    <form method="POST"
                                        action="{{ route('campaigns.removeBookmark', $campaign) }}"
                                        class="w-full mb-4">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full block text-center px-4 py-2 bg-yellow-500 text-white font-bold text-sm rounded-full hover:bg-yellow-600 transition-colors">
                                            Remove from Saved
                                        </button>
                                    </form>
                                @else
                                    <form method="POST"
                                        action="{{ route('campaigns.bookmark', $campaign) }}"
                                        class="w-full mb-4">
                                        @csrf
                                        <button type="submit"
                                                class="w-full block text-center px-4 py-2 bg-yellow-100 text-yellow-800 font-bold text-sm rounded-full hover:bg-yellow-200 transition-colors">
                                            Add to Saved 
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        @endif
                    @else
                        <p class="w-full text-center px-4 py-2 mb-4 text-sm font-semibold text-yellow-700 bg-yellow-50 border border-yellow-200 rounded-full">
                            This campaign is not active. Contributions are disabled.
                        </p>
                    @endif

                    {{-- Manager Actions (creator or manager) --}}
                    @if(auth()->check() && (auth()->user()->isManager($campaign) || auth()->user()->isCreator($campaign)))
                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <a href="{{ route('campaigns.edit', $campaign) }}"
                               class="flex col-span-1 items-center justify-center text-center px-3 py-1.5 bg-green-800 text-white text-sm rounded-lg hover:bg-green-900 transition-colors">
                                Edit
                            </a>

                            <div id="campaign-update-modal-{{ $campaign->id }}"
                                 class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                <div
                                    class="bg-white rounded-lg w-full max-w-2xl p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                    <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                            onclick="closeModal('campaign-update-modal-{{ $campaign->id }}')">&times;
                                    </button>
                                    <h3 class="text-xl font-bold mb-4">Notify Update</h3>
                                    <form method="POST" action="{{ route('campaigns.updates.store', $campaign) }}">
                                        @csrf
                                        <div class="mb-4">
                                            <label for="message"
                                                   class="block text-gray-700 font-bold mb-2"></label>
                                            <textarea id="message" name="message" rows="4"
                                                      placeholder="Write an update for users who bookmarked this campaign..."
                                                      class="w-full p-2 border border-gray-300 rounded"
                                                      required></textarea>
                                        </div>
                                        <div class="flex justify-end">
                                            <button type="button"
                                                    class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90 mr-2"
                                                    onclick="closeModal('campaign-update-modal-{{ $campaign->id }}')">
                                                Cancel
                                            </button>
                                            <button type="submit"
                                                    class="px-4 py-2 bg-blue-600 text-white rounded hover:opacity-90">
                                                Send Update
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            @if (($campaign->raised_amount == 0.0 || $campaign->raised_amount == $campaign->goal_amount) && auth()->user()->isCreator($campaign))
                                <button
                                    class="col-span-1 w-full px-3 py-1.5 bg-rose-900 text-white text-sm rounded-lg hover:bg-rose-950 transition-colors"
                                    onclick="openModal('delete-campaign-modal-{{ $campaign->id }}')">Delete
                                </button>

                                <div id="delete-campaign-modal-{{ $campaign->id }}"
                                     class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                    <div
                                        class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                        <button
                                            class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                            onclick="closeModal('delete-campaign-modal-{{ $campaign->id }}')">&times;
                                        </button>
                                        <p class="mb-4">Are you sure you want to delete this campaign?</p>
                                        <div class="flex justify-end gap-2">
                                            <button type="button"
                                                    class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                                    onclick="closeModal('delete-campaign-modal-{{ $campaign->id }}')">
                                                Cancel
                                            </button>
                                            <form action="{{ route('campaigns.destroy', $campaign) }}" method="POST"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-4 py-2 bg-red-600 text-white rounded hover:opacity-90">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="inline-block relative group col-span-1">
                                    <button
                                        class="w-full px-3 py-1.5 bg-gray-400 text-white text-sm rounded-lg hover:bg-gray-500 transition-colors cursor-not-allowed"
                                        disabled>Delete
                                    </button>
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

                            <button
                                class="col-span-full w-full px-3 py-1.5 bg-blue-900 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors"
                                onclick="openModal('campaign-update-modal-{{ $campaign->id }}')">Notify Update
                            </button>
                        </div>
                    @endif
                @endif

                <!-- Contributions List -->
                @if($contributions->count() > 0)
                    <div class="border-t border-gray-200 pt-4">
                        @php
                            $topDonation = $contributions->sortByDesc('amount')->first();
                            $recentDonation = $contributions->sortByDesc('created_at')->first();

                            $visibleIds = collect()
                                ->when($topDonation, fn($c) => $c->push($topDonation->id))
                                ->when($recentDonation && $recentDonation->id !== ($topDonation->id ?? null), fn($c) => $c->push($recentDonation->id))
                                ->all();

                            $otherDonations = $contributions
                                ->whereNotIn('id', $visibleIds)
                                ->sortByDesc('created_at')
                                ->values()
                                ->take(2);

                            $displayedDonations = collect();
                            if ($topDonation) {
                                $displayedDonations->push($topDonation);
                            }
                            if ($recentDonation && $recentDonation->id !== ($topDonation->id ?? null)) {
                                $displayedDonations->push($recentDonation);
                            }
                            $displayedDonations = $displayedDonations->merge($otherDonations);

                            $allContributions = $contributions;
                            $visibleIds = $displayedDonations->pluck('id')->toArray();
                        @endphp

                        <div id="contribution-list" class="space-y-3 mb-4 max-h-48 overflow-hidden">
                            @foreach($allContributions as $contribution)
                                @php $isVisible = in_array($contribution->id, $visibleIds); @endphp
                                <div
                                    class="flex items-center gap-3 contribution-item {{ $isVisible ? '' : 'hidden extra-contribution' }}"
                                    data-amount="{{ $contribution->amount }}">
                                    @include('partials.avatar', [
                                        'user' => $contribution->is_anonymous ? null : $contribution->user,
                                        'size' => 'md',
                                        'class' => 'shrink-0'
                                    ])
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

                        @if($contributions->count() > 4)
                            <button type="button"
                                    onclick="openModal('contributions-modal')"
                                    class="w-full px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                See All {{ $contributions->count() }} Donations
                            </button>

                            <div id="contributions-modal"
                                 class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                <div class="bg-white rounded-lg w-full max-w-2xl p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                    <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                            onclick="closeModal('contributions-modal')">&times;</button>

                                    <div class="flex items-start justify-between gap-4 mb-4">
                                        <div class="flex flex-col">
                                            <h3 class="text-lg font-semibold">All Donations</h3>
                                            <p class="text-sm text-gray-600 mt-1">€{{ $contributions->sum('amount') }} raised • {{ $contributions->count() }} donations</p>
                                        </div>

                                        <div class="flex flex-col items-end text-sm text-black mr-4">
                                            <label for="modal-sort" class="text-sm font-semibold inline-flex items-center gap-1 mb-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                        class="lucide lucide-arrow-down-up w-4 h-4">
                                                    <path d="m3 16 4 4 4-4" />
                                                    <path d="M7 20V4" />
                                                    <path d="m21 8-4-4-4 4" />
                                                    <path d="M17 4v16" />
                                                </svg>
                                                Sort by
                                            </label>
                                            <select id="modal-sort" class="text-sm border border-gray-300 px-2 h-9 rounded-lg">
                                                <option value="newest">Newest</option>
                                                <option value="highest">Highest amount</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="w-full max-h-80 overflow-y-auto space-y-3 pb-2" id="contributions-list-modal">
                                        @foreach($allContributions as $contribution)
                                            <div class="flex items-center gap-3 contribution-item-modal"
                                                 data-amount="{{ $contribution->amount }}"
                                                 data-created-at="{{ $contribution->created_at->toIsoString() }}">
                                                @include('partials.avatar', [
                                                    'user' => $contribution->is_anonymous ? null : $contribution->user,
                                                    'size' => 'md',
                                                    'class' => 'shrink-0'
                                                ])
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm text-gray-700 font-normal truncate">
                                                        {{ $contribution->is_anonymous ? 'Anonymous' : $contribution->user->name }}
                                                    </p>
                                                    <p class="text-xs text-gray-500">
                                                        <span class="font-semibold text-gray-900">€{{ number_format($contribution->amount, 2) }}</span>
                                                        • {{ \Carbon\Carbon::parse($contribution->created_at)->format('M d, Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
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

            @auth
                @if (!auth()->user()->isManager($campaign) && !auth()->user()->is_admin)
                    <div class="mt-2 md:mt-0 flex items-center gap-2">
                        @include('partials.report-modal', [
                            'id' => 'report-campaign-' . $campaign->id,
                            'title' => 'Report campaign',
                            'action' => route('reports.campaign.store', $campaign),
                        ])
                    </div>
                @endif
            @endauth
        </div>

        <!-- Comments Section -->
        <div class="w-full lg:col-span-2 order-3">
            <div class="mb-4">
                <h2 class="text-xl font-bold">Comments</h2>
                <p class="text-sm text-gray-600 mt-1" id="comment-count">
                    {{ $campaign->comments->count() }} {{ $campaign->comments->count() === 1 ? 'comment' : 'comments' }}
                </p>
            </div>

            @auth
                @if ($campaign->status === 'active' && !auth()->user()->is_admin)
                    <form id="comment-form" class="mb-6">
                        @csrf
                        <textarea id="comment-content" name="content" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent focus:outline-none resize-none"
                                  placeholder="Write a comment..." required></textarea>
                        <div class="mt-2 flex justify-end">
                            <button type="submit"
                                    class="px-4 py-2 bg-green-700 text-white rounded-lg hover:bg-green-800 transition-colors">
                                Post Comment
                            </button>
                        </div>
                    </form>
                @elseif ($campaign->status !== 'active')
                    <p class="mb-6 text-sm text-gray-500">
                        Comments are disabled for inactive campaigns.
                    </p>
                @endif
            @endauth

            <div id="comments-list" class="divide-y divide-gray-100">
                @if($campaign->comments->isEmpty())
                    <p class="text-gray-500 py-4" id="no-comments-msg">No comments yet. Be the first to comment!</p>
                @else
                    @foreach($campaign->comments as $comment)
                        <div class="py-4 relative group" data-comment-id="{{ $comment->id }}">
                            @auth
                                @if($comment->user_id === auth()->id())
                                    <div
                                        class="absolute top-4 right-0 flex gap-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                        <button onclick="editComment({{ $comment->id }})"
                                                class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-full transition-colors"
                                                title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                 viewBox="0 0 20 20" fill="currentColor">
                                                <path
                                                    d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                                            </svg>
                                        </button>
                                        <button onclick="openModal('delete-comment-modal-{{ $comment->id }}')"
                                                class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-full transition-colors"
                                                title="Delete">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                 viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd"
                                                      d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                      clip-rule="evenodd"/>
                                            </svg>
                                        </button>
                                    </div>

                                    <div id="delete-comment-modal-{{ $comment->id }}"
                                         class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                                        <div
                                            class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                                            <button
                                                class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                                onclick="closeModal('delete-comment-modal-{{ $comment->id }}')">&times;
                                            </button>
                                            <p class="mb-4">Are you sure you want to delete this comment?</p>
                                            <div class="flex justify-end gap-2">
                                                <button type="button"
                                                        class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                                        onclick="closeModal('delete-comment-modal-{{ $comment->id }}')">
                                                    Cancel
                                                </button>
                                                <button type="button"
                                                        onclick="deleteComment({{ $comment->id }})"
                                                        class="px-4 py-2 bg-red-600 text-white rounded hover:opacity-90">
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endauth

                            <div class="flex items-start gap-4">
                                @include('partials.avatar', ['user' => $comment->user, 'size' => 'md', 'class' => 'shrink-0'])
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="font-medium text-sm text-gray-900">
                                            {{ $comment->user ? $comment->user->name : 'deleted user' }}
                                        </span>
                                        <span class="text-xs text-gray-500">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-800 comment-content wrap-break-word">
                                        {{ $comment->content }}
                                    </p>

                                    <div class="mt-2 flex items-center gap-3">
                                        @auth
                                            @if($comment->user_id === auth()->id())
                                                <form class="edit-form hidden flex-1">
                                                    @csrf
                                                    <textarea name="content" rows="3"
                                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent focus:outline-none resize-none"
                                                              required>{{ $comment->content }}</textarea>
                                                    <div class="mt-2 flex gap-2">
                                                        <button type="submit"
                                                                class="px-3 py-1 bg-green-700 text-white text-sm rounded hover:bg-green-800">
                                                            Save
                                                        </button>
                                                        <button type="button"
                                                                onclick="cancelEdit({{ $comment->id }})"
                                                                class="px-3 py-1 bg-gray-300 text-gray-700 text-sm rounded hover:bg-gray-400">
                                                            Cancel
                                                        </button>
                                                    </div>
                                                </form>
                                            @elseif (auth()->user()->is_admin)
                                                <div class="ml-auto">
                                                    <button type="button"
                                                            onclick="adminDeleteComment({{ $comment->id }})"
                                                            class="px-3 py-1.5 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                                        Delete Comment
                                                    </button>
                                                </div>
                                            @elseif ($comment->user_id !== auth()->id())
                                                <div class="ml-auto">
                                                    @include('partials.report-modal', [
                                                        'id' => 'report-comment-' . $comment->id,
                                                        'title' => 'Report comment',
                                                        'action' => route('reports.comment.store', $comment),
                                                    ])
                                                </div>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <script src="{{ asset('js/modal.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Carousel
            const track = document.getElementById('carousel-track');
            if (track) {
                const slides = Array.from(track.children);
                const prevButton = document.getElementById('prev');
                const nextButton = document.getElementById('next');
                let currentIndex = 0;

                function updateCarousel() {
                    const offset = -currentIndex * 100;
                    track.style.transform = `translateX(${offset}%)`;
                }

                if (prevButton && nextButton && slides.length > 1) {
                    prevButton.addEventListener('click', () => {
                        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
                        updateCarousel();
                    });

                    nextButton.addEventListener('click', () => {
                        currentIndex = (currentIndex + 1) % slides.length;
                        updateCarousel();
                    });
                }
            }

            // Modal sorting for contributions
            function sortModalContributions() {
                const list = document.getElementById('contributions-list-modal');
                if (!list) return;

                const mode = document.getElementById('modal-sort')?.value || 'newest';
                const items = Array.from(list.querySelectorAll('.contribution-item-modal'));

                items.forEach((it, idx) => {
                    if (typeof it.dataset.originalIndex === 'undefined' || it.dataset.originalIndex === '') {
                        it.dataset.originalIndex = idx;
                    }
                });

                items.sort((a, b) => {
                    if (mode === 'newest') {
                        const ta = Date.parse(a.dataset.createdAt || a.getAttribute('data-created-at')) || 0;
                        const tb = Date.parse(b.dataset.createdAt || b.getAttribute('data-created-at')) || 0;
                        if (tb !== ta) return tb - ta;
                    } else if (mode === 'highest') {
                        const va = parseFloat(a.dataset.amount || a.getAttribute('data-amount')) || 0;
                        const vb = parseFloat(b.dataset.amount || b.getAttribute('data-amount')) || 0;
                        if (vb !== va) return vb - va;
                    }
                    return (parseInt(a.dataset.originalIndex, 10) || 0) - (parseInt(b.dataset.originalIndex, 10) || 0);
                });

                const frag = document.createDocumentFragment();
                items.forEach(it => frag.appendChild(it));
                list.appendChild(frag);
            }

            const modalSortEl = document.getElementById('modal-sort');
            if (modalSortEl) {
                modalSortEl.addEventListener('change', sortModalContributions);
                modalSortEl.addEventListener('input', sortModalContributions);
            }

            document.addEventListener('click', (e) => {
                if (e.target && e.target.getAttribute('onclick')?.includes("openModal('contributions-modal')")) {
                    setTimeout(() => {
                        sortModalContributions();
                        const list = document.getElementById('contributions-list-modal');
                        if (list) {
                            list.classList.remove('overflow-hidden');
                            list.classList.add('overflow-y-auto');
                            list.style.maxHeight = list.style.maxHeight || '24rem';
                        }
                    }, 50);
                }
            });
        });

        // Comments AJAX handlers (edit/delete)
        async function deleteComment(commentId) {
            const url = `/comments/${commentId}`;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const response = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
            });

            if (response.ok) {
                const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
                if (commentElement) commentElement.remove();

                const countElement = document.getElementById('comment-count');
                if (countElement) {
                    const text = countElement.textContent.trim();
                    const currentCount = parseInt(text, 10) || 0;
                    const newCount = Math.max(0, currentCount - 1);

                    countElement.textContent = `${newCount} ${newCount === 1 ? 'comment' : 'comments'}`;
                }

                const noCommentsMsg = document.getElementById('no-comments-msg');
                const list = document.getElementById('comments-list');
                if (list && list.children.length === 0 && !noCommentsMsg) {
                    const p = document.createElement('p');
                    p.id = 'no-comments-msg';
                    p.className = 'text-gray-500 py-4';
                    p.textContent = 'No comments yet. Be the first to comment!';
                    list.appendChild(p);
                }

                closeModal(`delete-comment-modal-${commentId}`);
            } else {
                alert('Could not delete comment. Please try again.');
            }
        }

        function editComment(commentId) {
            const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
            if (!commentElement) return;

            const contentElement = commentElement.querySelector('.comment-content');
            const form = commentElement.querySelector('.edit-form');

            if (contentElement && form) {
                contentElement.classList.add('hidden');
                form.classList.remove('hidden');
            }
        }

        function cancelEdit(commentId) {
            const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
            if (!commentElement) return;

            const contentElement = commentElement.querySelector('.comment-content');
            const form = commentElement.querySelector('.edit-form');

            if (contentElement && form) {
                form.classList.add('hidden');
                contentElement.classList.remove('hidden');
            }
        }

        async function adminDeleteComment(commentId) {
            if (!confirm('Are you sure you want to delete this comment?')) {
                return;
            }

            const url = `/admin/comments/${commentId}`;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const response = await fetch(url, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                },
            });

            if (response.ok) {
                const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
                if (commentElement) commentElement.remove();

                const countElement = document.getElementById('comment-count');
                if (countElement) {
                    const text = countElement.textContent.trim();
                    const currentCount = parseInt(text, 10) || 0;
                    const newCount = Math.max(0, currentCount - 1);

                    countElement.textContent = `${newCount} ${newCount === 1 ? 'comment' : 'comments'}`;
                }

                const noCommentsMsg = document.getElementById('no-comments-msg');
                const list = document.getElementById('comments-list');
                if (list && list.children.length === 0 && !noCommentsMsg) {
                    const p = document.createElement('p');
                    p.id = 'no-comments-msg';
                    p.className = 'text-gray-500 py-4';
                    p.textContent = 'No comments yet. Be the first to comment!';
                    list.appendChild(p);
                }
            } else {
                alert('Could not delete comment. Please try again.');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const commentForm = document.getElementById('comment-form');
            if (!commentForm) return;

            commentForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                const content = document.getElementById('comment-content').value.trim();
                if (!content) return;

                const url = "{{ route('campaigns.comments.store', $campaign) }}";
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ content }),
                });

                if (response.ok) {
                    const data = await response.json();

                    const list = document.getElementById('comments-list');
                    const noCommentsMsg = document.getElementById('no-comments-msg');
                    if (noCommentsMsg) noCommentsMsg.remove();

                    const newComment = document.createElement('div');
                    newComment.className = 'py-4 relative group';
                    newComment.setAttribute('data-comment-id', data.comment.id);
                    newComment.innerHTML = data.html;
                    list.prepend(newComment);

                    const countElement = document.getElementById('comment-count');
                    if (countElement) {
                        const text = countElement.textContent.trim();
                        const currentCount = parseInt(text, 10) || 0;
                        const newCount = currentCount + 1;

                        countElement.textContent = `${newCount} ${newCount === 1 ? 'comment' : 'comments'}`;
                    }

                    document.getElementById('comment-content').value = '';
                } else {
                    alert('Could not post comment. Please try again.');
                }
            });
        });
    </script>
@endsection
