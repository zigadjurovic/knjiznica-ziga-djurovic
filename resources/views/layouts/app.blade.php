<!DOCTYPE html>
<html lang="sl" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Source+Sans+3:wght@400;600&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
    <style>
        :root {
            --barva-glavna: #7a3e2e;
            --barva-temna: #4f251a;
            --barva-ozadje: #faf6f0;
            --barva-kartica: #ffffff;
            --barva-zelena: #2f7d4f;
            --barva-siva: #8a8178;
            --pisava-besedilo: 'Source Sans 3', system-ui, sans-serif;
            --pisava-naslovi: 'Merriweather', Georgia, serif;
        }

        :root[data-theme=light] {
            --pico-font-family: var(--pisava-besedilo);
            --pico-primary: var(--barva-glavna);
            --pico-primary-background: var(--barva-glavna);
            --pico-primary-border: var(--barva-glavna);
            --pico-primary-hover: var(--barva-temna);
            --pico-primary-hover-background: var(--barva-temna);
            --pico-primary-hover-border: var(--barva-temna);
            --pico-background-color: var(--barva-ozadje);
            --pico-card-background-color: var(--barva-kartica);
        }

        h1, h2, h3 {
            font-family: var(--pisava-naslovi);
            color: var(--barva-temna);
        }

        .glava {
            background: var(--barva-glavna);
            margin-bottom: 2rem;
        }

        .glava nav a,
        .glava nav strong {
            color: #fff;
        }

        .logotip {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
        }

        .logotip img {
            width: 32px;
            height: 32px;
        }

        .noga {
            margin-top: 3rem;
            padding: 1.5rem 0;
            border-top: 1px solid #e4dcd2;
            color: var(--barva-siva);
            text-align: center;
        }

        .sporocilo {
            border-left: 4px solid var(--barva-zelena);
        }

        .znacka {
            display: inline-block;
            padding: 0.1rem 0.6rem;
            border-radius: 1rem;
            font-size: 0.85rem;
            color: #fff;
            background: var(--barva-siva);
        }

        .znacka.da {
            background: var(--barva-zelena);
        }

        .mreza {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 1.25rem;
        }

        .mreza article {
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        .mreza article h3 {
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
        }

        .mreza article footer {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .prazno {
            text-align: center;
            color: var(--barva-siva);
            padding: 2rem;
        }

        .glava-strani {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .glava-strani h1 {
            margin: 0;
        }

        @media (max-width: 600px) {
            .glava nav {
                flex-direction: column;
            }

            .mreza {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="glava">
        <nav class="container">
            <ul>
                <li>
                    <a href="{{ route('books.index') }}" class="logotip">
                        <img src="{{ asset('favicon.svg') }}" alt="">
                        <strong>Knjižnica - Žiga Djurovič</strong>
                    </a>
                </li>
            </ul>
            <ul>
                <li><a href="{{ route('books.index') }}">Knjige</a></li>
                <li><a href="{{ route('authors.index') }}">Avtorji</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        @if (session('success'))
            <article class="sporocilo">{{ session('success') }}</article>
        @endif

        @yield('content')
    </main>

    <footer class="noga">
        <div class="container">
            Knjižnica &copy; {{ date('Y') }} - Spletne tehnologije
        </div>
    </footer>
</body>
</html>
