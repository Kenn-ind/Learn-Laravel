<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Animal Wiki') — Dunia Hewan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #F5F0E8;
            --dark: #1A1612;
            --muted: #6B6257;
            --accent-cat: #D4845A;
            --accent-dog: #5A7DB4;
            --accent-bird: #6BAD7A;
            --border: #DDD5C8;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background-color: var(--cream);
            color: var(--dark);
            min-height: 100vh;
        }

        /* NAV */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            background: var(--dark);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            border-bottom: 1px solid #2e2821;
        }

        .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            color: var(--cream);
            text-decoration: none;
            letter-spacing: 0.02em;
        }

        .nav-brand span {
            color: var(--accent-cat);
        }

        .nav-links {
            display: flex;
            gap: 0.25rem;
            list-style: none;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            text-decoration: none;
            color: #A09890;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 6px;
            transition: color 0.2s, background 0.2s;
            letter-spacing: 0.02em;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--cream);
            background: rgba(255,255,255,0.07);
        }

        .nav-links a .nav-icon { font-size: 1rem; }

        /* PAGE CONTENT */
        main {
            max-width: 1000px;
            margin: 0 auto;
            padding: 3rem 2rem 6rem;
        }

        /* HERO */
        .hero {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: end;
            gap: 2rem;
            padding-bottom: 2.5rem;
            border-bottom: 1px solid var(--border);
            margin-bottom: 3rem;
        }

        .hero-tag {
            display: inline-block;
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--accent);
            background: color-mix(in srgb, var(--accent) 12%, transparent);
            padding: 0.3rem 0.8rem;
            border-radius: 100px;
            margin-bottom: 1rem;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4rem);
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .hero h1 em {
            font-style: italic;
            color: var(--accent);
        }

        .hero-desc {
            margin-top: 1rem;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.7;
            max-width: 55ch;
        }

        .hero-emoji {
            font-size: 6rem;
            line-height: 1;
            filter: drop-shadow(0 8px 20px rgba(0,0,0,0.12));
            animation: float 4s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* STATS ROW */
        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--border);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 3rem;
        }

        .stat {
            background: white;
            padding: 1.5rem;
            text-align: center;
        }

        .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--accent);
            line-height: 1;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 0.4rem;
        }

        /* CARDS GRID */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        .cards {
            display: grid;
            gap: 1.25rem;
        }

        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.75rem;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--accent);
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.08);
        }

        .card-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .card-icon {
            font-size: 2.5rem;
        }

        .card-badge {
            font-size: 0.7rem;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted);
            background: var(--cream);
            padding: 0.25rem 0.7rem;
            border-radius: 100px;
            border: 1px solid var(--border);
        }

        .card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.35rem;
            margin-bottom: 0.6rem;
        }

        .card p {
            color: var(--muted);
            font-size: 0.925rem;
            line-height: 1.7;
        }

        /* FACT LIST */
        .facts {
            margin-top: 1.25rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .fact-chip {
            font-size: 0.8rem;
            padding: 0.3rem 0.8rem;
            border-radius: 100px;
            background: color-mix(in srgb, var(--accent) 8%, var(--cream));
            color: var(--dark);
            border: 1px solid color-mix(in srgb, var(--accent) 20%, transparent);
        }

        /* CTA LINK */
        .card-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            margin-top: 1.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--accent);
            text-decoration: none;
            transition: gap 0.2s;
        }

        .card-link:hover { gap: 0.7rem; }

        /* FOOTER */
        footer {
            text-align: center;
            padding: 2rem;
            border-top: 1px solid var(--border);
            font-size: 0.8rem;
            color: var(--muted);
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .hero { grid-template-columns: 1fr; }
            .hero-emoji { display: none; }
            .stats { grid-template-columns: 1fr; }
            nav { padding: 0 1rem; }
            main { padding: 2rem 1rem 4rem; }
        }
    </style>
    @stack('styles')
</head>
<body>

<nav>
    <a href="{{ url('/') }}" class="nav-brand">Animal<span>Wiki</span></a>
    <ul class="nav-links">
        <li>
            <a href="{{ route('animals.cat') }}" class="{{ request()->routeIs('animals.cat') ? 'active' : '' }}">
                <span class="nav-icon">🐱</span> Kucing
            </a>
        </li>
        <li>
            <a href="{{ route('animals.dog') }}" class="{{ request()->routeIs('animals.dog') ? 'active' : '' }}">
                <span class="nav-icon">🐶</span> Anjing
            </a>
        </li>
        <li>
            <a href="{{ route('animals.bird') }}" class="{{ request()->routeIs('animals.bird') ? 'active' : '' }}">
                <span class="nav-icon">🐦</span> Burung
            </a>
        </li>
    </ul>
</nav>

<main>
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} AnimalWiki · Dibuat dengan ❤️ menggunakan Laravel
</footer>

</body>
</html>
