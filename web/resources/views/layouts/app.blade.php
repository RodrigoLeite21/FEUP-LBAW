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
    @stack('scripts')
</head>

<body>
    <main>
        <header class="fixed z-50 w-full flex flex-col items-center bg-green-700 text-white shadow">
            <div class="w-full max-w-7xl px-4 mx-auto flex flex-row justify-between items-center h-16 relative">
                <h1 class="text-xl uppercase font-black hover:scale-105 transition-transform">
                    <a href="{{ route('home') }}">Fundly</a>
                </h1>
                <div class="md:flex hidden flex-row items-center gap-4 justify-start">
                    <p class="text-sm font-bold uppercase hover:animate-pulse"><a
                            class="flex flex-row items-center justify-center gap-2" href="#">Donate <svg
                                xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-hand-heart-icon lucide-hand-heart">
                                <path d="M11 14h2a2 2 0 0 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
                                <path
                                    d="m14.45 13.39 5.05-4.694C20.196 8 21 6.85 21 5.75a2.75 2.75 0 0 0-4.797-1.837.276.276 0 0 1-.406 0A2.75 2.75 0 0 0 11 5.75c0 1.2.802 2.248 1.5 2.946L16 11.95" />
                                <path d="m2 15 6 6" />
                                <path
                                    d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a1 1 0 0 0-2.75-2.91" />
                            </svg></a></p>
                    <p class="text-sm font-bold uppercase hover:animate-pulse">
                        <a class="flex flex-row items-center justify-center gap-2" href="#">Fundraise <svg
                                xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-handshake-icon lucide-handshake">
                                <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                                <path
                                    d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
                                <path d="m21 3 1 11h-2" />
                                <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
                                <path d="M3 4h8" />
                            </svg></a>
                    </p>
                    <p class="text-sm font-bold uppercase hover:animate-pulse"><a href="#">Contact Us</a></p>
                    <p class="text-sm font-bold uppercase hover:animate-pulse"><a href="#">FAQ</a></p>
                    <p class="text-sm font-bold uppercase hover:animate-pulse"><a href="#">About Us</a></p>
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
                                <img src="{{ url('/images/enter.png') }}" />
                            </button>
                            <script>
                                document.addEventListener("DOMContentLoaded", () => {
                                    const input = document.getElementById("search");
                                    const button = document.getElementById("searchSubmitButton");

                                    function toggleButton() {
                                        if (input.value.trim() !== "") {
                                            button.classList.remove("hidden");
                                            button.classList.add("flex");
                                        } else {
                                            button.classList.add("hidden");
                                            button.classList.remove("flex");
                                        }
                                    }

                                    input.addEventListener("input", toggleButton);
                                    toggleButton();
                                });
                            </script>
                        </form>
                        <button class="lg:hidden flex items-center justify-center w-6 h-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-search-icon lucide-search">
                                <path d="m21 21-4.34-4.34" />
                                <circle cx="11" cy="11" r="8" />
                            </svg></button>
                    @endunless
                    @auth
                        <script>
                            document.addEventListener("DOMContentLoaded", () => {
                                const btn = document.getElementById("profileDropdownButton");
                                const menu = document.getElementById("profileDropdownMenu");

                                // Toggle dropdown
                                btn.addEventListener("click", (e) => {
                                    e.stopPropagation();
                                    menu.classList.toggle("hidden");
                                });

                                // Close when clicking outside
                                document.addEventListener("click", (e) => {
                                    if (!menu.classList.contains("hidden")) {
                                        menu.classList.add("hidden");
                                    }
                                });
                            });
                        </script>
                        <div class="relative">
                            <!-- Profile picture button -->
                            <button id="profileDropdownButton" class="flex items-center hover:cursor-pointer">
                                <img class="w-8 h-8 object-cover rounded-full shadow-lg"
                                    src="{{ asset('storage/' . Auth::user()->profilePicture?->relative_path) }}"
                                    alt="Profile" />
                            </button>

                            <!-- Dropdown -->
                            <div id="profileDropdownMenu"
                                class="hidden absolute right-0 mt-2 w-72 bg-white text-black rounded-md shadow-md py-2 z-50">

                                <a href="#"
                                    class="px-4 py-2 text-sm hover:bg-gray-100 flex flex-row items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-circle-user-icon lucide-circle-user">
                                        <circle cx="12" cy="12" r="10" />
                                        <circle cx="12" cy="10" r="3" />
                                        <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662" />
                                    </svg>
                                    Profile

                                </a>
                                <a href="#"
                                    class="px-4 py-2 text-sm hover:bg-gray-100 flex flex-row items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-handshake-icon lucide-handshake">
                                        <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                                        <path
                                            d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4" />
                                        <path d="m21 3 1 11h-2" />
                                        <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3" />
                                        <path d="M3 4h8" />
                                    </svg>
                                    My Campaigns

                                </a>
                                <a href="#"
                                    class="px-4 py-2 text-sm hover:bg-gray-100 flex flex-row items-center justify-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-hand-heart-icon lucide-hand-heart">
                                        <path d="M11 14h2a2 2 0 0 0 0-4h-3c-.6 0-1.1.2-1.4.6L3 16" />
                                        <path
                                            d="m14.45 13.39 5.05-4.694C20.196 8 21 6.85 21 5.75a2.75 2.75 0 0 0-4.797-1.837.276.276 0 0 1-.406 0A2.75 2.75 0 0 0 11 5.75c0 1.2.802 2.248 1.5 2.946L16 11.95" />
                                        <path d="m2 15 6 6" />
                                        <path
                                            d="m7 20 1.6-1.4c.3-.4.8-.6 1.4-.6h4c1.1 0 2.1-.4 2.8-1.2l4.6-4.4a1 1 0 0 0-2.75-2.91" />
                                    </svg>
                                    My Contributions

                                </a>


                                <form method="GET" action="{{ url('/logout') }}">
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 hover:cursor-pointer flex flex-row items-center justify-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="lucide lucide-log-out-icon lucide-log-out">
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
                <div class="w-6 h-6  md:hidden block">
                    <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M4 18L20 18" stroke="#ffffff" stroke-width="2" stroke-linecap="round"></path>
                            <path d="M4 12L20 12" stroke="#ffffff" stroke-width="2" stroke-linecap="round"></path>
                            <path d="M4 6L20 6" stroke="#ffffff" stroke-width="2" stroke-linecap="round"></path>
                        </g>
                    </svg>
                </div>

            </div>

        </header>

        <section id="content" class="pb-12 pt-24 w-full max-w-7xl px-4 mx-auto min-h-screen">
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
                        <li><a href="#" class="hover:text-white">Donate</a></li>
                        <li><a href="#" class="hover:text-white">Fundraise</a></li>
                        <li><a href="#" class="hover:text-white">FAQ</a></li>
                        <li><a href="#" class="hover:text-white">Contact Us</a></li>
                        <li><a href="#" class="hover:text-white">About Us</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div>
                    <h3 class="text-sm font-bold uppercase mb-3">Legal</h3>
                    <ul class="flex flex-col gap-2 text-sm text-green-100">
                        <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-white">Cookies</a></li>
                    </ul>
                </div>

                <!-- Social -->
                <div>
                    <h3 class="text-sm font-bold uppercase mb-3">Follow us</h3>
                    <div class="flex gap-4">

                        <!-- Instagram -->
                        <a href="#" class="hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-instagram-icon lucide-instagram">
                                <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                            </svg>
                        </a>

                        <!-- X -->
                        <a href="#" class="hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 1024 1024"
                                fill="currentColor" fillRule="evenodd">
                                <path
                                    d="M818 800 498.11 333.745l.546.437L787.084 0h-96.385L455.738 272 269.15 0H16.367l298.648 435.31-.036-.037L0 800h96.385l261.222-302.618L565.217 800zM230.96 72.727l448.827 654.546h-76.38L154.217 72.727z"
                                    transform="translate(103 112)" />
                            </svg>
                        </a>

                        <!-- Facebook -->
                        <a href="#" class="hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" width="24" height="24"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"
                                class="lucide lucide-facebook-icon lucide-facebook">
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