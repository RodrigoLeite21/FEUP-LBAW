@extends('layouts.app')

@section('content')
    <form method="POST" class="w-full flex flex-col max-w-lg gap-4 mx-auto p-6 mt-8" action="{{ route('login') }}">
        <div class="flex flex-col gap-1 items-start">
            <h1 class="text-3xl font-bold">Welcome back!</h1>
            <h2 class="text-base font-medium text-gray-600">Fill in your details and get back to your Fundly account!
            </h2>
        </div>
        @csrf
        <div class="w-full flex flex-col gap-1">
            <label class="text-sm font-semibold" for="email">E-mail</label>
            <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="email"
                name="email" type="email" value="{{ old('email') }}" required autofocus inputmode="email"
                autocomplete="email">
            @error('email')
                <span id="email-error" class="error" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>
        <div class="w-full flex flex-col gap-1">
            <label class="text-sm font-semibold" for="password">Password</label>
            <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="password"
                name="password" type="password" required autocomplete="current-password">
            @error('password')
                <span id="password-error" class="error" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <label class="text-sm font-semibold">
            <input class="translate-y-0.5 text-green-700" type="checkbox" name="remember" value="1"
                @checked(old('remember'))>
            Remember me
        </label>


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