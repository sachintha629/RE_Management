@extends('layouts.app')

@section('title', 'Create Account — CeylonNest Real Estate')

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="auth-split">
            <div class="auth-visual-panel">
                <img src="{{ asset('images/auth-courtyard.jpg') }}" alt="Tropical courtyard residence in Colombo" class="auth-visual-bg">
                <div class="auth-visual-content">
                    <span class="badge badge-forest" style="background:rgba(255,255,255,0.16);">Member Registration</span>
                    <h2 style="font-family:var(--font-display); font-size:2rem; margin:16px 0 12px; line-height:1.18;">
                        Join Sri Lanka's curated property exchange.
                    </h2>
                    <p style="color:rgba(255,255,255,0.84); font-size:0.94rem; margin:0;">
                        Create an account in seconds to explore verified residential &amp; commercial listings or publish your own real estate advertisements.
                    </p>
                </div>
                <div class="auth-visual-content" style="font-size:0.82rem; color:rgba(255,255,255,0.75);">
                    Protected with Bcrypt password hashing &amp; encrypted session tokens.
                </div>
            </div>

            <div class="auth-form-panel">
                <h1 style="font-family:var(--font-display); font-size:1.75rem; color:var(--bg-forest); margin:0 0 6px;">
                    Create Your Account
                </h1>
                <p style="color:var(--text-secondary); font-size:0.92rem; margin:0 0 24px;">
                    Already registered? <a href="{{ route('login') }}" style="color:var(--accent-clay); font-weight:700;">Sign in here</a>.
                </p>

                @if ($errors->any())
                    <div class="alert alert-error" role="alert" style="margin-bottom:20px;">
                        <span>Please correct the highlighted registration fields below.</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.perform') }}" novalidate>
                    @csrf

                    <div class="field-group">
                        <label for="name" class="field-label">Full Name <span class="field-required">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            class="input-control @error('name') is-invalid @enderror"
                            placeholder="e.g., Kavindu Perera"
                            required
                            autofocus
                            autocomplete="name"
                        >
                        @error('name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="email" class="field-label">Email Address <span class="field-required">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="input-control @error('email') is-invalid @enderror"
                            placeholder="you@example.com"
                            required
                            autocomplete="email"
                        >
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password" class="field-label">Password <span class="field-required">*</span></label>
                        <div class="password-wrap">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="input-control @error('password') is-invalid @enderror"
                                placeholder="Minimum 8 characters"
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" data-toggle-password="password">Show</button>
                        </div>
                        <div class="field-hint">Must contain at least 8 characters. Stored securely with Bcrypt hashing.</div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group">
                        <label for="password_confirmation" class="field-label">Confirm Password <span class="field-required">*</span></label>
                        <div class="password-wrap">
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="input-control"
                                placeholder="Re-enter your password"
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" data-toggle-password="password_confirmation">Show</button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%; margin-top:6px;">
                        Complete Registration
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
