@extends('layouts.app')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Users Management</h1>

    <h2 class="text-xl font-semibold mb-4">Administrators</h2>
    <table class="mb-8 min-w-full bg-white rounded-lg shadow overflow-hidden">
        <thead class="bg-green-700 text-white">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-medium">User</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Username</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Email</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach ($admins as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 flex items-center gap-3">
                        @include('partials.avatar', ['user' => $user, 'size' => 'sm'])
                        <div>
                            <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $user->created_at ? $user->created_at->format('Y-m-d') : '' }}</div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $user->username }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $user->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="text-xl font-semibold mb-4">Regular Users</h2>

    <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
        <thead class="bg-green-700 text-white">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-medium">User</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Username</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Email</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Role</th>
                <th class="px-4 py-3 text-left text-sm font-medium">Status</th>
                <th class="px-4 py-3 text-center text-sm font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 flex items-center gap-3">
                        @include('partials.avatar', ['user' => $user, 'size' => 'sm'])
                        <div>
                            <div class="text-sm font-semibold text-gray-900">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $user->created_at ? $user->created_at->format('Y-m-d') : '' }}</div>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $user->username }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-sm">
                        <span class="inline-block px-2 py-1 text-xs font-semibold bg-gray-100 text-gray-800 rounded">User</span>
                    </td>
                    <td class="px-4 py-3 text-sm">
                        @if ($user->is_banned)
                            <span class="inline-block px-2 py-1 text-xs font-semibold bg-red-100 text-red-800 rounded">Banned</span>
                        @else
                            <span class="inline-block px-2 py-1 text-xs font-semibold bg-green-100 text-green-800 rounded">Active</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        @if (!$user->is_banned)
                        <button
                            type="button"
                            class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700"
                            onclick="openModal('toggle-ban-user-modal-{{ $user->id }}')">
                            Ban
                        </button>
                        @else
                        <button
                            type="button"
                            class="px-3 py-1 bg-green-800 text-white text-sm rounded hover:bg-green-900"
                            onclick="openModal('toggle-ban-user-modal-{{ $user->id }}')">
                            Unban
                        </button>
                        @endif

                        <div id="toggle-ban-user-modal-{{ $user->id }}" class="modal fixed inset-0 flex items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
                            <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4 text-left">
                                <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                                    onclick="closeModal('toggle-ban-user-modal-{{ $user->id }}')">&times;</button>
                                @if (!$user->is_banned)
                                <p class="mb-4 text-left">Are you sure you want to ban this user?</p>
                                @else
                                <p class="mb-4 text-left">Are you sure you want to unban this user?</p>
                                @endif
                                <div class="flex justify-end gap-2">
                                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                                        onclick="closeModal('toggle-ban-user-modal-{{ $user->id }}')">No</button>
                                    <form method="POST" action="{{ route('admin.users.toggleBan', $user->id) }}">
                                        @csrf
                                        <button type="submit"
                                            class="{{ $user->is_banned ? 'px-4 py-2 bg-green-700 text-white rounded hover:bg-green-800' : 'px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700' }}">
                                            Yes
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-sm text-gray-500">
                        No users found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if (method_exists($users, 'links'))
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    @endif

</div>
<script src="{{ asset('js/modal.js') }}" defer></script>
@endsection
