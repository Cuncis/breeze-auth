@extends('layouts.guest')
@section('title', 'Confirm Password')

@section('content')

    <div style="margin-bottom: 2rem;">
        <div
            style="width: 48px; height: 48px; background: var(--ink); display: flex; align-items: center; justify-content: center; margin-bottom: 1.5rem;">
            <svg width="22" height="22" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
            </svg>
        </div>
        <h1 class="serif" style="font-size: 2rem; font-weight: 400; letter-spacing: -0.02em; margin-bottom: 0.75rem;">
            Confirm your password
        </h1>
        <p style="color: var(--muted); font-size: 0.875rem; line-height: 1.6;">
            This is a protected area. Please confirm your password before continuing.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}"
        style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf

        <div>
            <label for="password" class="field-label">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" autofocus
                class="field-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="Enter your password">
            @error('password')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-primary">
            Confirm
        </button>
    </form>

@endsection