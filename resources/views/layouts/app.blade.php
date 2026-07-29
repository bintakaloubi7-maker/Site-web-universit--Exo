<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Université XYZ')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Work+Sans:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #1B2A4A;
            --ivory: #F7F5F0;
            --charcoal: #23262B;
            --amber: #E8A94C;
            --emerald: #2F7A6F;
            --line: #DAD5C8;
        }

        body {
            font-family: 'Work Sans', sans-serif;
            color: var(--charcoal);
            background-color: var(--ivory);
        }

        h1, h2, h3, .font-display {
            font-family: 'Fraunces', serif;
            letter-spacing: -0.01em;
            color: var(--navy);
        }

        .label-mono {
            font-family: 'Space Mono', monospace;
            font-size: 0.72rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--emerald);
        }

        /* Navbar */
        .navbar-uni {
            background-color: var(--navy);
            border-bottom: 3px solid var(--amber);
        }
        .navbar-uni .navbar-brand {
            font-family: 'Fraunces', serif;
            font-weight: 600;
            font-size: 1.35rem;
            color: var(--ivory) !important;
        }
        .navbar-uni .nav-link {
            font-family: 'Space Mono', monospace;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #C9D1E0 !important;
            margin: 0 0.4rem;
            padding: 0.5rem 0.3rem !important;
            border-bottom: 2px solid transparent;
            transition: border-color 0.2s ease, color 0.2s ease;
        }
        .navbar-uni .nav-link:hover,
        .navbar-uni .nav-link.active {
            color: var(--amber) !important;
            border-bottom-color: var(--amber);
        }

        /* Sceau signature */
        .seal {
            width: 84px;
            height: 84px;
            border: 1.5px dashed var(--amber);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .seal-inner {
            width: 64px;
            height: 64px;
            border: 1px solid var(--amber);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-size: 0.7rem;
            text-align: center;
            line-height: 1.1;
            color: var(--amber);
            padding: 4px;
        }

        .btn-amber {
            background-color: var(--amber);
            border-color: var(--amber);
            color: var(--navy);
            font-weight: 600;
        }
        .btn-amber:hover {
            background-color: #d9973a;
            border-color: #d9973a;
            color: var(--navy);
        }

        .card-uni {
            border: 1px solid var(--line);
            border-radius: 4px;
            background: #fff;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card-uni:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(27, 42, 74, 0.08);
        }

        footer.footer-uni {
            background-color: var(--navy);
            color: #C9D1E0;
        }
        footer.footer-uni a {
            color: var(--amber);
            text-decoration: none;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-uni">
        <div class="container">
            <a class="navbar-brand" href="{{ route('accueil') }}">Université XYZ</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('accueil') ? 'active' : '' }}" href="{{ route('accueil') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('apropos') ? 'active' : '' }}" href="{{ route('apropos') }}">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('formations') ? 'active' : '' }}" href="{{ route('formations') }}">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>

                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('admin.formations.index') }}">Administration</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Se déconnecter</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @if (session('success'))
            <div class="container mt-4">
                <div class="alert alert-success">{{ session('success') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer-uni py-5 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <div>
                <div class="font-display fs-5" style="color: var(--ivory);">Université XYZ</div>
                <p class="mb-0 small">&copy; {{ date('Y') }} — Tous droits réservés.</p>
            </div>
            <div class="d-flex gap-4">
                <a href="{{ route('formations') }}">Formations</a>
                <a href="{{ route('contact') }}">Contact</a>
                <a href="{{ route('apropos') }}">À propos</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>