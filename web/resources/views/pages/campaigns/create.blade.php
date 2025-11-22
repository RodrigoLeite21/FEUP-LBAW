@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Create Campaign</h1>

    <form action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data" class="bg-green-200 p-6 rounded-lg">
        @csrf

        <label class="block mb-2 font-bold">Title</label>
        <input name="title" value="{{ old('title') }}" class="w-full mb-6 p-2 border rounded" required>

        <label class="block mb-2 font-bold">Description</label>
        <textarea name="description" class="w-full mb-6 p-2 border rounded" required>{{ old('description') }}</textarea>

        <label class="block mb-2 font-bold">Category</label>
        <select name="category_id" class="w-full mb-6 p-2 border rounded">
            <option value="">- Select category -</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label class="block mb-2 font-bold">Goal (€)</label>
        <input name="goal_amount" type="number" value="{{ old('goal_amount') }}" step="0.1" class="w-full mb-6 p-2 border rounded" required>

        <label class="block mb-2 font-bold">Deadline</label>
        <input name="deadline" type="date" value="{{ old('deadline') }}" class="w-full mb-6 p-2 border rounded" required>

        <label class="block mb-1 font-bold">Media</label>
        <span class="font-normal text-sm italic block mt-0 mb-3">Choose images or videos to add to your campaign.</span>

        <input id="mediaInput" name="media[]" type="file" multiple accept="image/*,video/*" class="hidden">

        <div class="flex items-center gap-2 mb-6">
            <button type="button" id="addMediaBtn" class="px-3 py-1 bg-green-600 text-white rounded shadow hover:opacity-90">Add</button>
            <p id="mediaCount" class="text-sm text-gray-700">No files selected</p>
        </div>

        <div id="uploadedMediaList" class="flex flex-wrap gap-3 mb-3"></div>

        <div class="flex justify-end">
            <button class="px-4 py-2 bg-gray-500 text-white rounded mr-2" type="button" onclick="window.location='{{ route('home') }}'">Cancel</button>
            <button class="px-4 py-2 bg-green-800 text-white rounded">Create</button>
        </div>
    </form>
</div>

<script src="{{ asset('js/campaign_form.js') }}"></script>
@endsection
