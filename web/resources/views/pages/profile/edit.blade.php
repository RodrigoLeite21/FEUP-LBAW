@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-12 p-8 bg-white rounded-2xl shadow-lg">
    <h1 class="text-3xl font-extrabold mb-6 text-gray-900 text-center">Edit Profile</h1>
    @if (session('status'))
        <div class="mb-4 text-green-700 bg-green-100 border border-green-300 rounded px-4 py-3 text-center shadow">
            {{ session('status') }}
        </div>
    @endif

    <form method="post" action="{{ route('profile.update') }}" class="flex flex-col gap-5">
        @csrf

        <div>
            <label for="name" class="block font-medium text-gray-700 mb-1">Name</label>
            <input id="name" name="name" type="text" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                   value="{{ old('name', $user->name) }}" required>
            @error('name') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="username" class="block font-medium text-gray-700 mb-1">Username</label>
            <input id="username" name="username" type="text" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                   value="{{ old('username', $user->username) }}" required>
            @error('username') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email" class="block font-medium text-gray-700 mb-1">E-mail</label>
            <input id="email" name="email" type="email" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500"
                   value="{{ old('email', $user->email) }}" required>
            @error('email') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="password" class="block font-medium text-gray-700 mb-1">New Password</label>
            <input id="password" name="password" type="password" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
            @error('password') <span class="text-red-600">{{ $message }}</span> @enderror
            <small class="text-gray-500">Leave blank to keep your current password.</small>
        </div>

        <div>
            <label for="password_confirmation" class="block font-medium text-gray-700 mb-1">Confirm New Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>

        <button type="submit" class="mt-3 px-8 py-2 bg-green-700 hover:bg-green-800 transition text-white font-bold rounded-lg shadow">
            Apply Changes
        </button>
        <a href="{{ route('profile.show') }}" class="text-center mt-2 text-sm text-gray-500 hover:underline">Back to Profile</a>
    </form>
</div>
@endsection
