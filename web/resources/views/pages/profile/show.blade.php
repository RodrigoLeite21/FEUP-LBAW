@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">My Profile</h1>
    
    <div class="bg-white border border-gray-300 shadow rounded-lg p-8">
        <div class="flex justify-center mb-6">
            @include('partials.avatar', ['user' => $user, 'size' => 'lg', 'class' => 'border-4 border-gray-100 shadow-sm'])
        </div>

        <!-- Profile Information -->
        <div class="space-y-4">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-3 border-b border-gray-200">
                <span class="text-sm font-semibold text-gray-700 mb-1 sm:mb-0">Name</span>
                <span class="text-gray-900">{{ $user->name }}</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-3 border-b border-gray-200">
                <span class="text-sm font-semibold text-gray-700 mb-1 sm:mb-0">Username</span>
                <span class="text-gray-900">{{ $user->username }}</span>
            </div>
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-3 border-b border-gray-200">
                <span class="text-sm font-semibold text-gray-700 mb-1 sm:mb-0">Email</span>
                <span class="text-gray-900">{{ $user->email }}</span>
            </div>
        </div>

        <!-- Edit Button -->
        <div class="flex justify-end mt-6">
            <a href="{{ route('profile.edit') }}"
               class="px-6 py-2.5 bg-green-800 text-white font-medium text-sm rounded-lg hover:bg-green-900 transition-colors shadow-sm">
                Edit Profile
            </a>
        </div>
    </div>
</div>
@endsection
