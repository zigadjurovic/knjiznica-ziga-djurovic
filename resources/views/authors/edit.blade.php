@extends('layouts.app')

@section('title', 'Urejanje avtorja')

@section('content')
    <h1>Urejanje avtorja</h1>

    <form method="POST" action="{{ route('authors.update', $author) }}">
        @csrf
        @method('PUT')
        @include('authors._form')
        <button type="submit">Shrani spremembe</button>
    </form>

    <a href="{{ route('authors.show', $author) }}">Nazaj</a>
@endsection
