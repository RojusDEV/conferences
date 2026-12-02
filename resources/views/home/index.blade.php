@extends('layout.app')

@section('title', 'Home page')

@section('content')
    <h1>Home page</h1>
    <p>Welcome to the home page!</p>
    <p><a href="{{ route('home.contact') }}">Contact</a> | <a href="{{ route('posts.index') }}">Posts</a></p>
@endsection
