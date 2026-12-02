@extends('layout.app')

@section('title', 'Contact')

@section('content')
    <h1>Contact</h1>
    <p>This is the contact page.</p>
    <p><a href="{{ route('home.index') }}">Home</a></p>
@endsection
