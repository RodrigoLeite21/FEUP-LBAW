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

        <div class="flex justify-between items-center mt-6 gap-4">
            <a href="{{ route('profile.contributions.show') }}"
               class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 font-medium text-sm rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
                View Contributions
            </a>
            <a href="{{ route('profile.edit') }}"
               class="px-6 py-2.5 bg-green-800 text-white font-medium text-sm rounded-lg hover:bg-green-900 transition-colors shadow-sm">
                Edit Profile
            </a>
        </div>

        <div class="mt-6 flex justify-end">
            @if (auth()->user()->createdActiveCampaigns())
                <div class="inline-block relative group">
                    <button onclick="openModal('delete-user-modal-{{ $user->id }}')"
                        class="px-6 py-2.5 bg-gray-400 text-white text-sm rounded-lg transition-colors cursor-not-allowed" disabled>
                        Delete Account
                    </button>
                    <div class="absolute bottom-full mb-2 left-1/2 -translate-x-1/2 opacity-0 group-hover:opacity-100 transition-opacity text-[12px] bg-gray-800 text-white px-2 py-1 rounded whitespace-nowrap z-10">
                        You cannot delete your account while you have active campaigns.
                    </div>
                </div>
            @else
                <button onclick="openModal('delete-user-modal-{{ $user->id }}')"
                    class="px-6 py-2.5 bg-red-600 text-white font-medium text-sm rounded-lg hover:bg-red-700 transition-colors shadow-sm">
                    Delete Account
                </button>
            @endif
        </div>

        <div id="delete-user-modal-{{ $user->id }}" class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
            <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                    onclick="closeModal('delete-user-modal-{{ $user->id }}')">&times;</button>
                <p class="mb-4">Are you sure you want to delete your account?<br>This action cannot be undone.</p>
                <div class="flex justify-end gap-2">
                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                        onclick="closeModal('delete-user-modal-{{ $user->id }}')">Cancel</button>
                    <form action="{{ route('profile.destroy', $user) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:opacity-90">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
window.openModal = function(id) {
    const el = document.getElementById(id);
    if (!el) {
        console.error('Modal not found:', id);
        return;
    }
    el.classList.remove('hidden');
    el.classList.add('flex');
    document.body.classList.add('overflow-hidden');
}

window.closeModal = function(id) {
    const el = document.getElementById(id);
    if (!el) {
        console.error('Modal not found:', id);
        return;
    }
    el.classList.add('hidden');
    el.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
}

window.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('.modal').forEach(function(modal) {
            if (!modal.classList.contains('hidden')) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.classList.remove('overflow-hidden');
            }
        });
    }
});
</script>
@endsection
