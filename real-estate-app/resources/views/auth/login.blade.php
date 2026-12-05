@extends('layouts.app')

@section('title', 'Member Sign In — CeylonNest Real Estate')

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="auth-split">
            <div class="auth-visual-panel">
                <img src="{{ asset('images/hero-villa.jpg') }}" alt="Sri Lankan coastal villa" class="auth-visual-bg">
                <div class="auth-visual-content">
                    <span class="badge badge-forest" style="background:rgba(255,255,255,0.16);">Authenticated Portal</span>
                    <h2 style="font-family:var(--font-display); font-size:2rem; margin:16px 0 12px; line-height:1.18;">
                        Welcome back to CeylonNest.
                    </h2>
                    <p style="color:rgba(255,255,255,0.84); font-size:0.94rem; margin:0;">
                        Sign in to browse all island-wide real estate listings or manage the advertisements in your personal portfolio.
                    </p>
                </div>
                <div class="auth-visual-content" style="font-size:0.82rem; color:rgba(255,255,255,0.75);">
                    Session fixation protection &amp; rate-limited credential verification enabled.
                </div>
            </div>

            <div class="auth-form-panel">
                <h1 style="font-family:var(--font-display); font-size:1.75rem; color:var(--bg-forest); margin:0 0 6px;">
                    Member Sign In
                </h1>
                <p style="color:var(--text-secondary); font-size:0.92rem; margin:0 0 24px;">
                    New to CeylonNest? <a href="{{ route('register') }}" style="color:var(--accent-clay); font-weight:700;">Create a new account</a>.
                </p>

                @if ($errors->any())
                    <div class="alert alert-error" role="alert" style="margin-bottom:20px;">
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.perform') }}" novalidate>
                    @csrf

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
                            autofocus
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
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >
                            <button type="button" class="password-toggle" data-toggle-password="password">Show</button>
                        </div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field-group" style="display:flex; align-items:center; gap:8px; margin-bottom:22px;">
                        <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember" style="font-size:0.88rem; color:var(--text-secondary); cursor:pointer;">
                            Keep me signed in on this device
                        </label>
                    </div>

                    <button type="submit" class="btn btn-forest btn-lg" style="width:100%;">
                        Sign In to Marketplace
                    </button>
                </form>

                <div class="demo-accounts-box">
                    <div style="font-weight:700; color:var(--bg-forest);">
                        Sample Demo Publishers (Click to auto-fill &bull; Password: <code>Password@123</code>)
                    </div>
                    <div class="demo-pill-row">
                        <button type="button" class="demo-pill" data-demo-email="kavindu@ceylonnest.lk" data-demo-password="Password@123">
                            Kavindu Perera
                        </button>
                        <button type="button" class="demo-pill" data-demo-email="nethmi@ceylonnest.lk" data-demo-password="Password@123">
                            Nethmi Jayawardena
                        </button>
                        <button type="button" class="demo-pill" data-demo-email="ashan@ceylonnest.lk" data-demo-password="Password@123">
                            Ashan Fernando
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
