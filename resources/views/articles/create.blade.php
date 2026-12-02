@extends('layout.app')

@section('title', 'Article Creation Form')

@section('content')
    <h4>Article creation form</h4>

    @if (session('status'))
        <p style="color: green">{{ session('status') }}</p>
    @endif

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Title</label><br>
            <input type="text" id="title" name="title" value="{{ old('title') }}">
            @error('title') <div style="color: red">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="content">Content</label><br>
            <textarea id="content" name="content" rows="5">{{ old('content') }}</textarea>
            @error('content') <div style="color: red">{{ $message }}</div> @enderror
        </div>

        <button type="submit">Save</button>
    </form>
@endsection
