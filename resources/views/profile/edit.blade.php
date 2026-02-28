@extends('layouts.app')
@section('title', 'Profile')

@section('content')

<style>
    .profile-wrap {
        max-width: 720px;
        margin: 0 auto;
        padding: 3rem 2rem;
    }
    .section-card {
        background: white;
        border: 1.5px solid var(--border);
        margin-bottom: 1.5rem;
    }
    .section-header {
        padding: 1.5rem 2rem;
        border-bottom: 1.5px solid var(--border);
    }
    .section-body { padding: 2rem; }
    .section-title {
        font-family: 'DM Serif Display', serif;
        font-size: 1.2rem;
        letter-spacing: -0.01em;
        margin-bottom: 0.25rem;
    }
    .section-desc { font-size: 0.83rem; color: var(--muted); }
    .form-row { display: flex; flex-direction: column; gap: 1.25rem; }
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
    }
    .field-input:focus { border-color: var(--ink); background: white; }
    .field-input.error { border-color: #c0392b; }
    .field-label {
        display: block;
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: 0.45rem;
    }
    .field-error { color: #c0392b; font-size: 0.78rem; margin-top: 0.3rem; display: block; }
    .btn-save {
        background: var(--ink);
        color: white;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        padding: 0.75rem 1.75rem;
        border: none;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-save:hover { background: #2a2830; }
    .alert-success {
        background: #f0faf0;
        border-left: 3px solid #27ae60;
        color: #1a6b3a;
        padding: 0.75rem 1rem;
        font-size: 0.83rem;
        margin-top: 1rem;
        display: inline-block;
    }
</style>

<div class="profile-wrap">

    <div style="margin-bottom: 2.5rem;">
        <a href="{{ route('dashboard') }}" style="font-size: 0.75rem; color: var(--muted); text-decoration: none; letter-spacing: 0.08em; text-transform: uppercase;">← Dashboard</a>
        <h1 style="font-family: 'DM Serif Display', serif; font-size: 2.2rem; margin-top: 1rem; letter-spacing: -0.02em;">Profile Settings</h1>
    </div>

    {{-- ===== 1. PROFILE INFORMATION ===== --}}
    <div class="section-card">
        <div class="section-header">
            <p class="section-title">Profile Information</p>
            <p class="section-desc">Update your name and email address.</p>
        </div>
        <div class="section-body">
            <form method="POST" action="{{ route('profile.update') }}" class="form-row">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="field-label">Full name</label>
                    <input id="name" type="text" name="name"
                           value="{{ old('name', $user->name) }}"
                           required autocomplete="name"
                           class="field-input {{ $errors->updateProfileInformation->has('name') ? 'error' : '' }}">
                    @if ($errors->updateProfileInformation->has('name'))
                        <span class="field-error">{{ $errors->updateProfileInformation->first('name') }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email" class="field-label">Email address</label>
                    <input id="email" type="email" name="email"
                           value="{{ old('email', $user->email) }}"
                           required autocomplete="username"
                           class="field-input {{ $errors->updateProfileInformation->has('email') ? 'error' : '' }}">
                    @if ($errors->updateProfileInformation->has('email'))
                        <span class="field-error">{{ $errors->updateProfileInformation->first('email') }}</span>
                    @endif

                    {{-- Email unverified warning --}}
                    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                        <div style="margin-top: 0.75rem; padding: 0.75rem 1rem; background: #fdf8ef; border: 1.5px solid #e8d5b0; font-size: 0.82rem; color: #7a5a1e;">
                            ⚠ Your email is unverified.
                            <form method="POST" action="{{ route('verification.send') }}" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: none; border: none; color: var(--accent); font-weight: 600; cursor: pointer; text-decoration: underline; font-size: 0.82rem; padding: 0;">
                                    Resend verification email
                                </button>
                            </form>
                            @if (session('status') === 'verification-link-sent')
                                <span style="color: #27ae60; margin-left: 0.5rem;">Sent!</span>
                            @endif
                        </div>
                    @endif
                </div>

                <div style="display: flex; align-items: center; gap: 1rem;">
                    <button type="submit" class="btn-save">Save changes</button>
                    @if (session('status') === 'profile-updated')
                        <span class="alert-success">Saved.</span>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ===== 2. UPDATE PASSWORD ===== --}}
    <div class="section-card">
        <div class="section-header">
            <p class="section-title">Update Password</p>
            <p class="section-desc">Use a long, random password to stay secure.</p>
        </div>
        <div class="section-body">
            <form method="POST" action="{{ route('password.update') }}" class="form-row">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="field-label">Current password</label>
                    <input id="current_password" type="password" name="current_password"
                           autocomplete="current-password"
                           class="field-input {{ $errors->updatePassword->has('current_password') ? 'error' : '' }}"
                           placeholder="••••••••">
                    @if ($errors->updatePassword->has('current_password'))
                        <span class="field-error">{{ $errors->updatePassword->first('current_password') }}</span>
                    @endif
                </div>

                <div>
                    <label for="password" class="field-label">New password</label>
                    <input id="password" type="password" name="password"
                           autocomplete="new-password"
                           class="field-input {{ $errors->updatePassword->has('password') ? 'error' : '' }}"
                           placeholder="At least 8 characters">
                    @if ($errors->updatePassword->has('password'))
                        <span class="field-error">{{ $errors->updatePassword->first('password') }}</span>
                    @endif
                </div>

                <div>
                    <label for="password_confirmation" class="field-label">Confirm new password</label>
                    <input id="password_confirmation" type="password"
                           name="password_confirmation"
                           autocomplete="new-password"
                           class="field-input"
                           placeholder="Repeat new password">
                    @if ($errors->updatePassword->has('password_confirmation'))
                        <span class="field-error">{{ $errors->updatePassword->first('password_confirmation') }}</span>
                    @endif
                </div>

                <div style="display: flex; align-items: center; gap: 1rem;">
                    <button type="submit" class="btn-save">Update password</button>
                    @if (session('status') === 'password-updated')
                        <span class="alert-success">Updated.</span>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- ===== 3. DELETE ACCOUNT ===== --}}
    <div class="section-card" style="border-color: #f5c6c6;">
        <div class="section-header" style="border-bottom-color: #f5c6c6; background: #fff8f8;">
            <p class="section-title" style="color: #c0392b;">Delete Account</p>
            <p class="section-desc">Once deleted, all data is permanently removed. This cannot be undone.</p>
        </div>
        <div class="section-body">

            {{-- Toggle button --}}
            <button onclick="document.getElementById('delete-form').style.display = document.getElementById('delete-form').style.display === 'none' ? 'flex' : 'none'"
                    style="background: transparent; border: 1.5px solid #f5c6c6; color: #c0392b; font-family: 'DM Sans', sans-serif; font-size: 0.78rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; padding: 0.7rem 1.5rem; cursor: pointer; transition: background 0.2s;"
                    onmouseover="this.style.background='#fdf0f0'"
                    onmouseout="this.style.background='transparent'">
                Delete my account
            </button>

            {{-- Confirm form (hidden by default) --}}
            <div id="delete-form" style="display: none; flex-direction: column; gap: 1rem; margin-top: 1.5rem; padding: 1.5rem; background: #fff8f8; border: 1.5px solid #f5c6c6;">
                <p style="font-size: 0.875rem; color: #8b1a1a; line-height: 1.6;">
                    Are you absolutely sure? Enter your password to permanently delete your account.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}" style="display: flex; flex-direction: column; gap: 1rem;">
                    @csrf
                    @method('DELETE')

                    <div>
                        <label for="del-password" class="field-label" style="color: #c0392b;">Password</label>
                        <input id="del-password" type="password" name="password"
                               placeholder="Confirm your password"
                               class="field-input {{ $errors->userDeletion->has('password') ? 'error' : '' }}"
                               style="border-color: #f5c6c6; background: white;">
                        @if ($errors->userDeletion->has('password'))
                            <span class="field-error">{{ $errors->userDeletion->first('password') }}</span>
                        @endif
                    </div>

                    <div style="display: flex; gap: 0.75rem;">
                        <button type="submit"
                                style="background: #c0392b; color: white; font-family: 'DM Sans', sans-serif; font-size: 0.78rem; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; padding: 0.75rem 1.5rem; border: none; cursor: pointer; transition: background 0.2s;"
                                onmouseover="this.style.background='#a93226'"
                                onmouseout="this.style.background='#c0392b'">
                            Yes, delete account
                        </button>
                        <button type="button"
                                onclick="document.getElementById('delete-form').style.display='none'"
                                style="background: transparent; border: 1.5px solid var(--border); color: var(--muted); font-family: 'DM Sans', sans-serif; font-size: 0.78rem; font-weight: 500; letter-spacing: 0.08em; text-transform: uppercase; padding: 0.7rem 1.25rem; cursor: pointer; transition: color 0.2s, border-color 0.2s;"
                                onmouseover="this.style.color='var(--ink)'; this.style.borderColor='var(--ink)';"
                                onmouseout="this.style.color='var(--muted)'; this.style.borderColor='var(--border)';">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection