@extends('layouts.app')

@section('title', 'Urejanje avtorja')

@section('content')
    <div class="obrazec">
        <h1>Urejanje avtorja</h1>
        <p>Spremenite podatke in jih shranite.</p>

        <article>
            <form method="POST" action="{{ route('authors.update', $author) }}">
                @csrf
                @method('PUT')
                @include('authors._form')

                <div class="gumbi">
                    <button type="submit">Shrani spremembe</button>
                    <a href="{{ route('authors.show', $author) }}" role="button" class="secondary outline">Prekliči</a>
                </div>
            </form>
        </article>
    </div>
@endsection
