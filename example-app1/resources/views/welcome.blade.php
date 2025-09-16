<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Creative Computing • IADT') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            :root{--bg:#FDFDFC;--fg:#1b1b18}
            *{box-sizing:border-box}html,body{margin:0}
            body{font-family:'Instrument Sans',ui-sans-serif,system-ui,sans-serif;background:var(--bg);color:var(--fg)}
            a{color:inherit;text-decoration:none}
            .container{max-width:960px;margin:0 auto;padding:2rem}
            .btn{display:inline-block;padding:.6rem 1rem;border:1px solid #111;border-radius:.375rem}
            .btn.primary{background:#111;color:#fff}
            .chip{display:inline-block;padding:.25rem .6rem;border:1px solid #e4e4e4;border-radius:999px;font-size:.825rem;margin-right:.5rem}
            .card{background:#fff;border:1px solid #e8e8e8;border-radius:.75rem;box-shadow:0 1px 2px rgba(0,0,0,.06)}
            .muted{color:#6f6f6f}
            .grid{display:grid;gap:1rem}
            @media (min-width:960px){.grid-2{grid-template-columns:1.1fr .9fr}}
        </style>
    @endif
</head>
<body>
<header class="container" style="display:flex;justify-content:flex-end;gap:.75rem;">
    @if (Route::has('login'))
        @auth
            <a href="{{ url('/dashboard') }}" class="btn">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn">Log in</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn">Register</a>
            @endif
        @endauth
    @endif
</header>

<main class="container grid grid-2">
    <section class="card" style="padding:2rem;">
        <h1 style="font-size:2rem;line-height:1.1;margin:0 0 .5rem 0;">Hi, I’m a 20-year-old lad at IADT</h1>
        <p class="muted" style="margin:0 0 1rem 0;">
            6ft, sharp as a tack, second-year <strong>Creative Computing</strong> student. I like clean code, playful UI,
            and projects that ship.
        </p>

        <div style="margin:1rem 0 1.25rem 0;">
            <span class="chip">Laravel & PHP</span>
            <span class="chip">JavaScript</span>
            <span class="chip">Tailwind</span>
            <span class="chip">Creative Coding</span>
        </div>

        <div style="display:flex;gap:.75rem;flex-wrap:wrap;">
            <a href="{{ url('/projects') }}" class="btn primary">See projects</a>
            <a href="{{ url('/about') }}" class="btn">About me</a>
            <a href="{{ url('/contact') }}" class="btn">Get in touch</a>
        </div>

        <hr style="margin:2rem 0;border:0;border-top:1px solid #eee">

        <h2 style="font-size:1.25rem;margin:.25rem 0 0 0;">What I’m working on</h2>
        <ul style="margin:.5rem 0 0 1rem;">
            <li>Small Laravel app that tracks studio time & ideas.</li>
            <li>Generative art experiments (p5.js & Canvas).</li>
            <li>Portfolio refresh with a focus on fast, accessible UX.</li>
        </ul>
    </section>

    <aside class="card" style="padding:2rem;display:flex;flex-direction:column;gap:1rem;">
        <div>
            <h3 style="margin:0 0 .25rem 0;">Quick stats</h3>
            <p class="muted" style="margin:0">Age 20 • 6'0" • Based near Dublin</p>
        </div>

        <div>
            <h3 style="margin:0 0 .25rem 0;">Goals this year</h3>
            <ul style="margin:.5rem 0 0 1rem;">
                <li>Land a summer internship.</li>
                <li>Ship 3 public projects.</li>
                <li>Contribute to an open-source package.</li>
            </ul>
        </div>

        <div>
            <h3 style="margin:0 0 .25rem 0;">Links</h3>
            <ul style="margin:.5rem 0 0 1rem;">
                <li><a href="https://laravel.com/docs" target="_blank">Laravel Docs</a></li>
                <li><a href="https://laracasts.com" target="_blank">Laracasts</a></li>
                <li><a href="{{ url('/cv') }}">CV / Resume</a></li>
            </ul>
        </div>
    </aside>
</main>

<footer class="container" style="padding:2rem 2rem 3rem;color:#8a8a8a;">
    <span>© {{ date('Y') }} — Built with Laravel. Deployed whenever coffee runs low.</span>
</footer>
</body>
</html>
