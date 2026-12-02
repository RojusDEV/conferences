@extends('layout.app')

@section('title', __('conferences.titles.create'))

@section('content')
    <div class="rounded bg-white p-6 shadow">
        <h1 class="mb-4 text-2xl font-semibold">{{ __('conferences.titles.create') }}</h1>

        <form action="{{ route('conferences.store') }}" method="POST">
            @csrf

            @include('conferences.form')

            <div class="mt-6 flex gap-2">
                <button type="submit" class="btn btn-primary">{{ __('conferences.buttons.add') }}</button>
                <a href="{{ route('conferences.index') }}" class="btn btn-secondary">{{ __('conferences.buttons.back') }}</a>
            </div>
        </form>
    </div>
@endsection
