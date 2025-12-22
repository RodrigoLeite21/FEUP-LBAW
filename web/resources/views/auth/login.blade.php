@extends('layouts.app')

@section('title', 'Login – Fundly')

@section('content')
    <form method="POST" class="w-full flex flex-col max-w-lg gap-4 mx-auto p-6" action="{{ route('login') }}">
        <div class="flex flex-col gap-1 items-start">
            <h1 class="text-3xl font-bold">Welcome back!</h1>
            <h2 class="text-base font-medium text-gray-600">Fill in your details and get back to your Fundly account!
            </h2>
        </div>
        @csrf
        <fieldset class="w-full flex flex-col gap-4 border-0 p-0">
            <legend class="text-lg font-semibold sr-only">Login details</legend>

            <div class="w-full flex flex-col gap-1">
                <label class="text-sm font-semibold" for="account">E-mail or Username</label>
                <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="account"
                       name="account" type="text" value="{{ old('account') }}" required autofocus autocomplete="username"
                       @error('account') aria-describedby="account-error" @enderror>
                @error('account')
                    <span id="account-error" class="text-xs font-medium text-red-600" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>
            <div class="w-full flex flex-col gap-1 relative">
                <label class="text-sm font-semibold" for="password">Password</label>
                <button type="button" data-toggle="password" class="absolute right-2 top-7" aria-label="Toggle password visibility">
                    <!-- Show icon -->
                    <svg data-icon="show" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-eye-off-icon lucide-eye-off w-5 h-5 inline">
                        <path
                            d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                        <path
                            d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                        <path d="m2 2 20 20" />
                    </svg>
                    <!-- Hide icon -->
                    <svg data-icon="hide" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                        class="lucide lucide-eye-icon lucide-eye w-5 h-5 inline" style="display: none;">
                        <path
                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                </button>
                <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="password"
                       name="password" type="password" required autocomplete="current-password"
                       @error('password') aria-describedby="password-error" @enderror>
                @error('password')
                    <span id="password-error" class="text-xs font-medium text-red-600" role="alert">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div class="w-full">
                <label class="text-sm font-semibold inline-flex items-center" for="remember">
                    <input id="remember" class="translate-y-0.5 text-green-700" type="checkbox" name="remember" value="1"
                        @checked(old('remember'))>
                    <span class="ml-2">Remember me</span>
                </label>
            </div>
        </fieldset>

        <div class="w-full flex justify-end">
            <a href="{{ route('password.request') }}" class="text-sm text-green-700 hover:underline">
                Forgot your password?
            </a>
        </div>

        <button
            class="w-full h-10 flex items-center justify-center text-sm font-bold bg-green-700 text-white rounded-lg hover:cursor-pointer hover:bg-green-800 transition-colors"
            type="submit">Login</button>
        <p class="text-xs text-left">
            Don't have an account yet?
            <a class="font-semibold underline" href="{{ route('register') }}">
                Create one.
            </a>
        </p>

        @if (session('status'))
            <p class="success" role="status">{{ session('status') }}</p>
        @endif
    </form>
@endsection