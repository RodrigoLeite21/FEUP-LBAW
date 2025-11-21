@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6 max-w-2xl">
    <h1 class="text-2xl font-bold mb-4">Create Campaign</h1>

    <form action="{{ route('campaigns.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="block mb-2">Title</label>
        <input name="title" value="{{ old('title') }}" class="w-full mb-3 p-2 border rounded" required>

        <label class="block mb-2">Description</label>
        <textarea name="description" class="w-full mb-3 p-2 border rounded" required>{{ old('description') }}</textarea>

        <label class="block mb-2">Goal</label>
        <input name="goal_amount" type="number" step="0.01" class="w-full mb-3 p-2 border rounded" required>

        <label class="block mb-2">Deadline</label>
        <input name="deadline" type="date" class="w-full mb-3 p-2 border rounded" required>

        <label class="block mb-2">Images / Videos</label>
        <input name="media[]" type="file" multiple accept="image/*,video/*" class="w-full mb-3">

        <button class="px-4 py-2 bg-green-600 text-white rounded">Create</button>
    </form>
</div>
@endsection
