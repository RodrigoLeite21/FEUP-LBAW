@php
    $size = $size ?? 'md';
    $sizeClasses = [
        'sm' => 'w-8 h-8',
        'md' => 'w-10 h-10',
        'lg' => 'w-32 h-32',
    ];
    $iconSizes = [
        'sm' => 'h-4 w-4',
        'md' => 'h-5 w-5',
        'lg' => 'h-16 w-16',
    ];
    $sizeClass = $sizeClasses[$size];
    $iconSize = $iconSizes[$size];
@endphp

@if($user && $user->profilePicture)
    <img src="{{ asset('storage/' . $user->profilePicture->relative_path) }}" 
        alt="{{ $user->name }}" 
        class="{{ $sizeClass }} rounded-full object-cover {{ $class ?? '' }}">
@else
    <div class="{{ $sizeClass }} rounded-full bg-gray-300 flex items-center justify-center {{ $class ?? '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="{{ $iconSize }} text-gray-500" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
        </svg>
    </div>
@endif
