@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto mt-12 p-8 bg-white rounded-2xl shadow-lg flex flex-col items-center gap-6">
    <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 mb-2">My Profile</h1>
    <div class="w-24 h-24 bg-gray-200 rounded-full overflow-hidden shadow border border-gray-300 flex items-center justify-center">
        @if($user->profilePicture)
            <img src="{{ asset('storage/' . $user->profilePicture->relative_path) }}" class="w-full h-full object-cover" alt="Profile Photo">
        @else
            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="10" r="3"/>
                <circle cx="12" cy="12" r="10"/>
                <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/>
            </svg>
        @endif
    </div>
    <div class="w-full">
        <div class="mb-2 flex justify-between items-center">
            <span class="font-semibold text-gray-700">Name:</span>
            <span class="text-gray-900">{{ $user->name }}</span>
        </div>
        <div class="mb-2 flex justify-between items-center">
            <span class="font-semibold text-gray-700">Username:</span>
            <span class="text-gray-900">{{ $user->username }}</span>
        </div>
        <div class="mb-2 flex justify-between items-center">
            <span class="font-semibold text-gray-700">E-mail:</span>
            <span class="text-gray-900">{{ $user->email }}</span>
        </div>
    </div>
    <a href="{{ route('profile.edit') }}"
       class="mt-4 px-8 py-2 bg-green-700 hover:bg-green-800 text-white font-semibold rounded-lg shadow transition">
        Edit Profile
    </a>
</div>
@endsection
