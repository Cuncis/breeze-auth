<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Breeze') }} — @yield('title')</title>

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

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html,
        body {
            height: 100%;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 100vh;
        }

        @media (max-width: 768px) {
            body {
                grid-template-columns: 1fr;
            }

            .auth-panel {
                display: none;
            }
        }

        .serif {
            font-family: 'DM Serif Display', serif;
        }

        /* Left decorative panel */
        .auth-panel {
            background: var(--ink);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            overflow: hidden;
        }

        .auth-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 30% 80%, rgba(200, 169, 110, 0.25) 0%, transparent 60%);
        }

        .auth-panel-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .auth-panel-quote {
            position: relative;
            z-index: 1;
        }

        .auth-panel-footer {
            position: relative;
            z-index: 1;
        }

        /* Right form area */
        .auth-form-area {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3rem 2rem;
            background: white;
        }

        .auth-form-inner {
            width: 100%;
            max-width: 380px;
        }

        /* Inputs */
        .field-input {
            width: 100%;
            border: 1.5px solid var(--border);
            background: var(--paper);
            padding: 0.8rem 1rem;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            color: var(--ink);
            transition: border-color 0.2s, background 0.2s;
            outline: none;
            -webkit-appearance: none;
            border-radius: 0;
        }

        .field-input:focus {
            border-color: var(--ink);
            background: white;
        }

        .field-input.error {
            border-color: #c0392b;
            background: #fdf8f8;
        }

        .field-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 0.45rem;
        }

        .field-error {
            color: #c0392b;
            font-size: 0.78rem;
            margin-top: 0.3rem;
            display: block;
        }

        .btn-primary {
            width: 100%;
            background: var(--ink);
            color: white;
            font-family: 'DM Sans', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            padding: 0.9rem 1.75rem;
            border: none;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            border-radius: 0;
        }

        .btn-primary:hover {
            background: #2a2830;
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .link {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }

        .link:hover {
            text-decoration: underline;
        }

        .alert-success {
            background: #f0faf0;
            border-left: 3px solid #27ae60;
            color: #1a6b3a;
            padding: 0.85rem 1rem;
            font-size: 0.83rem;
            margin-bottom: 1.5rem;
        }

        .alert-error {
            background: #fdf0f0;
            border-left: 3px solid #c0392b;
            color: #8b1a1a;
            padding: 0.85rem 1rem;
            font-size: 0.83rem;
            margin-bottom: 1.5rem;
        }

        /* Noise overlay */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 9999;
        }
    </style>
</head>

<body>

    {{-- LEFT PANEL --}}
    <div class="auth-panel">
        <div class="auth-panel-grid"></div>

        {{-- Logo --}}
        <div class="auth-panel-quote">
            <a href="{{ url('/') }}" style="text-decoration: none;">
                <span class="serif" style="font-size: 2rem; color: white; letter-spacing: -0.02em;">
                    Breeze<span style="color: var(--accent);">.</span>
                </span>
            </a>
        </div>

        {{-- Center quote --}}
        <div class="auth-panel-quote" style="margin-top: auto; margin-bottom: auto;">
            <p class="serif"
                style="font-size: 2.2rem; color: white; line-height: 1.3; font-style: italic; max-width: 340px;">
                "The simplest<br>things are often<br>the most elegant."
            </p>
            <div style="width: 40px; height: 2px; background: var(--accent); margin-top: 1.5rem;"></div>
        </div>

        {{-- Footer --}}
        <div class="auth-panel-footer" style="display: flex; justify-content: space-between; align-items: center;">
            <span
                style="font-size: 0.75rem; color: rgba(255,255,255,0.3); letter-spacing: 0.08em; text-transform: uppercase;">
                Laravel Breeze — Full Auth
            </span>
            <span style="font-size: 0.75rem; color: rgba(255,255,255,0.2);">{{ date('Y') }}</span>
        </div>
    </div>

    {{-- RIGHT FORM --}}
    <div class="auth-form-area">
        <div class="auth-form-inner">
            @yield('content')
        </div>
    </div>

</body>

</html>