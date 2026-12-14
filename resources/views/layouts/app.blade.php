<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'SangLien') · SangLien</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #08090C;
            --card: #11151B;
            --card-2: #161C24;
            --line: #20272F;
            --line-soft: #1A2028;
            --text: #EDF0F4;
            --muted: #93A0B0;
            --accent: #FF3B4E;
            --accent-2: #FF7A86;
            --accent-soft: rgba(255, 59, 78, .12);
            --green: #35D07F;
            --amber: #FFC24B;
            --radius: 18px;
            --bs-body-bg: #08090C;
            --bs-body-color: #EDF0F4;
            --bs-border-color: #20272F;
            --bs-link-color: #FF7A86;
            --bs-link-hover-color: #FFB3BA;
        }

        html, body { background: var(--bg); }
        body {
            color: var(--text);
            font-family: -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }
        body::before {
            content: "";
            position: fixed;
            inset: -20% 0 auto 0;
            height: 620px;
            background:
                radial-gradient(560px 320px at 18% 0%, rgba(255, 59, 78, .18), transparent 70%),
                radial-gradient(520px 300px at 82% -10%, rgba(70, 110, 255, .10), transparent 70%);
            pointer-events: none;
            z-index: 0;
        }
        main, header, footer { position: relative; z-index: 1; }

        h1, h2, h3, h4, h5, h6 { letter-spacing: -.02em; font-weight: 750; }
        p { color: var(--text); }
        .text-muted { color: var(--muted) !important; }

        /* ---------- Navigation ---------- */
        .app-nav {
            position: sticky; top: 0; z-index: 50;
            background: rgba(8, 9, 12, .82);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--line-soft);
        }
        .brand {
            display: inline-flex; align-items: center; gap: .55rem;
            color: var(--text); text-decoration: none;
            font-weight: 800; letter-spacing: -.01em; font-size: 1.15rem;
        }
        .brand:hover { color: #fff; }
        .brand svg { width: 22px; height: 22px; }
        .brand span { color: var(--accent-2); }

        .nav-links {
            display: flex; gap: .25rem; overflow-x: auto;
            padding-bottom: .55rem; scrollbar-width: none;
        }
        .nav-links::-webkit-scrollbar { display: none; }
        .nav-links a {
            color: var(--muted); text-decoration: none; white-space: nowrap;
            padding: .42rem .8rem; border-radius: 999px; font-size: .92rem;
            border: 1px solid transparent; transition: all .15s ease;
        }
        .nav-links a:hover { color: #fff; background: var(--card-2); }
        .nav-links a.actif { color: #fff; background: var(--accent-soft); border-color: rgba(255, 59, 78, .28); }

        /* ---------- Boutons ---------- */
        .btn { border-radius: 12px; font-weight: 600; padding: .55rem 1rem; transition: all .15s ease; }
        .btn-sm { border-radius: 10px; padding: .38rem .75rem; font-size: .85rem; }
        .btn-accent, .btn-sanglien {
            background: linear-gradient(180deg, #FF4A5B, #E5263A);
            border: 0; color: #fff;
            box-shadow: 0 10px 26px rgba(229, 38, 58, .26);
        }
        .btn-accent:hover, .btn-accent:focus, .btn-sanglien:hover, .btn-sanglien:focus {
            background: linear-gradient(180deg, #FF5E6D, #F02B40);
            color: #fff; transform: translateY(-1px);
            box-shadow: 0 14px 32px rgba(229, 38, 58, .34);
        }
        .btn-outline-accent, .btn-outline-sanglien {
            border: 1px solid rgba(255, 59, 78, .45); color: var(--accent-2); background: transparent;
        }
        .btn-outline-accent:hover, .btn-outline-sanglien:hover {
            background: var(--accent-soft); color: #fff; border-color: var(--accent);
        }
        .btn-ghost { background: var(--card-2); border: 1px solid var(--line); color: var(--text); }
        .btn-ghost:hover { background: #1B222B; border-color: #2C3542; color: #fff; }
        .btn-outline-secondary { border-color: var(--line); color: var(--muted); }
        .btn-outline-secondary:hover { background: var(--card-2); border-color: #2C3542; color: var(--text); }
        .btn-light { background: var(--card-2); border-color: var(--line); color: var(--text); }
        .btn-light:hover { background: #1B222B; color: #fff; }

        /* ---------- Cartes ---------- */
        .carte {
            background: linear-gradient(180deg, #12171E 0%, #0F1319 100%);
            border: 1px solid var(--line);
            border-radius: var(--radius);
        }
        .carte-demande { transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; }
        .carte-demande:hover {
            transform: translateY(-3px);
            border-color: #2C3542;
            box-shadow: 0 22px 48px rgba(0, 0, 0, .55);
        }

        .titre-section { color: var(--text); font-weight: 800; }

        .groupe-sanguin {
            font-size: 2.5rem; font-weight: 800; line-height: 1.05;
            color: #FF5A6B;
            text-shadow: 0 0 24px rgba(255, 59, 78, .35);
        }

        /* ---------- Héros ---------- */
        .hero {
            border: 1px solid var(--line);
            border-radius: 26px;
            padding: 3rem 2rem;
            background:
                radial-gradient(520px 260px at 12% 0%, rgba(255, 59, 78, .20), transparent 70%),
                linear-gradient(180deg, #141A22, #0D1116);
            margin-bottom: 2rem;
        }
        .hero h1 { font-size: clamp(2rem, 4.4vw, 3.1rem); font-weight: 800; margin-bottom: .9rem; }
        .hero .kicker {
            display: inline-flex; align-items: center; gap: .5rem;
            font-size: .75rem; letter-spacing: .12em; text-transform: uppercase;
            color: var(--accent-2); font-weight: 700; margin-bottom: 1rem;
        }
        .hero .kicker::before {
            content: ""; width: 7px; height: 7px; border-radius: 50%;
            background: var(--accent); box-shadow: 0 0 0 5px rgba(255, 59, 78, .16);
        }
        .hero p.lead { color: var(--muted); max-width: 46ch; }

        .stat {
            background: rgba(255, 255, 255, .03);
            border: 1px solid var(--line-soft);
            border-radius: 14px; padding: .9rem 1rem;
        }
        .stat .valeur { font-size: 1.6rem; font-weight: 800; line-height: 1.1; }
        .stat .libelle { font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); }

        /* ---------- Badges ---------- */
        .badge {
            border-radius: 999px; font-weight: 600; font-size: .7rem;
            letter-spacing: .04em; text-transform: uppercase;
            padding: .38rem .65rem; border: 1px solid transparent;
        }
        .badge-type, .badge.bg-light {
            background: #1A212B !important; color: #C9D3DF !important; border-color: #28313C !important;
        }
        .badge-urgent, .badge.bg-danger {
            background: rgba(255, 59, 78, .14) !important; color: #FF8A94 !important;
            border-color: rgba(255, 59, 78, .32) !important;
        }
        .badge-collecte, .badge.bg-success {
            background: rgba(53, 208, 127, .13) !important; color: #6EE7A8 !important;
            border-color: rgba(53, 208, 127, .30) !important;
        }
        .badge.bg-secondary { background: #1A212B !important; color: #9AA4B2 !important; border-color: #28313C !important; }
        .badge.bg-warning { background: rgba(255, 194, 75, .14) !important; color: #FFD07A !important; border-color: rgba(255, 194, 75, .3) !important; }
        .badge.bg-danger.text-white { color: #fff !important; }

        /* ---------- Formulaires ---------- */
        .form-label { font-size: .86rem; color: #C7CFDA; font-weight: 600; margin-bottom: .35rem; }
        .form-control, .form-select {
            background: #0E1218; border: 1px solid #28313C; color: var(--text);
            border-radius: 12px; padding: .6rem .8rem;
        }
        .form-control:focus, .form-select:focus {
            background: #0E1218; border-color: var(--accent); color: #fff;
            box-shadow: 0 0 0 4px rgba(255, 59, 78, .16);
        }
        .form-control::placeholder { color: #5C6775; }
        .form-control.is-invalid, .form-select.is-invalid { border-color: #FF5A6B; }
        .form-text { color: var(--muted); font-size: .78rem; }
        .obligatoire::after { content: " *"; color: var(--accent); }
        .form-check-input { background-color: #0E1218; border-color: #38424F; }
        .form-check-input:checked { background-color: var(--accent); border-color: var(--accent); }
        .form-check-input:focus { box-shadow: 0 0 0 4px rgba(255, 59, 78, .16); border-color: var(--accent); }
        .form-check-label { color: #C7CFDA; font-size: .9rem; }
        .btn-check:checked + .btn-outline-sanglien { background: var(--accent-soft); color: #fff; border-color: var(--accent); }

        /* ---------- Alertes ---------- */
        .alert { border-radius: 14px; border-width: 1px; font-size: .92rem; }
        .alert-success { background: rgba(53, 208, 127, .10); border-color: rgba(53, 208, 127, .3); color: #A8F0C6; }
        .alert-danger { background: rgba(255, 59, 78, .10); border-color: rgba(255, 59, 78, .32); color: #FFB6BD; }
        .alert-warning { background: rgba(255, 194, 75, .10); border-color: rgba(255, 194, 75, .32); color: #FFDA9A; }
        .alert-light { background: #12161D; border-color: var(--line); color: #C2CBD6; }
        .alert-light strong, .alert-light a { color: #fff; }

        /* ---------- Tableaux ---------- */
        .table { --bs-table-bg: transparent; --bs-table-color: #D6DEE9; --bs-table-border-color: #1E252E; }
        .table thead th {
            color: var(--muted); font-size: .72rem; text-transform: uppercase;
            letter-spacing: .07em; font-weight: 700; border-bottom-color: #28313C;
        }
        .table tbody tr:hover { background: rgba(255, 255, 255, .02); }
        .table a { color: var(--accent-2); }

        /* ---------- Divers ---------- */
        .lien-muet { color: var(--muted); text-decoration: none; }
        .lien-muet:hover { color: #fff; }
        .h6.text-uppercase { font-size: .72rem !important; letter-spacing: .12em; color: var(--muted) !important; font-weight: 700; }
        .separateur { border-top: 1px solid var(--line-soft); }
        .pagination { --bs-pagination-bg: #11151B; --bs-pagination-border-color: var(--line); --bs-pagination-color: var(--muted); --bs-pagination-hover-bg: #1A212B; --bs-pagination-hover-color: #fff; --bs-pagination-active-bg: var(--accent); --bs-pagination-active-border-color: var(--accent); }
        footer { border-top: 1px solid var(--line-soft); margin-top: 3rem; color: #6E7A89; font-size: .82rem; }
        ::selection { background: rgba(255, 59, 78, .35); color: #fff; }

        @media (max-width: 575.98px) {
            .app-nav .btn { padding: .32rem .6rem; font-size: .78rem; }
            .brand { font-size: 1.02rem; }
            .hero { padding: 2rem 1.25rem; border-radius: 20px; }
            .groupe-sanguin { font-size: 2.1rem; }
        }
    </style>
</head>
<body>

@php
    $utilisateur = auth()->user();
    $donneur = $utilisateur?->donneur;
    $enAttente = 0;

    if ($donneur) {
        $enAttente = \App\Models\Demande::pourDonneur($donneur)
            ->ouvertes()
            ->whereDoesntHave('reponses', fn ($q) => $q->where('donneur_id', $donneur->id))
            ->count();
    }

    $pageActive = request()->routeIs('publications') || request()->routeIs('publications.montrer') ? 'publications' : '';
@endphp

<header class="app-nav">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between gap-3 pt-3">
            <a class="brand" href="{{ route('publications') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 2.4c3.6 3.4 6.6 6.4 6.6 10.2A6.6 6.6 0 0 1 12 19.2a6.6 6.6 0 0 1-6.6-6.6C5.4 8.8 8.4 5.8 12 2.4Z" fill="url(#g)"/>
                    <defs>
                        <linearGradient id="g" x1="5" y1="3" x2="19" y2="19" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#FF7A86"/><stop offset="1" stop-color="#E5263A"/>
                        </linearGradient>
                    </defs>
                </svg>
                Sang<span>Lien</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a class="btn btn-sm btn-ghost" href="{{ route('espace') }}">Mon espace</a>
                    <form method="POST" action="{{ route('deconnexion') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-ghost">Déconnexion</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-ghost" href="{{ route('connexion') }}">Se connecter</a>
                    <a class="btn btn-sm btn-accent" href="{{ route('inscription') }}">Devenir donneur</a>
                @endauth
            </div>
        </div>

        <nav class="nav-links mt-2">
            <a href="{{ route('publications') }}" class="{{ $pageActive === 'publications' ? 'actif' : '' }}">Annonces</a>

            @auth
                @if ($utilisateur->estStructure() || $utilisateur->estAdmin() || $utilisateur->role === 'operateur')
                    <a href="{{ route('publications.creer') }}" class="{{ request()->routeIs('publications.creer') ? 'actif' : '' }}">Publier</a>
                @endif
                @if ($donneur)
                    <a href="{{ route('donneur.demandes') }}" class="{{ request()->routeIs('donneur.demandes') ? 'actif' : '' }}">
                        Mes demandes
                        @if ($enAttente > 0)
                            <span class="badge badge-urgent ms-1">{{ $enAttente }}</span>
                        @endif
                    </a>
                @endif
                @if ($utilisateur->estAdmin())
                    <a href="{{ route('admin.structures') }}" class="{{ request()->routeIs('admin.structures') ? 'actif' : '' }}">Structures</a>
                @endif
            @endauth
        </nav>
    </div>
</header>

<main class="container py-4">
    @if (session('succes'))
        <div class="alert alert-success">{{ session('succes') }}</div>
    @endif

    @if (session('erreur'))
        <div class="alert alert-warning">{{ session('erreur') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Le formulaire contient {{ $errors->count() }} erreur(s) :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenu')
</main>

<footer class="container py-4">
    <div class="d-flex flex-wrap justify-content-between gap-2">
        <span>SangLien — mise en relation entre structures de santé et donneurs de sang.</span>
        <span>Aucun prélèvement n'est organisé sur cette plateforme.</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
