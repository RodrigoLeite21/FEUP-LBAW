@extends('layouts.app')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Administration</h1>
    
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('admin.users') }}"
           class="bg-green-600 border border-green-700 shadow rounded-lg p-4 hover:bg-green-700 transition-colors flex items-center justify-center aspect-square">
            <span class="text-center">
                <div class="text-xl font-medium text-white mb-2">Manage Users</div>
            </span>
        </a>

        <a href="{{ route('admin.campaigns') }}"
           class="bg-green-600 border border-green-700 shadow rounded-lg p-4 hover:bg-green-700 transition-colors flex items-center justify-center aspect-square">
            <span class="text-center">
                <div class="text-xl font-medium text-white mb-2">Manage Campaigns</div>
            </span>
        </a>

        <a href="{{ route('admin.reports') }}"
           class="bg-green-600 border border-green-700 shadow rounded-lg p-4 hover:bg-green-700 transition-colors flex items-center justify-center aspect-square">
            <span class="text-center">
                <div class="text-xl font-medium text-white mb-2">Handle Reports</div>
            </span>
        </a>
    </div>
</div>
@endsection
