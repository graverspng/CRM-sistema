<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Muita CRM' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,600;700&display=swap">
    <style>
        :root {
            --ink: #0d1f1a;
            --muted: #4b5f58;
            --accent: #e09f3e;
            --accent-strong: #bb6b0a;
            --accent-cool: #2d6a4f;
            --surface: #fff8eb;
            --surface-2: #f3efe4;
            --outline: #d9cbb2;
            --shadow: rgba(12, 20, 16, 0.15);
            --danger: #b42318;
            --success: #2f7d4e;
            --warning: #a16207;
            --font-sans: 'Space Grotesk', 'Segoe UI', sans-serif;
            --font-serif: 'Fraunces', 'Times New Roman', serif;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: var(--font-sans);
            color: var(--ink);
            background: linear-gradient(120deg, #f7f0e3 0%, #e8f0ea 50%, #fdf6ea 100%);
            min-height: 100vh;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 10% 10%, rgba(224, 159, 62, 0.18), transparent 40%),
                radial-gradient(circle at 85% 15%, rgba(45, 106, 79, 0.18), transparent 45%),
                radial-gradient(circle at 30% 80%, rgba(12, 20, 16, 0.08), transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        a { color: var(--accent-strong); text-decoration: none; }
        a:hover { color: var(--accent); }

        header {
            padding: 1.5rem 4vw 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            background: linear-gradient(140deg, var(--accent-strong), var(--accent));
            box-shadow: 0 12px 30px rgba(224, 159, 62, 0.3);
        }

        .brand-title {
            font-family: var(--font-serif);
            font-size: 1.35rem;
            letter-spacing: 0.5px;
        }

        nav {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        nav a {
            padding: 0.4rem 0.7rem;
            border-radius: 999px;
            background: rgba(255, 248, 235, 0.7);
            border: 1px solid transparent;
            font-weight: 500;
        }

        nav a.active,
        nav a:hover {
            border-color: var(--outline);
            background: var(--surface);
        }

        main {
            padding: 0 4vw 4rem;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--outline);
            border-radius: 18px;
            padding: 1.25rem 1.4rem;
            box-shadow: 0 18px 40px var(--shadow);
            animation: rise 0.6s ease forwards;
        }

        .grid {
            display: grid;
            gap: 1.2rem;
        }

        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            background: var(--surface-2);
            border: 1px solid var(--outline);
        }

        .tag.low { color: var(--success); }
        .tag.medium { color: var(--warning); }
        .tag.high { color: var(--danger); }

        .muted { color: var(--muted); }

        .hero-title {
            font-family: var(--font-serif);
            font-size: 2rem;
            margin: 0 0 0.35rem;
        }

        .stat {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            padding: 1rem;
            border-radius: 16px;
            background: rgba(255, 248, 235, 0.7);
            border: 1px solid var(--outline);
        }

        .stat strong {
            font-size: 1.4rem;
        }

        .toolbar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 0.8rem;
            align-items: end;
        }

        label { font-weight: 600; font-size: 0.85rem; }

        input, select, textarea {
            width: 100%;
            padding: 0.55rem 0.7rem;
            border-radius: 10px;
            border: 1px solid var(--outline);
            background: #fffdf8;
        }

        button {
            padding: 0.6rem 1rem;
            border: none;
            border-radius: 999px;
            background: var(--accent-strong);
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px rgba(224, 159, 62, 0.3);
        }

        button.secondary {
            background: #1f2937;
        }

        button.ghost {
            background: transparent;
            color: var(--accent-strong);
            border: 1px solid var(--outline);
        }

        .button-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 1rem;
            border-radius: 999px;
            background: var(--accent-strong);
            color: #fff;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .button-link.secondary {
            background: var(--accent-cool);
        }

        .button-link.ghost {
            background: transparent;
            color: var(--accent-strong);
            border-color: var(--outline);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        th, td {
            text-align: left;
            padding: 0.7rem 0.5rem;
            border-bottom: 1px solid var(--outline);
        }

        th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
        }

        .pagination {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding-top: 1rem;
        }

        .pagination li {
            list-style: none;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.8rem;
            border-radius: 999px;
            border: 1px solid var(--outline);
            background: var(--surface);
            color: var(--ink);
            font-weight: 600;
        }

        .pagination .disabled span {
            color: var(--muted);
            border-color: transparent;
        }

        .flash {
            padding: 0.7rem 1rem;
            border-radius: 12px;
            background: rgba(47, 125, 78, 0.1);
            border: 1px solid rgba(47, 125, 78, 0.3);
            color: var(--success);
            margin-bottom: 1rem;
        }

        .error {
            padding: 0.7rem 1rem;
            border-radius: 12px;
            background: rgba(180, 35, 24, 0.1);
            border: 1px solid rgba(180, 35, 24, 0.3);
            color: var(--danger);
            margin-bottom: 1rem;
        }

        .list {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .bar {
            height: 8px;
            border-radius: 999px;
            background: rgba(13, 31, 26, 0.08);
            overflow: hidden;
        }

        .bar > span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, var(--accent-strong), var(--accent));
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 960px) {
            header { flex-direction: column; align-items: flex-start; }
            .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-2 { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .grid-4, .grid-3 { grid-template-columns: 1fr; }
            nav { width: 100%; }
        }
    </style>
</head>
<body>
@php($showNav = $showNav ?? true)
    <header>
        <div class="brand">
            <div class="brand-mark"></div>
            <div>
                <div class="brand-title">Muita CRM</div>
                <div class="muted">Robežkontroles vadības centrs</div>
            </div>
        </div>
        @if($showNav)
            <nav>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Panelis</a>
                <a href="{{ route('cases.index') }}" class="{{ request()->routeIs('cases.*') ? 'active' : '' }}">Lietu reģistrs</a>
                @can('manage-users')
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Lietotāji</a>
                @endcan
                @auth
                    <span class="muted">{{ auth()->user()->full_name }}</span>
                    <span class="tag">{{ auth()->user()->role }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="ghost">Iziet</button>
                    </form>
                @endauth
            </nav>
        @endif
    </header>
    <main>
        @if(session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
