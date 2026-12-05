@extends('layouts.app')

@section('title', '404 Page Not Found — CeylonNest Real Estate')

@section('content')
<section class="auth-section">
    <div class="container">
        <div class="empty-state" style="border-style:solid;">
            <span class="badge badge-clay">HTTP 404 &bull; Not Found</span>
            <h3>We couldn't find that page or property listing</h3>
            <p>The advertisement you are looking for may have been sold, removed by its owner, or the link may be incorrect.</p>
            <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                @auth
                    <a href="{{ route('properties.index') }}" class="btn btn-primary">Explore All Listings</a>
                    <a href="{{ route('properties.my') }}" class="btn btn-outline">My Listings</a>
                @else
                    <a href="{{ route('home') }}" class="btn btn-primary">Return Home</a>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
