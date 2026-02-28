@extends('layouts.guest')
@section('title', 'Forgot Password')

@section('content')

    <div style="margin-bottom: 2rem;">
        <a href="{{ route('login') }}"
            style="font-size: 0.75rem; color: var(--muted); text-decoration: none; letter-spacing: 0.08em; text-transform: uppercase; display: inline-flex; align-items: center; gap: 0.4rem; margin-bottom: 1.5rem;">
            ← Back to sign in
        </a>
        <h1 class="serif" style="font-size: 2rem; font-weight: 400; letter-spacing: -0.02em; margin-bottom: 0.75rem;">
            Forgot password?
        </h1>
        <p style="color: var(--muted); font-size: 0.875rem; line-height: 1.6;">
            Enter your registered email and we'll send you a link to reset your password.
        </p>
    </div>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf

        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                class="field-input {{ $errors->has('email') ? 'error' : '' }}" placeholder="you@example.com">
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-primary">
            Send reset link
        </button>
    </form>

@endsection