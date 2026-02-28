@extends('layouts.guest')
@section('title', 'Reset Password')

@section('content')

    <div style="margin-bottom: 2.5rem;">
        <h1 class="serif" style="font-size: 2rem; font-weight: 400; letter-spacing: -0.02em; margin-bottom: 0.5rem;">
            Set new password
        </h1>
        <p style="color: var(--muted); font-size: 0.875rem;">
            Choose a strong password you haven't used before.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" style="display: flex; flex-direction: column; gap: 1.25rem;">
        @csrf

        {{-- Token (hidden) --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Email --}}
        <div>
            <label for="email" class="field-label">Email address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus
                autocomplete="username" class="field-input {{ $errors->has('email') ? 'error' : '' }}">
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- New password --}}
        <div>
            <label for="password" class="field-label">New password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="field-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="At least 8 characters">
            @error('password')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- Confirm --}}
        <div>
            <label for="password_confirmation" class="field-label">Confirm new password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password" class="field-input" placeholder="Repeat new password">
            @error('password_confirmation')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn-primary">
            Reset password
        </button>
    </form>

@endsection