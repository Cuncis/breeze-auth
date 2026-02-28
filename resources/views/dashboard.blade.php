@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')

<style>
    .dash-hero {
        background: var(--ink);
        color: white;
        padding: 4rem 2rem;
        position: relative;
        overflow: hidden;
    }
    .dash-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at 80% 50%, rgba(200,169,110,0.2) 0%, transparent 60%);
    }
    .dash-hero-grid {
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
        background-size: 40px 40px;
    }
    .dash-hero-content {
        max-width: 1100px;
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }
    .dash-body {
        max-width: 1100px;
        margin: 0 auto;
        padding: 3rem 2rem;
    }
    .stat-card {
        background: white;
        border: 1.5px solid var(--border);
        padding: 1.75rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .stat-label {
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--muted);
    }
    .stat-value {
        font-family: 'DM Serif Display', serif;
        font-size: 2rem;
        color: var(--ink);
        letter-spacing: -0.02em;
    }
    .feature-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.5rem;
        background: white;
        border: 1.5px solid var(--border);
        transition: border-color 0.2s;
    }
    .feature-item:hover { border-color: var(--ink); }
    .feature-icon {
        width: 40px;
        height: 40px;
        background: var(--paper);
        border: 1.5px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.1rem;
    }
</style>

{{-- Hero --}}
<div class="dash-hero">
    <div class="dash-hero-grid"></div>
    <div class="dash-hero-content">
        <p style="font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase; color: var(--accent); margin-bottom: 1rem; font-weight: 600;">
            Dashboard
        </p>
        <h1 style="font-family: 'DM Serif Display', serif; font-size: clamp(2rem, 4vw, 3rem); font-weight: 400; letter-spacing: -0.02em; margin-bottom: 0.75rem; line-height: 1.2;">
            Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }},<br>
            {{ auth()->user()->name }}.
        </h1>
        <p style="color: rgba(255,255,255,0.5); font-size: 0.9rem;">
            You're signed in and everything is working. Here's your overview.
        </p>
    </div>
</div>

