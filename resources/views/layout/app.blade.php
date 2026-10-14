@extends('layout.app')

@section('title', 'List of posts')

@section('Content')
    @foreach($posts as $post)
        <h1> {{$post['title']}}</h1>
        <p> {{ $post['content'] }}</p>
    @endforeach
@endsection
