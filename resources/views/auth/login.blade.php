@extends('layout.app')

@section('title', __('auth.title'))

@section('content')
    <div class="mx-auto max-w-md rounded bg-white p-6 shadow">
        <h1 class="mb-4 text-2xl font-semibold">{{ __('auth.title') }}</h1>

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1 block font-medium">{{ __('auth.email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-input @error('email') form-input-error @enderror">
                @error('email') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
            </div>

            <div>
                <label for="password" class="mb-1 block font-medium">{{ __('auth.password') }}</label>
                <input type="password" id="password" name="password"
                       class="form-input @error('password') form-input-error @enderror">
                @error('password') <div class="mt-1 text-sm text-red-600">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary w-full">{{ __('auth.submit') }}</button>
        </form>
    </div>
@endsection
