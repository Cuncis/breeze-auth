@extends('layouts.guest')
@section('title', 'Create Account')

@section('content')

    <div style="margin-bottom: 2.5rem;">
        <h1 class="serif" style="font-size: 2rem; font-weight: 400; letter-spacing: -0.02em; margin-bottom: 0.5rem;">
            Create account
        </h1>
        <p style="color: var(--muted); font-size: 0.875rem;">
            Already have an account?
            <a href="{{ route('login') }}" class="link">Sign in</a>
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf

        {{-- Name --}}
        <div>
            <label for="name" class="field-label">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                class="field-input {{ $errors->has('name') ? 'error' : '' }}" placeholder="Jane Smith">
            @error('name')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                class="field-input {{ $errors->has('email') ? 'error' : '' }}" placeholder="you@example.com">
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="field-label">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="field-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="At least 8 characters">
            @error('password')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="field-label">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password" class="field-input {{ $errors->has('password_confirmation') ? 'error' : '' }}"
                placeholder="Repeat password">
            @error('password_confirmation')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-primary" style="margin-top: 0.5rem;">
            Create account
        </button>

        <p style="text-align: center; font-size: 0.75rem; color: var(--muted); line-height: 1.5;">
            By registering, you agree to our
            <a href="#" class="link" style="font-size: 0.75rem;">Terms of Service</a>
            and
            <a href="#" class="link" style="font-size: 0.75rem;">Privacy Policy</a>.
        </p>
    </form>

@endsection