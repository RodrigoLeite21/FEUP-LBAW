<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    @stack('styles')

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @auth
        <script src="{{ asset('js/notifications.js') }}" defer></script>
        <script src="{{ asset('js/modal.js') }}" defer></script>
        <script src="{{ asset('js/bookmark.js') }}" defer></script>
    @endauth
    @stack('scripts')
</head>

<body>
    <a href="#content"
       class="fixed left-4 top-4 z-[10000] -translate-y-16 focus:translate-y-0 transition-transform bg-green-800 text-white px-4 py-2 rounded-full text-sm font-semibold shadow">
        Skip to main content
    </a>

    <main>
        <header class="fixed z-50 w-full flex flex-col items-center bg-green-700 text-white shadow">
            <div class="w-full max-w-7xl px-4 mx-auto flex flex-row justify-between items-center h-16 relative">
                <h1 class="text-xl uppercase font-black hover:scale-105 transition-transform">
                    <a href="{{ route('home') }}">Fundly</a>
                </h1>
                <div class="flex flex-row items-center gap-4 justify-start">
                    <div class="md:flex hidden flex-row items-center gap-4 justify-start">
                        @if (!auth()->user() || !auth()->user()->is_admin)
                            <p class="text-sm font-bold uppercase hover:animate-pulse">
                                <a class="flex flex-row items-center justify-center gap-2"
                                   href="{{ route('campaigns.create') }}">Fundraise <svg xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-handshake-icon lucide-handshake w-5 h-5">
                                        <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                                        <path
                                            d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
                                        <path d="m21 3 1 11h-2" />
                                        <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
                                        <path d="M3 4h8" />
                                    </svg></a>
                            </p>
                        @endif
                        <p class="text-sm font-bold uppercase hover:animate-pulse">
                            <a href="{{ route('faq') }}">FAQ</a>
                        </p>
                        <p class="text-sm font-bold uppercase hover:animate-pulse">
                            <a href="{{ route('contact') }}">Contact Us</a>
                        </p>
                        <p class="text-sm font-bold uppercase hover:animate-pulse">
                            <a href="{{ route('about') }}">About Us</a>
                        </p>
                        <div class="w-px bg-white h-6"></div>
                        @unless (Request::is('/'))
                            <form method="get" action="{{ route('home') }}"
                                  class="lg:flex relative hidden flex-row items-center">
                                <input name="search" id="search" value="{{ request('search') }}"
                                       class="lg:w-3xs w-[210px] h-8 rounded-full pl-4 text-sm bg-gray-50 
                                       focus:outline focus:outline-green-800 text-black focus:shadow"
                                       placeholder="Search for a campaign" />
                                <button id="searchSubmitButton" type="submit"
                                    class="hidden items-center hover:scale-105 transition-transform hover:cursor-pointer justify-center h-3 w-6  shadow-xl absolute right-4 z-10">
                                    <img src="{{ url('/images/enter.png') }}" alt="Submit Search" />
                                </button>
                            </form>
                            <button class="lg:hidden flex items-center justify-center w-6 h-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     class="lucide lucide-search-icon lucide-search">
                                    <path d="m21 21-4.34-4.34" />
                                    <circle cx="11" cy="11" r="8" />
                                </svg>
                            </button>
                        @endunless
                        @auth
                            <div class="relative">
                                <button id="profileDropdownButton" class="flex items-center hover:cursor-pointer">
                                    @include('partials.avatar', ['user' => Auth::user(), 'size' => 'sm', 'class' => 'shadow-lg'])
                                </button>

                                <!-- Dropdown -->
                                <div id="profileDropdownMenu"
                                     class="hidden absolute right-0 mt-2 w-72 bg-white text-black rounded-md shadow-md py-2 z-50">
                                    <a href="{{ route('profile.show') }}"
                                       class="px-4 py-2 text-sm hover:bg-gray-100 flex flex-row items-center justify-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                             class="lucide lucide-circle-user-icon lucide-circle-user w-4 h-4">
                                            <circle cx="12" cy="12" r="10" />
                                            <circle cx="12" cy="10" r="3" />
                                            <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662" />
                                        </svg>
                                        Profile
                                    </a>
                                    @if (auth()->user() && !auth()->user()->is_admin)
                                        <a href="{{ route('profile.campaigns.show') }}"
                                           class="px-4 py-2 text-sm hover:bg-gray-100 flex flex-row items-center justify-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 class="lucide lucide-handshake-icon lucide-handshake w-4 h-4">
                                                <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                                                <path
                                                    d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
                                                <path d="m21 3 1 11h-2" />
                                                <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
                                                <path d="M3 4h8" />
                                            </svg>
                                            My Campaigns
                                        </a>
                                        <a href="{{ route('profile.bookmarked.show') }}"
                                           class="px-4 py-2 text-sm hover:bg-gray-100 flex flex-row items-center justify-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 class="lucide lucide-bookmark-icon lucide-bookmark w-4 h-4">
                                                <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z" />
                                            </svg>
                                            My Saved Campaigns
                                        </a>
                                        <a href="{{ route('profile.contributions.show') }}"
                                           class="px-4 py-2 text-sm hover:bg-gray-100 flex flex-row items-center justify-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 class="lucide lucide-hand-heart-icon lucide-hand-heart w-4 h-4">
                                                <path d="M11 14h2a2 2 0 0 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
                                                <path
                                                    d="m14.45 13.39 5.05-4.694C20.196 8 21 6.85 21 5.75a2.75 2.75 0 0 0-4.797-1.837.276.276 0 0 1-.406 0A2.75 2.75 0 0 0 11 5.75c0 1.2.802 2.248 1.5 2.946L16 11.95" />
                                                <path d="m2 15 6 6" />
                                                <path
                                                    d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a1 1 0 0 0-2.75-2.91" />
                                            </svg>
                                            My Contributions
                                        </a>
                                    @else
                                        <a href="{{ route('admin.show') }}"
                                           class="px-4 py-2 text-sm hover:bg-gray-100 flex flex-row items-center justify-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 class="lucide lucide-shield w-4 h-4">
                                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                            </svg>
                                            Administration
                                        </a>
                                    @endif

                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 hover:cursor-pointer flex flex-row items-center justify-center gap-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                 class="lucide lucide-log-out-icon lucide-log-out w-4 h-4">
                                                <path d="m16 17 5-5-5-5" />
                                                <path d="M21 12H9" />
                                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                            </svg>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endauth
                        @guest
                            @if (!Request::is('login') && !Request::is('register'))
                                <a href="{{ route('login') }}"
                                   class="px-4 py-1.5 bg-white text-green-700 font-semibold text-sm rounded-full shadow-sm 
                                   hover:bg-transparent hover:outline-2 hover:outline-white hover:text-white transition">
                                    Log in / Sign up
                                </a>
                            @endif
                        @endguest
                    </div>
                    @auth
                        <!-- Notifications -->
                        <div class="relative">
                            <button id="notificationButton" class="relative flex items-center hover:cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round"
                                     class="lucide lucide-bell-icon lucide-bell w-6 h-6">
                                    <path d="M10.268 21a2 2 0 0 0 3.464 0" />
                                    <path
                                        d="M3.262 15.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673C19.41 13.956 18 12.499 18 8A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326" />
                                </svg>
                                <span id="notificationBadge" style="display: none;"
                                      class="absolute -top-1 -right-1 bg-green-900 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">0</span>
                            </button>

                            <!-- Notifications Dropdown -->
                            <div id="notificationDropdown" style="display: none;"
                                 class="absolute right-0 mt-2 w-80 bg-white text-black rounded-md shadow-lg z-50 flex flex-col max-h-96">
                                <div id="notificationsMeta"
                                     data-is-admin="{{ auth()->user()?->is_admin ? '1' : '0' }}"
                                     class="hidden"></div>
                                <div
                                    class="sticky top-0 bg-white px-4 py-2 border-b border-gray-200 flex justify-between items-center z-10">
                                    <h3 class="font-semibold text-sm">Notifications</h3>
                                    <button id="markAllReadButton"
                                            class="text-xs text-green-700 hover:text-green-800 font-semibold">
                                        Mark all as read
                                    </button>
                                </div>
                                <div id="notificationList"
                                     class="divide-y divide-gray-100 overflow-y-auto">
                                    <div class="px-4 py-8 text-center text-sm text-gray-500">
                                        Loading notifications...
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endauth

                    <div class="md:hidden flex items-center">
                        <button id="mobileMenuButton" class="w-6 h-6">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                <g id="SVGRepo_iconCarrier">
                                    <path d="M4 18L20 18" stroke="#ffffff" stroke-width="2" stroke-linecap="round"></path>
                                    <path d="M4 12L20 12" stroke="#ffffff" stroke-width="2" stroke-linecap="round"></path>
                                    <path d="M4 6L20 6" stroke="#ffffff" stroke-width="2" stroke-linecap="round"></path>
                                </g>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden bg-green-800 w-full border-t border-green-900">
                <div class="flex flex-col py-4 px-4 space-y-3">
                    @if (!auth()->user() || !auth()->user()->is_admin)
                        <a href="{{ route('campaigns.create') }}"
                           class="text-sm font-bold uppercase hover:text-lime-200 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">
                                <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                                <path
                                    d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
                                <path d="m21 3 1 11h-2" />
                                <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
                                <path d="M3 4h8" />
                            </svg>
                            Fundraise
                        </a>
                    @endif
                    <a href="{{ route('contact') }}"
                       class="text-sm font-bold uppercase hover:text-lime-200">
                        Contact Us
                    </a>
                    <a href="{{ route('faq') }}"
                       class="text-sm font-bold uppercase hover:text-lime-200">
                        FAQ
                    </a>
                    <a href="{{ route('about') }}"
                       class="text-sm font-bold uppercase hover:text-lime-200">
                        About Us
                    </a>

                    <div class="w-full h-px bg-green-900/50 mb-2"></div>

                    @auth
                        <a href="{{ route('profile.show') }}"
                           class="text-sm font-semibold hover:text-lime-200 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                 class="w-4 h-4">
                                <circle cx="12" cy="12" r="10" />
                                <circle cx="12" cy="10" r="3" />
                                <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662" />
                            </svg>
                            Profile
                        </a>
                        <a href="{{ route('profile.campaigns.show') }}"
                           class="text-sm font-semibold hover:text-lime-200 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                 class="w-4 h-4">
                                <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                                <path
                                    d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
                                <path d="m21 3 1 11h-2" />
                                <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
                                <path d="M3 4h8" />
                            </svg>
                            My Campaigns
                        </a>
                        <a href="{{ route('profile.bookmarked.show') }}"
                           class="text-sm font-semibold hover:text-lime-200 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                 class="w-4 h-4">
                                <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                                <path
                                    d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
                                <path d="m21 3 1 11h-2" />
                                <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
                                <path d="M3 4h8" />
                            </svg>
                            My Saved Campaigns
                        </a>
                        <a href="{{ route('profile.contributions.show') }}"
                           class="text-sm font-semibold hover:text-lime-200 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                 class="w-4 h-4">
                                <path d="M11 14h2a2 2 0 0 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
                                <path
                                    d="m14.45 13.39 5.05-4.694C20.196 8 21 6.85 21 5.75a2.75 2.75 0 0 0-4.797-1.837.276.276 0 0 1-.406 0A2.75 2.75 0 0 0 11 5.75c0 1.2.802 2.248 1.5 2.946L16 11.95" />
                                <path d="m2 15 6 6" />
                                <path
                                    d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a1 1 0 0 0-2.75-2.91" />
                            </svg>
                            My Contributions
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit"
                                class="w-full text-left text-sm font-semibold hover:text-lime-200 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round" class="w-4 h-4">
                                    <path d="m16 17 5-5-5-5" />
                                    <path d="M21 12H9" />
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                </svg>
                                Logout
                            </button>
                        </form>
                    @endauth

                    @guest
                        @if (!Request::is('login') && !Request::is('register'))
                            <a href="{{ route('login') }}"
                               class="text-center px-4 py-2 bg-white text-green-700 font-semibold text-sm rounded-full shadow-sm">
                                Log in / Sign up
                            </a>
                        @endif
                    @endguest
                </div>
            </div>
        </header>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const mobileMenuButton = document.getElementById('mobileMenuButton');
                const mobileMenu = document.getElementById('mobileMenu');

                if (mobileMenuButton && mobileMenu) {
                    mobileMenuButton.addEventListener('click', function () {
                        mobileMenu.classList.toggle('hidden');
                    });
                }
            });
        </script>

        <section id="content"
                 tabindex="-1"
                 class="pb-12 pt-24 w-full max-w-7xl px-4 mx-auto min-h-screen">
            @yield('content')
        </section>

        <footer class="w-full bg-green-800 text-white mt-24">
            <div class="max-w-7xl mx-auto px-4 py-10 grid md:grid-cols-4 sm:grid-cols-2 grid-cols-1 gap-8">
                <!-- Brand -->
                <div>
                    <h2 class="text-2xl font-black uppercase">Fundly</h2>
                    <p class="text-sm text-green-200 mt-2">
                        Empowering people to raise funds and support causes that matter.
                    </p>
                </div>

                <!-- Navigation -->
                <div>
                    <h3 class="text-sm font-bold uppercase mb-3">Explore</h3>
                    <ul class="flex flex-col gap-2 text-sm text-green-100">
                        <li><a href="{{ route('faq') }}" class="hover:text-white">FAQ</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">Contact Us</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white">About Us</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div>
                    <h3 class="text-sm font-bold uppercase mb-3">Legal</h3>
                    <ul class="flex flex-col gap-2 text-sm text-green-100">
                        <li><a href="{{ route('terms') }}" class="hover:text-white">Terms of Service</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                    </ul>
                </div>

                <!-- Social -->
                <div>
                    <h3 class="text-sm font-bold uppercase mb-3">Follow us</h3>
                    <div class="flex gap-4">
                        <!-- Instagram -->
                        <a href="#" class="hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                 class="lucide lucide-instagram-icon lucide-instagram w-6 h-6">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                        </a>

                        <!-- X -->
                        <a href="#" class="hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6"
                                 viewBox="0 0 1024 1024" fill="currentColor" fill-rule="evenodd">
                                <path
                                    d="M818 800 498.11 333.745l.546.437L787.084 0h-96.385L455.738 272 269.15 0H16.367l298.648 435.31-.036-.037L0 800h96.385l261.222-302.618L565.217 800zM230.96 72.727l448.827 654.546h-76.38L154.217 72.727z"
                                    transform="translate(103 112)" />
                            </svg>
                        </a>

                        <!-- Facebook -->
                        <a href="#" class="hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                 class="lucide lucide-facebook-icon lucide-facebook w-6 h-6">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bottom strip -->
            <div class="bg-green-900 py-4 text-center text-sm text-green-200">
                © {{ date('Y') }} Fundly — All rights reserved.
            </div>
        </footer>
    </main>
</body>

</html>