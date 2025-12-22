@extends('layouts.app')

@section('title', 'Create your account – Fundly')

@section('content')

  <form class="w-full flex flex-col max-w-lg gap-4 mx-auto p-6" method="POST" enctype="multipart/form-data"
    action="{{ route('register') }}">
    <div class="flex flex-col gap-1 items-start">
      <h1 class="text-3xl font-bold">Create your Fundly Account</h1>
      <h2 class="text-base font-medium text-gray-600">Create you account to start contributting and raising funds!</h2>
    </div>

    @csrf
    <fieldset class="w-full flex flex-col gap-4 border-0 p-0">
      <legend class="text-lg font-semibold sr-only">Registration details</legend>

      <div class="w-full flex flex-col gap-1">
        <label class="text-sm font-semibold" for="name">Name</label>
        <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="name" type="text"
          name="name" value="{{ old('name') }}" required autofocus autocomplete="name" @error('name') aria-describedby="name-error" @enderror>
        @error('name')
          <span id="name-error" role="alert" class="text-xs text-red-600">{{ $message }}</span>
        @enderror
      </div>

      <div class="w-full flex flex-col gap-1">
        <label class="text-sm font-semibold" for="email">E-Mail Address</label>
        <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="email"
          type="email" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email" @error('email') aria-describedby="email-error" @enderror>
        @error('email')
          <span id="email-error" role="alert" class="text-xs text-red-600">{{ $message }}</span>
        @enderror
      </div>
      <div class="w-full flex flex-col gap-1">
        <label class="text-sm font-semibold" for="username">Username</label>
        <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="username"
          type="username" name="username" value="{{ old('username') }}" required autocomplete="username"
          inputmode="username">
        @error('username')
          <span id="username-error" class="text-xs font-medium text-red-600" role="alert">{{ $message }}</span>
        @enderror
      </div>
      <div class="w-full flex flex-col gap-1 relative">
        <label class="text-sm font-semibold" for="password">Password</label>
        <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="password"
          type="password" name="password" required autocomplete="new-password" @error('password') aria-describedby="password-error" @enderror>
        <button type="button" data-toggle="password" class="absolute right-2 top-7">
          <!-- Show icon -->
          <svg data-icon="show" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-eye-off-icon lucide-eye-off w-5 h-5 inline">
            <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
            <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
            <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
            <path d="m2 2 20 20" />
          </svg>
          <!-- Hide icon -->
          <svg data-icon="hide" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-eye-icon lucide-eye w-5 h-5 inline" style="display: none;">

            <path
              d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
            <circle cx="12" cy="12" r="3" />
          </svg>
        </button>
        @error('password')
          <span id="password-error" role="alert" class="text-xs text-red-600">{{ $message }}</span>
        @enderror
      </div>
      <div class="w-full flex flex-col gap-1 relative">
        <label class="text-sm font-semibold" for="password-confirm">Confirm Password</label>
        <button type="button" data-toggle="password" class="absolute right-2 top-7">
          <!-- Show icon -->
          <svg data-icon="show" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-eye-off-icon lucide-eye-off w-5 h-5 inline">
            <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
            <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
            <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
            <path d="m2 2 20 20" />
          </svg>
          <!-- Hide icon -->
          <svg data-icon="hide" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
            class="lucide lucide-eye-icon lucide-eye w-5 h-5 inline" style="display: none;">

            <path
              d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
            <circle cx="12" cy="12" r="3" />
          </svg>
        </button>
        <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="password-confirm"
          type="password" name="password_confirmation" required autocomplete="new-password">
      </div>
      <div class="w-full flex flex-col gap-1">
        <label class="text-sm font-semibold" for="picture">Profile Picture</label>
        <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 appearance-none rounded-t pl-2"
          id="picture" type="file" name="picture">
        @error('picture')
          <span id="picture-error" class="text-xs font-medium text-red-600" role="alert">{{ $message }}</span>
        @enderror
      </div>
    </fieldset>
    <div class="w-full flex flex-col gap-0.5 items-start">
      <button
        class="w-full h-10 flex items-center justify-center text-sm font-bold bg-green-700 text-white rounded-lg hover:cursor-pointer hover:bg-green-800 transition-colors"
        type="submit">Create your account</button>
      <p class="text-xs text-left">Already have an account?
        <a class="font-semibold underline" href="{{ route('login') }}">
          Login.
        </a>
      </p>
    </div>

  </form>
@endsection