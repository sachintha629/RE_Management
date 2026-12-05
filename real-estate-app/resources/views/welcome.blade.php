@extends('layouts.app')

@section('title', 'CeylonNest — Sri Lanka Real Estate Listing Management')

@section('content')
    <section class="hero-section">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    <span>Sri Lanka's Trusted Property Exchange</span>
                </div>

                <h1 class="hero-title">
                    Discover &amp; Manage <em>Extraordinary</em> Sri Lankan Properties.
                </h1>

                <p class="hero-lead">
                    CeylonNest connects homeowners, landholders, and seekers in one secure real estate marketplace. Browse verified listings island-wide while retaining complete, protected control over your own advertisements.
                </p>

                <div class="hero-cta-row">
                    @auth
                        <a href="{{ route('properties.index') }}" class="btn btn-forest btn-lg">Explore All Listings</a>
                        <a href="{{ route('properties.create') }}" class="btn btn-primary btn-lg">+ Publish Advertisement</a>
                        <a href="{{ route('properties.my') }}" class="btn btn-outline btn-lg">My Listings</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create Free Account</a>
                        <a href="{{ route('login') }}" class="btn btn-forest btn-lg">Member Sign In</a>
                    @endauth
                </div>

                <div class="hero-metrics tabular-nums">
                    <div>
                        <div class="metric-value">{{ $listingCount }}+</div>
                        <div class="metric-label">Published Properties</div>
                    </div>
                    <div>
                        <div class="metric-value">{{ $memberCount }}+</div>
                        <div class="metric-label">Registered Publishers</div>
                    </div>
                    <div>
                        <div class="metric-value">{{ count($propertyTypes) }}</div>
                        <div class="metric-label">Property Categories</div>
                    </div>
                </div>
            </div>

            <div class="hero-visual">
                <div class="hero-frame">
                    <img src="{{ asset('images/hero-villa.jpg') }}" alt="Boutique coastal villa in Southern Sri Lanka">
                </div>
                <div class="hero-floating-card">
                    <div class="badge badge-clay" style="margin-bottom:6px;">Verified Ownership</div>
                    <div style="font-weight:700; color:var(--bg-forest); font-size:0.96rem;">
                        Role &amp; Policy Protected Listings
                    </div>
                    <div style="font-size:0.82rem; color:var(--text-secondary); margin-top:4px;">
                        Every member views the full marketplace while managing strictly their own published listings.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features-strip">
        <div class="container">
            <div class="section-heading">
                <div>
                    <h2 class="section-title">Designed for Clarity, Built for Security</h2>
                    <p class="section-subtitle">
                        Engineered on Laravel with end-to-end validation, Bcrypt hashing, CSRF protection, and Eloquent ownership policies.
                    </p>
                </div>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-outline">Join CeylonNest &rarr;</a>
                @endguest
            </div>

            <div class="pillars-grid">
                <div class="pillar-card">
                    <div class="pillar-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <h3>Protected Member Accounts</h3>
                    <p>
                        Unique email verification checks, Laravel Bcrypt password hashing, brute-force login throttling, and strict session invalidation on logout.
                    </p>
                </div>

                <div class="pillar-card">
                    <div class="pillar-icon" style="background:var(--accent-clay);">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
                            <polyline points="21 15 16 10 5 21"/>
                        </svg>
                    </div>
                    <h3>Rich Property Advertisements</h3>
                    <p>
                        Publish high-resolution property photography, pricing in LKR, location details, specifications, listing date, and direct publisher contact numbers.
                    </p>
                </div>

                <div class="pillar-card">
                    <div class="pillar-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                        </svg>
                    </div>
                    <h3>Strict Ownership Control</h3>
                    <p>
                        Browse listings from every publisher in <em>All Listings</em>, and seamlessly edit or delete strictly your own properties from <em>My Listings</em>.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
