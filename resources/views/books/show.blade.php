@extends('layouts.app')

@section('title', $book->title)

@php
    $languages = ['sl' => 'slovenščina', 'hr' => 'hrvaščina', 'en' => 'angleščina', 'de' => 'nemščina', 'it' => 'italijanščina'];
@endphp

@section('content')
    <h1>{{ $book->title }}</h1>

    @if ($book->subtitle)
        <p><em>{{ $book->subtitle }}</em></p>
    @endif

    <p>
        <strong>Avtor:</strong>
        @if ($book->author)
            <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->first_name }} {{ $book->author->last_name }}</a>
        @else
            -
        @endif
        <br>
        <strong>ISBN:</strong> {{ $book->isbn }}<br>
        <strong>Jezik:</strong> {{ $languages[$book->language] ?? $book->language }}<br>
        <strong>Število strani:</strong> {{ $book->pages }}<br>
        <strong>Število izvodov:</strong> {{ $book->copies }}<br>
        <strong>Na voljo za izposojo:</strong> <span class="znacka {{ $book->is_available ? 'da' : '' }}">{{ $book->is_available ? 'da' : 'ne' }}</span><br>
        <strong>Datum izida:</strong> {{ $book->published_at?->format('d. m. Y') ?? '-' }}
    </p>

    <div class="gumbi">
        <a href="{{ route('books.edit', $book) }}" role="button">Uredi</a>
        <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Ali res želite izbrisati to knjigo?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary outline">Izbriši</button>
        </form>
    </div>
@endsection
