@extends('layouts.app')

@section('content')

  <form class="w-full flex flex-col max-w-lg gap-4 mx-auto p-6 mt-8" method="POST" enctype="multipart/form-data"
    action="{{ route('register') }}">
    <div class="flex flex-col gap-1 items-start">
      <h1 class="text-3xl font-bold">Create your Fundly Account</h1>
      <h2 class="text-base font-medium text-gray-600">Create you account to start contributting and raising funds!</h2>
    </div>

    @csrf
    <div class="w-full flex flex-col gap-1">
      <label class="text-sm font-semibold" for="name">Name</label>
      <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="name" type="text"
        name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
      @error('name')
        <span id="name-error" class="text-xs font-medium text-red-700" role="alert">{{ $message }}</span>
      @enderror
    </div>

    <div class="w-full flex flex-col gap-1">
      <label class="text-sm font-semibold" for="email">E-Mail Address</label>
      <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="email"
        type="email" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email">
      @error('username')
        <span id="username-error" class="text-xs font-medium text-red-600" role="alert">{{ $message }}</span>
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
    <div class="w-full flex flex-col gap-1">
      <label class="text-sm font-semibold" for="password">Password</label>
      <input class="w-full border-b border-gray-400 py-1.5 outline-none bg-gray-100 rounded-t pl-2" id="password"
        type="password" name="password" required autocomplete="new-password">
      @error('password')
        <span id="password-error" class="text-xs font-medium text-red-600" role="alert">{{ $message }}</span>
      @enderror
    </div>
    <div class="w-full flex flex-col gap-1">
      <label class="text-sm font-semibold" for="password-confirm">Confirm Password</label>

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