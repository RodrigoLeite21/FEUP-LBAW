@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Edit Profile</h1>

        @if (session('status'))
            <div class="mb-6 text-green-700 bg-green-50 border border-green-200 rounded-lg px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="post" action="{{ route('profile.update') }}"
            class="bg-white border border-gray-300 shadow rounded-lg p-8" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-3 mb-6 items-start">
                <div class="w-full flex flex-row items-center gap-4">
                    <label for="picture"
                        class="relative inline-block cursor-pointer group items-center justify-center w-1/6">
                        <input type="file" id="picture" name="picture" class="sr-only" accept="image/*">
                        <div id="picturePreview"
                            class="w-full max-w-[350px] aspect-square overflow-hidden rounded-full border-4 border-gray-100 shadow-sm">
                            @if(!empty($user->profilePicture) && !empty($user->profilePicture->relative_path))
                                <img id="pictureImage" src="{{ asset('storage/' . $user->profilePicture->relative_path) }}"
                                    alt="{{ $user->name }}" class="w-full h-full object-cover">
                            @else
                                <div id="pictureImage"
                                    class="w-full h-full rounded-full bg-gray-200 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-gray-400" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <p
                            class="absolute left-0 right-0 bottom-0 w-full h-full bg-green-600 flex flex-col items-center justify-center text-white text-sm text-center rounded-full opacity-0 transition-opacity duration-150 group-hover:opacity-100">
                            Update
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                className="lucide lucide-image-plus-icon lucide-image-plus w-4 h-4">
                                <path d="M16 5h6" />
                                <path d="M19 2v6" />
                                <path d="M21 11.5V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7.5" />
                                <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                <circle cx="9" cy="9" r="2" />
                            </svg>
                        </p>
                    </label>
                    <!-- Name -->
                    <div class="w-5/6">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
                        <input id="name" name="name" type="text"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent transition-shadow"
                            value="{{ old('name', $user->name) }}" required>
                        @error('name') <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="w-full flex items-center">
                    <div class="space-y-6 w-full">
                        <!-- Username -->
                        <div>
                            <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">Username</label>
                            <input id="username" name="username" type="text"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent transition-shadow"
                                value="{{ old('username', $user->username) }}" required>
                            @error('username') <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input id="email" name="email" type="email"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent transition-shadow"
                                value="{{ old('email', $user->email) }}" required>
                            @error('email') <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="space-y-6 w-full">
                    <!-- New Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">New Password</label>
                        <input id="password" name="password" type="password"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent transition-shadow"
                            placeholder="Leave blank to keep current password">
                        @error('password') <span class="text-sm text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        <p class="text-sm text-gray-500 mt-1">Leave blank to keep your current password.</p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">Confirm
                            New
                            Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-800 focus:border-transparent transition-shadow"
                            placeholder="Confirm your new password">
                    </div>
                </div>

                <!-- Divider -->
                <div class="w-full h-px bg-gray-200 my-8"></div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row justify-end gap-3">
                    <a href="{{ route('profile.show') }}"
                        class="px-6 py-2.5 bg-gray-100 text-gray-700 font-medium text-sm rounded-lg hover:bg-gray-200 transition-colors text-center">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 bg-green-800 text-white font-medium text-sm rounded-lg hover:bg-green-900 transition-colors shadow-sm">
                        Save Changes
                    </button>
                </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pictureInput = document.getElementById('picture');
            const picturePreview = document.getElementById('picturePreview');
            const pictureImage = document.getElementById('pictureImage');

            pictureInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                
                if (file) {
                    // Validate file type
                    if (!file.type.match('image.*')) {
                        alert('Please select an image file.');
                        return;
                    }

                    // Validate file size (2MB max)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Image size must be less than 2MB.');
                        return;
                    }

                    // Create a FileReader to preview the image
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        // Replace the content with a new img element
                        picturePreview.innerHTML = `
                            <img src="${e.target.result}" 
                                 alt="Profile Preview" 
                                 class="w-full h-full object-cover">
                        `;
                    };
                    
                    reader.readAsDataURL(file);
                }
            });
        });
    </script>
@endsection