@extends('layouts.app')

@section('title', 'Nova knjiga')

@section('content')
    <div class="obrazec">
        <h1>Nova knjiga</h1>
        <p>Vpišite podatke o novi knjigi.</p>

        <article>
            <form method="POST" action="{{ route('books.store') }}">
                @csrf
                @include('books._form')

                <div class="gumbi">
                    <button type="submit">Shrani</button>
                    <a href="{{ route('books.index') }}" role="button" class="secondary outline">Prekliči</a>
                </div>
            </form>
        </article>
    </div>
@endsection
