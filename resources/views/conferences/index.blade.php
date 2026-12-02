@extends('layout.app')

@section('title', __('conferences.titles.index'))

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">{{ __('conferences.titles.index') }}</h1>

        @auth
            <a href="{{ route('conferences.create') }}" class="btn btn-primary">{{ __('conferences.buttons.create') }}</a>
        @endauth
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($conferences as $conference)
            <div class="flex flex-col rounded bg-white p-4 shadow">
                <h2 class="mb-2 text-lg font-semibold">{{ $conference->title }}</h2>

                <p class="text-sm"><span class="font-medium">{{ __('conferences.fields.date') }}:</span> {{ $conference->date->format('Y-m-d') }}</p>
                <p class="text-sm"><span class="font-medium">{{ __('conferences.fields.address') }}:</span> {{ $conference->address }}</p>
                <p class="text-sm"><span class="font-medium">{{ __('conferences.fields.participants_count') }}:</span> {{ $conference->participants_count }}</p>

                <p class="mt-2 mb-4 line-clamp-3 text-sm text-gray-600">{{ $conference->description }}</p>

                <div class="mt-auto flex gap-2">
                    <a href="{{ route('conferences.show', $conference) }}" class="btn btn-secondary">{{ __('conferences.buttons.show') }}</a>

                    @auth
                        <a href="{{ route('conferences.edit', $conference) }}" class="btn btn-warning">{{ __('conferences.buttons.edit') }}</a>
                        <button type="button" class="btn btn-danger js-delete-button"
                                data-action="{{ route('conferences.destroy', $conference) }}">
                            {{ __('conferences.buttons.delete') }}
                        </button>
                    @endauth
                </div>
            </div>
        @empty
            <p class="text-gray-500">{{ __('conferences.empty') }}</p>
        @endforelse
    </div>

    @auth
        {{-- Delete confirmation modal --}}
        <div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
            <div class="w-full max-w-sm rounded bg-white p-6 shadow-lg">
                <h2 class="mb-2 text-lg font-semibold">{{ __('conferences.delete_modal.title') }}</h2>
                <p class="mb-6 text-gray-600">{{ __('conferences.delete_modal.text') }}</p>

                <form id="delete-form" method="POST" class="flex justify-end gap-2">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-secondary js-modal-close">{{ __('conferences.buttons.cancel') }}</button>
                    <button type="submit" class="btn btn-danger">{{ __('conferences.buttons.delete') }}</button>
                </form>
            </div>
        </div>
    @endauth
@endsection
