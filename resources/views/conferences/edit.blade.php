@extends('layout.app')

@section('title', __('conferences.titles.edit'))

@section('content')
    <div class="rounded bg-white p-6 shadow">
        <h1 class="mb-4 text-2xl font-semibold">{{ __('conferences.titles.edit') }}</h1>

        <form action="{{ route('conferences.update', $conference) }}" method="POST">
            @csrf
            @method('PUT')

            @include('conferences.form', ['conference' => $conference])

            <div class="mt-6 flex gap-2">
                <button type="submit" class="btn btn-primary">{{ __('conferences.buttons.update') }}</button>
                <a href="{{ route('conferences.index') }}" class="btn btn-secondary">{{ __('conferences.buttons.back') }}</a>
            </div>
        </form>
    </div>
@endsection
