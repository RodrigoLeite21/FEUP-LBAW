@extends('layouts.app')

@section('title', 'Reset password – Fundly')

@section('content')
<div class="w-full flex justify-center mt-10">
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-lg shadow p-6">
        <h1 class="text-xl font-semibold mb-4 text-center">Reset password</h1>

        <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-3">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required
                       class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 text-sm"
                       @error('email') aria-describedby="email-error" @enderror>
                @error('email')
                    <p id="email-error" class="text-sm text-red-600 mt-1" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="text-sm font-medium">New password</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 text-sm"
                       @error('password') aria-describedby="password-error" @enderror>
                @error('password')
                    <p id="password-error" class="text-sm text-red-600 mt-1" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="text-sm font-medium">Confirm password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 text-sm"
                       @error('password_confirmation') aria-describedby="password_confirmation-error" @enderror>
                @error('password_confirmation')
                    <p id="password_confirmation-error" class="text-sm text-red-600 mt-1" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="mt-2 inline-flex justify-center items-center px-4 py-2 rounded bg-green-700 text-white text-sm font-semibold hover:bg-green-800">
                Reset password
            </button>
        </form>
    </div>
</div>
@endsection
