@extends('layout.app')

@section('title', 'List of posts')

@section('content')
    @forelse($posts as $post)
        <h1>{{ $post['title'] }}</h1>
        <p>{{ $post['content'] }}</p>
    @empty
        <h2>List is empty</h2>
    @endforelse
@endsection
