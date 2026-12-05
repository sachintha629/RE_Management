<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CeylonNest — Real Estate Listing Management')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/ceylonnest.css') }}">
</head>
<body>
    <header class="site-header">
        <div class="container nav-bar">
            <a href="{{ route('home') }}" class="brand" aria-label="CeylonNest Home">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5L12 3l9 7.5"/>
                        <path d="M5 9.5V20h14V9.5"/>
                        <path d="M9.5 20v-6h5v6"/>
                    </svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name">CeylonNest</span>
                    <span class="brand-tagline">Sri Lanka Property Exchange</span>
                </span>
            </a>

            <button type="button" class="mobile-toggle" data-mobile-toggle aria-expanded="false" aria-label="Toggle navigation">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"/>
                    <line x1="3" y1="12" x2="21" y2="12"/>
                    <line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>

            <div class="nav-collapsible" data-nav-collapsible>
                <nav class="nav-links" aria-label="Primary Navigation">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    @auth
                        <a href="{{ route('properties.index') }}" class="nav-link {{ request()->routeIs('properties.index') ? 'active' : '' }}">
                            All Listings
                        </a>
                        <a href="{{ route('properties.my') }}" class="nav-link {{ request()->routeIs('properties.my') ? 'active' : '' }}">
                            My Listings
                        </a>
                    @endauth
                </nav>

                <div class="nav-actions">
                    @auth
                        <a href="{{ route('properties.create') }}" class="btn btn-primary btn-sm">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                                <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                            </svg>
                            Publish Listing
                        </a>

                        <div class="user-pill" title="Signed in as {{ auth()->user()->email }}">
                            <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span>{{ auth()->user()->name }}</span>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost">Sign In</a>
                        <a href="{{ route('register') }}" class="btn btn-forest btn-sm">Create Account</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if (session('status') || session('error'))
        <div class="container flash-wrap">
            @if (session('status'))
                <div class="alert alert-success" role="status">
                    <span>{{ session('status') }}</span>
                    <button type="button" class="alert-close" data-dismiss-alert aria-label="Dismiss">&times;</button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-error" role="alert">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="alert-close" data-dismiss-alert aria-label="Dismiss">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main class="main-content">
        @yield('content')
    </main>

    {{-- Accessible Confirmation Modal before Deleting a Property Listing (Requirement 2.8) --}}
    <div id="delete-confirm-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="delete-modal-heading">
        <div class="modal-dialog">
            <div class="modal-icon-danger" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6"/><path d="M14 11v6"/>
                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                </svg>
            </div>
            <h3 id="delete-modal-heading">Confirm Listing Deletion</h3>
            <p>
                Are you sure you want to permanently delete
                <strong id="delete-modal-property-title">this property listing</strong>?
                This action will remove the advertisement and cannot be undone.
            </p>
            <div class="modal-actions">
                <button type="button" class="btn btn-outline btn-sm" data-close-delete-modal>Cancel</button>
                <button type="button" id="delete-modal-confirm-btn" class="btn btn-danger btn-sm" style="background:var(--danger);color:#fff;">
                    Yes, Delete Listing
                </button>
            </div>
        </div>
    </div>

    <footer class="site-footer">
        <div class="container footer-row">
            <div>
                <div class="footer-brand">CeylonNest Real Estate</div>
                <div style="font-size:0.83rem; margin-top:4px; opacity:0.75;">
                    Secure Real Estate Listing Management Platform &bull; Built with Laravel {{ app()->version() }}
                </div>
            </div>
            <div class="footer-links">
                <a href="{{ route('home') }}">Home</a>
                @auth
                    <a href="{{ route('properties.index') }}">All Listings</a>
                    <a href="{{ route('properties.my') }}">My Listings</a>
                    <a href="{{ route('properties.create') }}">Publish Listing</a>
                @else
                    <a href="{{ route('login') }}">Sign In</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/ceylonnest.js') }}"></script>
</body>
</html>
