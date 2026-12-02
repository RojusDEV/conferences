@extends('layout.app')

@section('title', $conference->title)

@section('content')
    <div class="rounded bg-white p-6 shadow">
        <h1 class="mb-4 text-2xl font-semibold">{{ __('conferences.titles.show') }}</h1>

        @include('conferences.form', ['conference' => $conference, 'disabled' => true])

        <div class="mt-6">
            <a href="{{ route('conferences.index') }}" class="btn btn-secondary">{{ __('conferences.buttons.back') }}</a>
        </div>
    </div>
@endsection
