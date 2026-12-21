@extends('layouts.app')

@section('title', 'Knjige')

@php
    $languages = ['sl' => 'slovenščina', 'hr' => 'hrvaščina', 'en' => 'angleščina', 'de' => 'nemščina', 'it' => 'italijanščina'];
@endphp

@section('content')
    <h1>Knjige</h1>

    <p><a href="{{ route('books.create') }}" role="button">Nova knjiga</a></p>

    <form method="GET" action="{{ route('books.index') }}" role="search">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Iskanje po naslovu">
        <button type="submit">Išči</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Naslov</th>
                <th>Avtor</th>
                <th>Jezik</th>
                <th>Strani</th>
                <th>Izvodi</th>
                <th>Na voljo</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($books as $book)
                <tr>
                    <td><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></td>
                    <td>{{ $book->author?->first_name }} {{ $book->author?->last_name }}</td>
                    <td>{{ $languages[$book->language] ?? $book->language }}</td>
                    <td>{{ $book->pages }}</td>
                    <td>{{ $book->copies }}</td>
                    <td>{{ $book->is_available ? 'da' : 'ne' }}</td>
                    <td><a href="{{ route('books.edit', $book) }}">Uredi</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Ni najdenih knjig.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <nav>
        <ul>
            @if ($books->previousPageUrl())
                <li><a href="{{ $books->previousPageUrl() }}">Prejšnja</a></li>
            @endif
            <li>Stran {{ $books->currentPage() }} od {{ $books->lastPage() }}</li>
            @if ($books->nextPageUrl())
                <li><a href="{{ $books->nextPageUrl() }}">Naslednja</a></li>
            @endif
        </ul>
    </nav>
@endsection
