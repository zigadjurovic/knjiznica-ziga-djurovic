@extends('layouts.app')

@section('title', $author->first_name . ' ' . $author->last_name)

@section('content')
    <h1>{{ $author->first_name }} {{ $author->last_name }}</h1>

    <p>
        <strong>E-naslov:</strong> {{ $author->email ?? '-' }}<br>
        <strong>Letnica rojstva:</strong> {{ $author->birth_year ?? '-' }}<br>
        <strong>Opomba:</strong> {{ $author->note ?? '-' }}<br>
        <strong>Aktiven:</strong> {{ $author->is_active ? 'da' : 'ne' }}
    </p>

    @if ($author->bio)
        <h2>Biografija</h2>
        <p>{{ $author->bio }}</p>
    @endif

    <h2>Knjige</h2>
    <ul>
        @forelse ($author->books as $book)
            <li><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></li>
        @empty
            <li>Avtor nima knjig.</li>
        @endforelse
    </ul>

    <div class="gumbi">
        <a href="{{ route('authors.edit', $author) }}" role="button">Uredi</a>
        <form method="POST" action="{{ route('authors.destroy', $author) }}" onsubmit="return confirm('Ali res želite izbrisati tega avtorja?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary outline">Izbriši</button>
        </form>
    </div>
@endsection
