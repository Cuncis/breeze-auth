@extends('layouts.app')
@section('title', 'Home')

@section('content')

<style>
    .hero {
        background: var(--ink);
        min-height: calc(100vh - 64px);
        display: flex;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    .hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
        background-size: 50px 50px;
    }
    .hero-glow {
        position: absolute;
        width: 600px;
        height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(200,169,110,0.15) 0%, transparent 70%);
        top: 50%;
        right: -100px;
        transform: translateY(-50%);
    }
    .hero-content {
        max-width: 1100px;
        margin: 0 auto;
        padding: 4rem 2rem;
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
        width: 100%;
    }
    @media (max-width: 768px) {
        .hero-content { grid-template-columns: 1fr; }
    }
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid rgba(200,169,110,0.4);
        padding: 0.35rem 0.85rem;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.15em;
        text-transform: uppercase;
        color: var(--accent);
        margin-bottom: 1.5rem;
    }
    .badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--accent);
        animation: pulse 2s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.3; }
    }
    .auth-card {
        background: rgba(255,255,255,0.04);
        border: 1.5px solid rgba(255,255,255,0.1);
        padding: 2rem;
        backdrop-filter: blur(10px);
    }
    .auth-route-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.85rem 1rem;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        font-size: 0.83rem;
    }
    .auth-route-item:last-child { border-bottom: none; }
    .route-method {
        font-family: monospace;
        font-size: 0.7rem;
        padding: 0.2rem 0.5rem;
        font-weight: 700;
        letter-spacing: 0.05em;
    }
    .method-get { background: rgba(39,174,96,0.2); color: #6fcf97; }
    .method-post { background: rgba(200,169,110,0.2); color: var(--accent); }
</style>

<div class="hero">
    <div class="hero-grid"></div>
    <div class="hero-glow"></div>

    <div class="hero-content">

        {{-- Left: copy --}}
        <div>
            <div class="badge">
                <span class="badge-dot"></span>
                Laravel Breeze — Full Auth
            </div>

            <h1 style="font-family: 'DM Serif Display', serif; font-size: clamp(2.5rem, 5vw, 4rem); color: white; letter-spacing: -0.03em; line-height: 1.1; margin-bottom: 1.5rem;">
                Complete auth.<br>
                <span style="color: var(--accent);">Zero compromise.</span>
            </h1>

            <p style="color: rgba(255,255,255,0.5); font-size: 1rem; line-height: 1.8; max-width: 440px; margin-bottom: 2.5rem;">
                Every Breeze authentication feature — login, register, password reset, email verification, profile management — fully wired and styled.
            </p>

            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <a href="{{ route('register') }}"
                   style="background: white; color: var(--ink); font-size: 0.8rem; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; padding: 0.9rem 2rem; text-decoration: none; transition: background 0.2s, transform 0.15s; display: inline-block;"
                   onmouseover="this.style.background='var(--paper)'; this.style.transform='translateY(-2px)';"
                   onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">
                    Get started
                </a>
                <a href="{{ route('login') }}"
                   style="border: 1.5px solid rgba(255,255,255,0.2); color: rgba(255,255,255,0.7); font-size: 0.8rem; font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; padding: 0.9rem 1.75rem; text-decoration: none; transition: all 0.2s; display: inline-block;"
                   onmouseover="this.style.borderColor='rgba(255,255,255,0.5)'; this.style.color='white';"
                   onmouseout="this.style.borderColor='rgba(255,255,255,0.2)'; this.style.color='rgba(255,255,255,0.7)';">
                    Sign in
                </a>
            </div>
        </div>

        {{-- Right: routes card --}}
        <div class="auth-card">
            <p style="font-size: 0.7rem; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; color: rgba(255,255,255,0.3); margin-bottom: 1rem;">
                All auth routes
            </p>
            @foreach ([
                ['GET',  '/login',                  'Login page'],
                ['POST', '/login',                  'Authenticate'],
                ['GET',  '/register',               'Register page'],
                ['POST', '/register',               'Create account'],
                ['POST', '/logout',                 'Sign out'],
                ['GET',  '/forgot-password',        'Forgot password'],
                ['POST', '/forgot-password',        'Send reset link'],
                ['GET',  '/reset-password/{token}', 'Reset form'],
                ['POST', '/reset-password',         'Apply reset'],
                ['GET',  '/verify-email',            'Verification notice'],
                ['GET',  '/verify-email/{id}/{hash}','Verify email'],
                ['POST', '/email/verification-notification', 'Resend email'],
                ['GET',  '/confirm-password',       'Confirm page'],
                ['POST', '/confirm-password',       'Confirm'],
                ['GET',  '/profile',                'Profile edit'],
                ['PATCH','/profile',                'Update profile'],
                ['PUT',  '/password',               'Update password'],
                ['DELETE','/profile',               'Delete account'],
            ] as [$method, $path, $desc])
                <div class="auth-route-item">
                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                        <span class="route-method {{ in_array($method, ['GET']) ? 'method-get' : 'method-post' }}">
                            {{ $method }}
                        </span>
                        <span style="font-family: monospace; font-size: 0.78rem; color: rgba(255,255,255,0.6);">
                            {{ $path }}
                        </span>
                    </div>
                    <span style="font-size: 0.75rem; color: rgba(255,255,255,0.25);">{{ $desc }}</span>
                </div>
            @endforeach
        </div>

    </div>
</div>

@endsection