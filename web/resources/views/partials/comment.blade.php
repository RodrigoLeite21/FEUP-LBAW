<div class="py-4 relative group" data-comment-id="{{ $comment->id }}">
    @if($isOwner)
        <div class="absolute top-4 right-0 flex gap-1 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
            <button onclick="editComment({{ $comment->id }})" 
                class="p-2 text-gray-500 hover:bg-gray-100 rounded-full transition-colors"
                title="Edit">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                </svg>
            </button>
            <button onclick="openModal('delete-comment-modal-{{ $comment->id }}')" 
                class="p-2 text-gray-500 hover:bg-gray-100 rounded-full transition-colors"
                title="Delete">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
        
        <div id="delete-comment-modal-{{ $comment->id }}"
            class="modal fixed inset-0 items-center justify-center bg-black/30 backdrop-blur-sm hidden z-50">
            <div class="bg-white rounded-lg w-full max-w-md p-6 relative shadow-xl ring-1 ring-black/10 mx-4">
                <button class="absolute top-3 right-3 text-gray-600 text-2xl leading-none"
                    onclick="closeModal('delete-comment-modal-{{ $comment->id }}')">&times;</button>
                <p class="mb-4">Are you sure you want to delete this comment?</p>
                <div class="flex justify-end gap-2">
                    <button type="button" class="px-4 py-2 bg-gray-500 text-white rounded hover:opacity-90"
                        onclick="closeModal('delete-comment-modal-{{ $comment->id }}')">Cancel</button>
                    <button type="button" onclick="deleteComment({{ $comment->id }})"
                        class="px-4 py-2 bg-red-600 text-white rounded hover:opacity-90">Delete</button>
                </div>
            </div>
        </div>
    @endif
    
    <div class="flex items-start gap-4">
        @include('partials.avatar', ['user' => $comment->user, 'size' => 'md', 'class' => 'shrink-0'])
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 mb-1">
                <span class="font-medium text-sm text-gray-900">
                    {{ $comment->user ? $comment->user->name : 'deleted user' }}
                </span>
                <span class="text-xs text-gray-500">
                    {{ $comment->created_at->diffForHumans() }}
                </span>
            </div>
            <p class="text-sm text-gray-800 comment-content wrap-break-word">{{ $comment->content }}</p>
            
            @if($isOwner)
                <form class="edit-form hidden mt-2">
                    @csrf
                    <textarea name="content" rows="3" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent focus:outline-none resize-none"
                        required>{{ $comment->content }}</textarea>
                    <div class="mt-2 flex gap-2">
                        <button type="submit" 
                            class="px-3 py-1 bg-green-700 text-white text-sm rounded hover:bg-green-800">
                            Save
                        </button>
                        <button type="button" onclick="cancelEdit({{ $comment->id }})" 
                            class="px-3 py-1 bg-gray-300 text-gray-700 text-sm rounded hover:bg-gray-400">
                            Cancel
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
