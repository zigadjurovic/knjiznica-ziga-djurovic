@extends('layouts.app')

@section('title', 'Nov avtor')

@section('content')
    <div class="obrazec">
        <h1>Nov avtor</h1>
        <p>Vpišite podatke o novem avtorju.</p>

        <article>
            <form method="POST" action="{{ route('authors.store') }}">
                @csrf
                @include('authors._form')

                <div class="gumbi">
                    <button type="submit">Shrani</button>
                    <a href="{{ route('authors.index') }}" role="button" class="secondary outline">Prekliči</a>
                </div>
            </form>
        </article>
    </div>
@endsection
