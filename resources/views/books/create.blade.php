@extends('layouts.app')

@section('title', 'Nova knjiga')

@section('content')
    <h1>Nova knjiga</h1>

    <form method="POST" action="{{ route('books.store') }}">
        @csrf
        @include('books._form')
        <button type="submit">Shrani</button>
    </form>

    <a href="{{ route('books.index') }}">Nazaj na seznam</a>
@endsection
