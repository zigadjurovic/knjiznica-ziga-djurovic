@extends('layouts.app')

@section('title', 'Knjige')

@php
    $languages = ['sl' => 'slovenščina', 'hr' => 'hrvaščina', 'en' => 'angleščina', 'de' => 'nemščina', 'it' => 'italijanščina'];
@endphp

@section('content')
    <div class="glava-strani">
        <h1>Knjige</h1>
        <a href="{{ route('books.create') }}" role="button">Nova knjiga</a>
    </div>

    <form method="GET" action="{{ route('books.index') }}" role="search">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Iskanje po naslovu">
        <button type="submit">Išči</button>
    </form>

    @if ($books->isEmpty())
        <article class="prazno">
            @if (request('search'))
                <p>Za iskanje »{{ request('search') }}« ni najdenih knjig.</p>
                <a href="{{ route('books.index') }}">Prikaži vse knjige</a>
            @else
                <p>V knjižnici še ni nobene knjige.</p>
                <a href="{{ route('books.create') }}" role="button">Dodaj prvo knjigo</a>
            @endif
        </article>
    @else
        <div class="mreza">
            @foreach ($books as $book)
                <article>
                    <h3><a href="{{ route('books.show', $book) }}">{{ $book->title }}</a></h3>
                    <p>
                        {{ $book->author?->first_name }} {{ $book->author?->last_name }}<br>
                        <small>{{ $languages[$book->language] ?? $book->language }} · {{ $book->pages }} strani · {{ $book->copies }} izv.</small>
                    </p>
                    <footer>
                        <span class="znacka {{ $book->is_available ? 'da' : '' }}">{{ $book->is_available ? 'na voljo' : 'ni na voljo' }}</span>
                        <a href="{{ route('books.edit', $book) }}">Uredi</a>
                    </footer>
                </article>
            @endforeach
        </div>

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
    @endif
@endsection