<div class="dash-body">

    {{-- Stats row --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1px; background: var(--border); border: 1.5px solid var(--border); margin-bottom: 3rem;">
        <div class="stat-card">
            <span class="stat-label">Account age</span>
            @php $ageDiff = now()->diff(auth()->user()->created_at); @endphp
            <span class="stat-value">{{ $ageDiff->days }}<span style="font-size: 1rem;">d</span> {{ $ageDiff->h }}<span style="font-size: 1rem;">h</span></span>
            <span style="font-size: 0.8rem; color: var(--muted);">days registered</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Email status</span>
            <span class="stat-value" style="font-size: 1.3rem; margin-top: 0.25rem;">
                @if (auth()->user()->hasVerifiedEmail())
                    <span style="color: #27ae60;">Verified</span>
                @else
                    <span style="color: #c0392b;">Unverified</span>
                @endif
            </span>
            <span style="font-size: 0.8rem; color: var(--muted);">{{ auth()->user()->email }}</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Last updated</span>
            <span class="stat-value" style="font-size: 1.3rem; margin-top: 0.25rem;">
                {{ auth()->user()->updated_at->diffForHumans() }}
            </span>
            <span style="font-size: 0.8rem; color: var(--muted);">profile modified</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Session</span>
            <span class="stat-value" style="font-size: 1.3rem; margin-top: 0.25rem; color: #27ae60;">
                Active
            </span>
            <span style="font-size: 0.8rem; color: var(--muted);">authenticated</span>
        </div>
    </div>

    {{-- Two column --}}
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">

        {{-- Auth features --}}
        <div>
            <h2 style="font-family: 'DM Serif Display', serif; font-size: 1.4rem; margin-bottom: 1.25rem; letter-spacing: -0.01em;">
                Auth features included
            </h2>
            <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                @foreach ([
                    ['✅', 'User Registration', 'Email + password signup with validation'],
                    ['✅', 'User Login', 'Remember me + session management'],
                    ['✅', 'Password Reset', 'Email-based reset link flow'],
                    ['✅', 'Email Verification', 'Verify before accessing protected routes'],
                    ['✅', 'Confirm Password', 'Re-authenticate for sensitive actions'],
                    ['✅', 'Profile Management', 'Update name, email, password'],
                    ['✅', 'Account Deletion', 'Permanent with password confirmation'],
                    ['✅', 'Route Middleware', 'auth, guest, verified protection'],
                ] as [$icon, $title, $desc])
                    <div class="feature-item">
                        <div class="feature-icon">{{ $icon }}</div>
                        <div>
                            <p style="font-weight: 600; font-size: 0.875rem; margin-bottom: 0.2rem;">{{ $title }}</p>
                            <p style="font-size: 0.8rem; color: var(--muted);">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Quick actions --}}
        <div>
            <h2 style="font-family: 'DM Serif Display', serif; font-size: 1.4rem; margin-bottom: 1.25rem; letter-spacing: -0.01em;">
                Quick actions
            </h2>

            <div style="display: flex; flex-direction: column; gap: 1rem;">

                <a href="{{ route('profile.edit') }}"
                   style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; background: white; border: 1.5px solid var(--border); text-decoration: none; color: var(--ink); transition: border-color 0.2s;"
                   onmouseover="this.style.borderColor='var(--ink)'"
                   onmouseout="this.style.borderColor='var(--border)'">
                    <div>
                        <p style="font-weight: 600; font-size: 0.875rem;">Edit Profile</p>
                        <p style="font-size: 0.8rem; color: var(--muted); margin-top: 0.15rem;">Update your name, email, or password</p>
                    </div>
                    <span style="color: var(--muted); font-size: 1.2rem;">→</span>
                </a>

                @if (! auth()->user()->hasVerifiedEmail())
                    <a href="{{ route('verification.notice') }}"
                       style="display: flex; align-items: center; justify-content: space-between; padding: 1.25rem 1.5rem; background: #fdf8ef; border: 1.5px solid #e8d5b0; text-decoration: none; color: var(--ink); transition: border-color 0.2s;"
                       onmouseover="this.style.borderColor='var(--accent)'"
                       onmouseout="this.style.borderColor='#e8d5b0'">
                        <div>
                            <p style="font-weight: 600; font-size: 0.875rem; color: #7a5a1e;">⚠ Verify Your Email</p>
                            <p style="font-size: 0.8rem; color: #a07840; margin-top: 0.15rem;">Some features require email verification</p>
                        </div>
                        <span style="color: var(--accent); font-size: 1.2rem;">→</span>
                    </a>
                @endif

                <div style="background: var(--paper); border: 1.5px solid var(--border); padding: 1.25rem 1.5rem;">
                    <p style="font-size: 0.72rem; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; color: var(--muted); margin-bottom: 0.75rem;">
                        Your account
                    </p>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; font-size: 0.83rem;">
                        <span style="color: var(--muted);">Name</span>
                        <span style="font-weight: 500;">{{ auth()->user()->name }}</span>
                        <span style="color: var(--muted);">Email</span>
                        <span style="font-weight: 500; word-break: break-all;">{{ auth()->user()->email }}</span>
                        <span style="color: var(--muted);">User ID</span>
                        <span style="font-weight: 500; font-family: monospace;">#{{ auth()->user()->id }}</span>
                        <span style="color: var(--muted);">Joined</span>
                        <span style="font-weight: 500;">{{ auth()->user()->created_at->format('M j, Y') }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            style="width: 100%; background: transparent; border: 1.5px solid var(--border); font-family: 'DM Sans', sans-serif; font-size: 0.8rem; font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; padding: 0.85rem; cursor: pointer; color: var(--muted); transition: all 0.2s;"
                            onmouseover="this.style.borderColor='var(--ink)'; this.style.color='var(--ink)';"
                            onmouseout="this.style.borderColor='var(--border)'; this.style.color='var(--muted)';">
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection