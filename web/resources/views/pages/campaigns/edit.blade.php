@extends('layouts.app')

@section('title', 'Edit campaign – Fundly')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">Edit Campaign</h1>

    <form action="{{ route('campaigns.update', $campaign) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-300 shadow rounded-lg p-8" id="campaignForm">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Title -->
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                <input id="title" name="title" value="{{ old('title', $campaign->title) }}" 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent transition-shadow" 
                    placeholder="Enter campaign title" required>
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="6"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent transition-shadow resize-none" 
                    placeholder="Describe your campaign and its goals..." required>{{ old('description', $campaign->description) }}</textarea>
            </div>

            <!-- Category -->
            <div>
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                <select id="category_id" name="category_id" 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent transition-shadow">
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ (old('category_id', $campaign->category_id) == $category->id) ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Media Upload -->
            <div>
                <label for="mediaInput" class="block text-sm font-semibold text-gray-700 mb-1">Media</label>
                <p class="text-sm text-gray-500 mb-3">Upload images or videos to showcase your campaign. Drag to reorder existing items.</p>

                <input id="mediaInput" name="media[]" type="file" multiple accept="image/*,video/*" class="hidden">

                <div class="flex items-center gap-3 mb-4">
                    <button type="button" id="addMediaBtn" 
                        class="px-4 py-2 bg-green-800 text-white text-sm font-medium rounded-lg hover:bg-green-900 transition-colors shadow-sm">
                        Choose Files
                    </button>
                    <p id="mediaCount" class="text-sm text-gray-600">No files selected</p>
                </div>

                <div id="uploadedMediaList" class="flex flex-row items-stretch gap-2 flex-wrap justify-start"></div>
            </div>
        </div>

        <div id="dynamicHiddenInputs"></div>

        <!-- Divider -->
        <div class="w-full h-px bg-gray-200 my-8"></div>

        <!-- Action Buttons -->
        <div class="flex justify-end gap-3">
            <button class="px-6 py-2.5 bg-gray-100 text-gray-700 font-medium text-sm rounded-lg hover:bg-gray-200 transition-colors" 
                type="button" onclick="window.location='{{ route('campaigns.show', $campaign) }}'">
                Cancel
            </button>
            <button class="px-6 py-2.5 bg-green-800 text-white font-medium text-sm rounded-lg hover:bg-green-900 transition-colors shadow-sm" 
                type="submit">
                Update Campaign
            </button>
        </div>
    </form>
</div>

<script>
    window.initialExistingMedia = {!! json_encode($campaign->mediaItems->map(function($item){
        return [
            'media_id' => $item->media->id,
            'url' => $item->media->getUrl(),
            'is_video' => (bool)$item->media->is_video,
            'filename' => $item->media->relative_path ?? $item->media->id,
        ];
    })->values()) !!};
</script>

<script src="{{ asset('js/campaign_form.js') }}"></script>
@endsection
