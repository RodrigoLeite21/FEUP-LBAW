@extends('layouts.app')

@section('title', 'Administration – Fundly')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Administration</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('admin.users') }}" class="group bg-white border border-gray-300 shadow rounded-lg p-6 hover:shadow-lg hover:border-green-700 transition-all">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-green-100 rounded-lg group-hover:bg-green-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-700 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-gray-900 mb-1">Manage Users</h2>
                    <p class="text-sm text-gray-600">View and manage user accounts, ban or unban users</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.campaigns') }}" class="group bg-white border border-gray-300 shadow rounded-lg p-6 hover:shadow-lg hover:border-green-700 transition-all">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-green-100 rounded-lg group-hover:bg-green-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-700 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-gray-900 mb-1">Manage Campaigns</h2>
                    <p class="text-sm text-gray-600">Review and moderate campaign content and status</p>
                </div>
            </div>
        </a>

        <a href="{{ route('admin.reports') }}" class="group bg-white border border-gray-300 shadow rounded-lg p-6 hover:shadow-lg hover:border-green-700 transition-all">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-green-100 rounded-lg group-hover:bg-green-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-700 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-gray-900 mb-1">Handle Reports</h2>
                    <p class="text-sm text-gray-600">Review user reports and take appropriate actions</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
