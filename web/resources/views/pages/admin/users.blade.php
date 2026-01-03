@extends('layouts.app')

@section('title', 'Manage users – Fundly')

@section('content')
<div class="w-full">
    <h1 class="text-3xl font-bold mb-6">Users Management</h1>

    <div class="mb-4 flex flex-col gap-3">
        <div class="flex flex-wrap gap-2 items-center">
            <button type="button" onclick="filterUsers('all')"
                class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
                data-filter="all">
                All
            </button>
            <button type="button" onclick="filterUsers('admins')"
                class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-filter="admins">
                Admins
            </button>
            <button type="button" onclick="filterUsers('users')"
                class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-filter="users">
                Users
            </button>
            <button type="button" onclick="filterUsers('banned')"
                class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-filter="banned">
                Banned
            </button>
            <button type="button" onclick="filterUsers('active')"
                class="filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-filter="active">
                Active
            </button>

            <span class="border-l border-gray-300 mx-2"></span>

            <button type="button" onclick="sortUsers('newest')"
                class="sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white"
                data-sort="newest">
                Newest
            </button>
            <button type="button" onclick="sortUsers('oldest')"
                class="sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300"
                data-sort="oldest">
                Oldest
            </button>
        </div>

        <div class="w-full max-w-xl">
            <input id="usersSearch" type="text"
                class="w-full h-10 rounded-full pl-4 pr-4 text-sm bg-gray-100 focus:outline focus:outline-green-800 text-black focus:shadow"
                placeholder="Search by name, username, email, user#id..." />
        </div>
    </div>

    <h2 class="text-xl font-semibold mb-4">Administrators</h2>
    <div class="mb-8 space-y-3" id="admins-list">
        @foreach ($admins as $user)
            @php
                $ts = $user->created_at ? $user->created_at->timestamp : 0;
                $searchHaystack = trim(strtolower(
                    ($user->name ?? '') . ' ' .
                    ($user->username ?? '') . ' ' .
                    ($user->email ?? '') . ' ' .
                    'user#' . $user->id
                ));
            @endphp

            <div id="user-{{ $user->id }}" class="user-item bg-white rounded-lg shadow p-4 hover:shadow-md transition-shadow"
                data-id="{{ $user->id }}"
                data-role="admin"
                data-banned="{{ $user->is_banned ? '1' : '0' }}"
                data-date="{{ $ts }}"
                data-search="{{ e($searchHaystack) }}">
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

    <div class="space-y-3" id="users-list">
        @forelse ($users as $user)
            @php
                $ts = $user->created_at ? $user->created_at->timestamp : 0;
                $searchHaystack = trim(strtolower(
                    ($user->name ?? '') . ' ' .
                    ($user->username ?? '') . ' ' .
                    ($user->email ?? '') . ' ' .
                    'user#' . $user->id
                ));
            @endphp

            <div id="user-{{ $user->id }}" class="user-item bg-white rounded-lg shadow p-4 hover:shadow-md transition-shadow"
                data-id="{{ $user->id }}"
                data-role="user"
                data-banned="{{ $user->is_banned ? '1' : '0' }}"
                data-date="{{ $ts }}"
                data-search="{{ e($searchHaystack) }}">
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

                <div id="toggle-ban-user-modal-{{ $user->id }}" class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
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

<script>
let currentFilter = 'all';
let currentSort = 'newest';

function filterUsers(filter) {
    currentFilter = filter;
    applyUserFiltersAndSort();
    updateUserButtons();
}

function sortUsers(sort) {
    currentSort = sort;
    applyUserFiltersAndSort();
    updateUserButtons();
}

function applyUserFiltersAndSort() {
    const items = Array.from(document.querySelectorAll('.user-item'));
    const search = (document.getElementById('usersSearch')?.value || '').trim().toLowerCase();

    items.forEach(item => {
        const role = item.dataset.role;
        const banned = item.dataset.banned === '1';
        const haystack = item.dataset.search || '';

        const roleOk =
            currentFilter === 'all' ||
            (currentFilter === 'admins' && role === 'admin') ||
            (currentFilter === 'users' && role === 'user');

        const statusOk =
            (currentFilter !== 'banned' && currentFilter !== 'active') ||
            (currentFilter === 'banned' && banned) ||
            (currentFilter === 'active' && !banned);

        const searchOk = !search || haystack.includes(search);

        item.style.display = (roleOk && statusOk && searchOk) ? '' : 'none';
    });

    const visibleAdmins = items
        .filter(i => i.style.display !== 'none' && i.dataset.role === 'admin');
    const visibleUsers = items
        .filter(i => i.style.display !== 'none' && i.dataset.role === 'user');

    visibleAdmins.sort((a, b) => {
        const dateA = parseInt(a.dataset.date || '0');
        const dateB = parseInt(b.dataset.date || '0');
        return currentSort === 'newest' ? (dateB - dateA) : (dateA - dateB);
    });
    visibleUsers.sort((a, b) => {
        const dateA = parseInt(a.dataset.date || '0');
        const dateB = parseInt(b.dataset.date || '0');
        return currentSort === 'newest' ? (dateB - dateA) : (dateA - dateB);
    });

    const adminsContainer = document.getElementById('admins-list');
    const usersContainer = document.getElementById('users-list');
    visibleAdmins.forEach(item => adminsContainer?.appendChild(item));
    visibleUsers.forEach(item => usersContainer?.appendChild(item));
}

function updateUserButtons() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        if (btn.dataset.filter === currentFilter) {
            btn.className = 'filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white';
        } else {
            btn.className = 'filter-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300';
        }
    });

    document.querySelectorAll('.sort-btn').forEach(btn => {
        if (btn.dataset.sort === currentSort) {
            btn.className = 'sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-green-800 text-white';
        } else {
            btn.className = 'sort-btn px-4 py-2 rounded-full text-sm font-medium transition-colors bg-gray-200 text-gray-700 hover:bg-gray-300';
        }
    });
}

function prefillUsersFromQuery() {
    const params = new URLSearchParams(window.location.search);
    const filter = params.get('filter');
    const search = params.get('search');
    const userId = params.get('user_id');

    if (filter && ['all', 'admins', 'users', 'banned', 'active'].includes(filter)) {
        currentFilter = filter;
    }

    if (search) {
        const el = document.getElementById('usersSearch');
        if (el) el.value = search;
    }

    updateUserButtons();
    applyUserFiltersAndSort();

    if (userId) {
        const target = document.getElementById('user-' + userId);
        if (target) {
            target.classList.add('ring-2', 'ring-green-700', 'ring-offset-2');
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const searchEl = document.getElementById('usersSearch');
    if (searchEl) {
        searchEl.addEventListener('input', () => applyUserFiltersAndSort());
    }
    prefillUsersFromQuery();
});
</script>
@endsection
