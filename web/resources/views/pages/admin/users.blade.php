@extends('layouts.app')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Users Management</h1>

    <h2 class="text-xl font-semibold mb-4">Administrators</h2>
    <div class="mb-8 space-y-3">
        @foreach ($admins as $user)
            <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3">
                    @include('partials.avatar', ['user' => $user, 'size' => 'sm'])
                    <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                        <div class="text-xs text-gray-500">@&ZeroWidthSpace;{{ $user->username }}</div>
                    </div>
                    <div class="text-right text-sm text-gray-700 hidden sm:block">
                        <div>{{ $user->email }}</div>
                        <div class="text-xs text-gray-500">{{ $user->created_at ? $user->created_at->format('Y-m-d') : '' }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <h2 class="text-xl font-semibold mb-4">Regular Users</h2>

    <div class="space-y-3">
        @forelse ($users as $user)
            <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition-shadow">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="flex items-center gap-3 flex-1 min-w-0">
                        @include('partials.avatar', ['user' => $user, 'size' => 'sm'])
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500">@&ZeroWidthSpace;{{ $user->username }}</div>
                            <div class="text-xs text-gray-600 sm:hidden">{{ $user->email }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                        <span class="inline-block px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-800 rounded">User</span>
                        @if ($user->is_banned)
                            <span class="inline-block px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded">Banned</span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded">Active</span>
                        @endif
                        
                        @if (!$user->is_banned)
                            <button type="button" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700"
                                onclick="openModal('toggle-ban-user-modal-{{ $user->id }}')">Ban</button>
                        @else
                            <button type="button" class="px-3 py-1 bg-green-800 text-white text-xs rounded hover:bg-green-900"
                                onclick="openModal('toggle-ban-user-modal-{{ $user->id }}')">Unban</button>
                        @endif
                    </div>
                </div>

                <div id="toggle-ban-user-modal-{{ $user->id }}" class="modal fixed inset-0 flex items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                    <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                        <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                            onclick="closeModal('toggle-ban-user-modal-{{ $user->id }}')">&times;</button>
                        <p class="mb-4">Are you sure you want to {{ $user->is_banned ? 'unban' : 'ban' }} this user?</p>
                        <div class="flex justify-end gap-2">
                            <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                onclick="closeModal('toggle-ban-user-modal-{{ $user->id }}')">No</button>
                            <form method="POST" action="{{ route('admin.users.toggleBan', $user->id) }}">
                                @csrf
                                <button type="submit" class="{{ $user->is_banned ? 'px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800' : 'px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700' }}">
                                    Yes
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow p-8 text-center text-sm text-gray-500">
                No users found.
            </div>
        @endforelse
    </div>

    @if (method_exists($users, 'links'))
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @endif

</div>
<script src="{{ asset('js/modal.js') }}" defer></script>
@endsection
