@extends('layouts.app')

@section('title', 'Urejanje knjige')

@section('content')
    <div class="obrazec">
        <h1>Urejanje knjige</h1>
        <p>Spremenite podatke in jih shranite.</p>

        <article>
            <form method="POST" action="{{ route('books.update', $book) }}">
                @csrf
                @method('PUT')
                @include('books._form')

                <div class="gumbi">
                    <button type="submit">Shrani spremembe</button>
                    <a href="{{ route('books.show', $book) }}" role="button" class="secondary outline">Prekliči</a>
                </div>
            </form>
        </article>
    </div>
@endsection
