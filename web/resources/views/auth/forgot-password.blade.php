@extends('layouts.app')

@section('title', 'Forgot your password? – Fundly')

@section('content')
<div class="w-full flex justify-center mt-10">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-lg shadow p-6">
        <h1 class="text-xl font-semibold mb-4 text-center">Forgot your password?</h1>
        <p class="text-sm text-gray-600 mb-4">
            Enter your email address and we will send you a link to reset your password.
        </p>

        @if (session('status'))
            <div class="mb-4 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-3">
            @csrf

            <div>
                <label for="email" class="text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 text-sm"
                       @error('email') aria-describedby="email-error" @enderror>
                @error('email')
                    <p id="email-error" class="text-sm text-red-600 mt-1" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="mt-2 inline-flex justify-center items-center px-4 py-2 rounded bg-green-700 text-white text-sm font-semibold hover:bg-green-800">
                Send password reset link
            </button>
        </form>
    </div>
</div>
@endsection
