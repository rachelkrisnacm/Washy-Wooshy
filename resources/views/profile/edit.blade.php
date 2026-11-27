@extends('layouts.panel')

@section('title', 'Settings')

@section('content')

<div class="settings-page">

    <div class="page-head settings-head">
        <div>
            <h1>Settings</h1>
            <p>Manage your account information and security settings.</p>
        </div>
    </div>

    {{-- PROFILE INFORMATION --}}
    <div class="settings-card">
        <div class="settings-card-title">
            <div class="settings-icon">
                <svg viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="3.5"/>
                    <path d="M5 20a7 7 0 0 1 14 0"/>
                </svg>
            </div>

            <div>
                <h2>Profile Information</h2>
                <p>Update your name and email address.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" class="settings-form">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label for="name">Name</label>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', Auth::user()->name) }}"
                    required
                    autofocus
                    autocomplete="name"
                >

                @error('name')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', Auth::user()->email) }}"
                    required
                    autocomplete="username"
                >

                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn primary">
                    Save Changes
                </button>
            </div>
        </form>
    </div>


    {{-- PASSWORD --}}
    <div class="settings-card">
        <div class="settings-card-title">
            <div class="settings-icon">
                <svg viewBox="0 0 24 24">
                    <rect x="4" y="10" width="16" height="11" rx="2"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                </svg>
            </div>

            <div>
                <h2>Update Password</h2>
                <p>Make sure your account is using a strong password.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="settings-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Current Password</label>

                <input
                    id="current_password"
                    type="password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                >

                @error('current_password', 'updatePassword')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">New Password</label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                >

                @error('password', 'updatePassword')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                >
            </div>

            <div class="form-actions">
                <button type="submit" class="btn primary">
                    Update Password
                </button>
            </div>
        </form>
    </div>


    {{-- DELETE ACCOUNT --}}
    <div class="settings-card danger-card">
        <div class="settings-card-title">
            <div class="settings-icon danger-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M4 7h16"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M6 7l1 14h10l1-14"/>
                    <path d="M9 7V4h6v3"/>
                </svg>
            </div>

            <div>
                <h2>Delete Account</h2>
                <p>
                    Once your account is deleted, all of its resources and data
                    will be permanently deleted.
                </p>
            </div>
        </div>

        <form method="POST"
              action="{{ route('profile.destroy') }}"
              class="settings-form">
            @csrf
            @method('DELETE')

            <div class="form-group">
                <label for="delete_password">Password</label>

                <input
                    id="delete_password"
                    type="password"
                    name="password"
                    required
                    placeholder="Enter your password to confirm"
                >

                @error('password', 'userDeletion')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn danger">
                    Delete Account
                </button>
            </div>
        </form>
    </div>

</div>

@endsection