@extends('layouts.app')

@section('title', '403 Unauthorized Action — CeylonNest Real Estate')

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="empty-state" style="border-style:solid;">
            <span class="badge badge-clay">HTTP 403 &bull; Access Denied</span>
            <h3>You do not have permission to modify this listing</h3>
            <p>
                {{ $exception->getMessage() ?: 'For security reasons, CeylonNest strictly restricts editing and deleting advertisements to the original user who published them.' }}
            </p>
            <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                @auth
                    <a href="{{ route('properties.my') }}" class="btn btn-forest">Go to My Listings</a>
                    <a href="{{ route('properties.index') }}" class="btn btn-outline">Browse All Listings</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Sign In</a>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
