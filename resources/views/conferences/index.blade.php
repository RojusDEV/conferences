@extends('layout.app')

@section('title', __('conferences.titles.index'))

@section('content')
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-semibold">{{ __('conferences.titles.index') }}</h1>

        @auth
            <a href="{{ route('conferences.create') }}" class="btn btn-primary">{{ __('conferences.buttons.create') }}</a>
        @endauth
    </div>

    <div class="overflow-x-auto rounded bg-white shadow">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-sm uppercase text-gray-600">
                <tr>
                    <th class="px-4 py-3">{{ __('conferences.fields.title') }}</th>
                    <th class="px-4 py-3">{{ __('conferences.fields.date') }}</th>
                    <th class="px-4 py-3">{{ __('conferences.fields.address') }}</th>
                    <th class="px-4 py-3">{{ __('conferences.fields.participants_count') }}</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($conferences as $conference)
                    <tr class="border-t">
                        <td class="px-4 py-3 font-medium">{{ $conference->title }}</td>
                        <td class="px-4 py-3">{{ $conference->date->format('Y-m-d') }}</td>
                        <td class="px-4 py-3">{{ $conference->address }}</td>
                        <td class="px-4 py-3">{{ $conference->participants_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('conferences.show', $conference) }}" class="btn btn-secondary">{{ __('conferences.buttons.show') }}</a>

                                @auth
                                    <a href="{{ route('conferences.edit', $conference) }}" class="btn btn-warning">{{ __('conferences.buttons.edit') }}</a>
                                    <button type="button" class="btn btn-danger js-delete-button"
                                            data-action="{{ route('conferences.destroy', $conference) }}">
                                        {{ __('conferences.buttons.delete') }}
                                    </button>
                                @endauth
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">{{ __('conferences.empty') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
