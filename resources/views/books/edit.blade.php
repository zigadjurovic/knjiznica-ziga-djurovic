@extends('layouts.app')

@section('title', 'Urejanje knjige')

@section('content')
    <h1>Urejanje knjige</h1>

    <form method="POST" action="{{ route('books.update', $book) }}">
        @csrf
        @method('PUT')
        @include('books._form')
        <button type="submit">Shrani spremembe</button>
    </form>

    <a href="{{ route('books.show', $book) }}">Nazaj</a>
@endsection
