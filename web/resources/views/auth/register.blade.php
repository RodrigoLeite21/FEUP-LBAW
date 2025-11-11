@extends('layouts.app')

@section('content')
<form class="w-full flex flex-col gap-2" method="POST" action="{{ route('register') }}">
    @csrf

    <label for="name">Name</label>
    <input
        class="w-full rounded shadow border p-2 outline-none"
        id="name"
        type="text"
        name="name"
        value="{{ old('name') }}"
        required
        autofocus
        autocomplete="name"
    >
    @error('name')
      <span id="name-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="email">E-Mail Address</label>
    <input
        class="w-full rounded shadow border p-2 outline-none"
        id="email"
        type="email"
        name="email"
        value="{{ old('email') }}"
        required
        autocomplete="email"
        inputmode="email"
    >
    @error('username')
      <span id="username-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="username">Username</label>
    <input
        class="w-full rounded shadow border p-2 outline-none"
        id="username"
        type="username"
        name="username"
        value="{{ old('username') }}"
        required
        autocomplete="username"
        inputmode="username"
    >
    @error('username')
      <span id="username-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="password">Password</label>
    <input
        class="w-full rounded shadow border p-2 outline-none"
        id="password"
        type="password"
        name="password"
        required
        autocomplete="new-password"
    >
    @error('password')
      <span id="password-error" class="error" role="alert">{{ $message }}</span>
    @enderror

    <label for="password-confirm">Confirm Password</label>
    <input
        class="w-full rounded shadow border p-2 outline-none"
        id="password-confirm"
        type="password"
        name="password_confirmation"
        required
        autocomplete="new-password"
    >

    <button type="submit">Register</button>
    <a class="button button-outline" href="{{ route('login') }}">Login</a>
</form>
@endsection