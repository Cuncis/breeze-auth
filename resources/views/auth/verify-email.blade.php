@extends('layouts.guest')
@section('title', 'Verify Email')

@section('content')

    <div style="margin-bottom: 2rem;">
        <h1 class="serif" style="font-size: 2rem; font-weight: 400; letter-spacing: -0.02em; margin-bottom: 0.75rem;">
            Verify your email
        </h1>
        <p style="color: var(--muted); font-size: 0.875rem; line-height: 1.7;">
            Thanks for signing up! Before getting started, please verify your email address
            by clicking the link we just sent you. Check your spam folder if you don't see it.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert-success">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div style="display: flex; flex-direction: column; gap: 1rem; margin-top: 1.5rem;">

        {{-- Resend --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary">
                Resend verification email
            </button>
        </form>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                style="width: 100%; background: transparent; border: 1.5px solid var(--border); font-family: 'DM Sans', sans-serif; font-size: 0.8rem; font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; padding: 0.85rem; cursor: pointer; color: var(--muted); transition: color 0.2s, border-color 0.2s;"
                onmouseover="this.style.color='var(--ink)'; this.style.borderColor='var(--ink)';"
                onmouseout="this.style.color='var(--muted)'; this.style.borderColor='var(--border)';">
                Log out
            </button>
        </form>
    </div>

@endsection