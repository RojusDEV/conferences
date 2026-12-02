@extends('layout.app')


@section('title', 'Post authors')

@section('content')
    <h1>{{ $post['title'] }} </h1>
    <p>Author: {{ "{$author['name']}, {$author['surname']}" }} </p>
@endsection
