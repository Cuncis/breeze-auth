<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Breeze') }} — @yield('title', 'Home')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root {
            --ink: #0f0e11;
            --paper: #faf8f4;
            --accent: #c8a96e;
            --muted: #8a8580;
            --border: #e4e0d8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
        }

        .serif {
            font-family: 'DM Serif Display', serif;
        }

        /* Noise texture overlay */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.035'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
        }

        /* Top nav */
        .nav-link {
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--muted);
            transition: color 0.2s;
            text-decoration: none;
        }

        .nav-link:hover {
            color: var(--ink);
        }

        /* Buttons */
        .btn-primary {
            background: var(--ink);
            color: var(--paper);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.75rem 1.75rem;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: inline-block;
            text-decoration: none;
        }

        .btn-primary:hover {
            background: #2a2830;
            transform: translateY(-1px);
        }

        .btn-ghost {
            background: transparent;
            color: var(--ink);
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.7rem 1.5rem;
            border: 1.5px solid var(--border);
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s;
            display: inline-block;
            text-decoration: none;
        }

        .btn-ghost:hover {
            border-color: var(--ink);
            color: var(--ink);
        }

        .btn-danger {
            background: #c0392b;
            color: white;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.7rem 1.5rem;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
            display: inline-block;
        }

        .btn-danger:hover {
            background: #a93226;
        }

        /* Inputs */
        .field-input {
            width: 100%;
            border: 1.5px solid var(--border);
            background: white;
            padding: 0.8rem 1rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--ink);
            transition: border-color 0.2s;
            outline: none;
            -webkit-appearance: none;
        }

        .field-input:focus {
            border-color: var(--ink);
        }

        .field-input.error {
            border-color: #c0392b;
            background: #fdf8f8;
        }

        .field-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 0.5rem;
        }

        /* Error text */
        .field-error {
            color: #c0392b;
            font-size: 0.78rem;
            margin-top: 0.3rem;
        }

        /* Alert banners */
        .alert-success {
            background: #f0faf0;
            border-left: 3px solid #27ae60;
            color: #1a6b3a;
            padding: 0.85rem 1.2rem;
            font-size: 0.85rem;
        }

        .alert-error {
            background: #fdf0f0;
            border-left: 3px solid #c0392b;
            color: #8b1a1a;
            padding: 0.85rem 1.2rem;
            font-size: 0.85rem;
        }

        /* Card */
        .card {
            background: white;
            border: 1.5px solid var(--border);
            padding: 2rem;
        }

        /* Divider with text */
        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: var(--muted);
            font-size: 0.75rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
    </style>
</head>

<body>

    {{-- HEADER --}}
    <header style="border-bottom: 1.5px solid var(--border); background: white;">
        <div
            style="max-width: 1100px; margin: 0 auto; padding: 0 1.5rem; height: 64px; display: flex; align-items: center; justify-content: space-between;">

            {{-- Logo --}}
            <a href="{{ url('/') }}" style="text-decoration: none;">
                <span class="serif" style="font-size: 1.5rem; color: var(--ink); letter-spacing: -0.02em;">
                    Breeze<span style="color: var(--accent);">.</span>
                </span>
            </a>

            {{-- Nav --}}
            <nav style="display: flex; align-items: center; gap: 2rem;">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="nav-link">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-ghost" style="padding: 0.5rem 1.2rem;">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Sign in</a>
                    <a href="{{ route('register') }}" class="btn-primary" style="padding: 0.55rem 1.4rem;">Register</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- MAIN --}}
    <main>
        @yield('content')
    </main>

</body>

</html>