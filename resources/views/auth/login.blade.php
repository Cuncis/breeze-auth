@extends('layouts.guest')
@section('title', 'Sign In')

@section('content')

    {{-- Heading --}}
    <div style="margin-bottom: 2.5rem;">
        <h1 class="serif" style="font-size: 2rem; font-weight: 400; letter-spacing: -0.02em; margin-bottom: 0.5rem;">
            Welcome back
        </h1>
        <p style="color: var(--muted); font-size: 0.875rem;">
            Don't have an account?
            <a href="{{ route('register') }}" class="link">Create one</a>
        </p>
    </div>

    {{-- Session status (e.g. after password reset) --}}
    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    {{-- Form --}}
    <form method="POST" action="{{ route('login') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                autocomplete="username" class="field-input {{ $errors->has('email') ? 'error' : '' }}"
                placeholder="you@example.com">
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.45rem;">
                <label for="password" class="field-label" style="margin-bottom: 0;">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}"
                        style="font-size: 0.75rem; color: var(--muted); text-decoration: none; letter-spacing: 0.03em;"
                        onmouseover="this.style.color='var(--ink)'" onmouseout="this.style.color='var(--muted)'">
                        Forgot password?
                    </a>
                @endif
            </div>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                class="field-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="••••••••">
            @error('password')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Remember me --}}
        <label style="display: flex; align-items: center; gap: 0.6rem; cursor: pointer;">
            <input type="checkbox" name="remember"
                style="width: 15px; height: 15px; accent-color: var(--ink); cursor: pointer;" {{ old('remember') ? 'checked' : '' }}>
            <span style="font-size: 0.83rem; color: var(--muted);">Keep me signed in</span>
        </label>

        {{-- Submit --}}
        <button type="submit" class="btn-primary" style="margin-top: 0.5rem;">
            Sign in
        </button>

    </form>

@endsection