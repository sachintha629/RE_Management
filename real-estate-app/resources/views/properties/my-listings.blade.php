@extends('layouts.app')

@section('title', 'My Listings — CeylonNest Real Estate')

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="page-hero-card">
            <div>
                <span class="badge badge-forest" style="background:rgba(255,255,255,0.14); margin-bottom:10px;">Personal Seller Portfolio</span>
                <h1>My Listings</h1>
                <p>Manage, update, or remove real estate advertisements published under <strong>{{ auth()->user()->name }}</strong>.</p>
            </div>

            <div class="portfolio-stats tabular-nums">
                <div class="stat-chip">
                    <div class="stat-chip-label">Owned Advertisements</div>
                    <div class="stat-chip-value">{{ $totalOwned }}</div>
                </div>
                <div class="stat-chip">
                    <div class="stat-chip-label">Combined Portfolio Value</div>
                    <div class="stat-chip-value">LKR {{ number_format($totalPortfolioValue, 2) }}</div>
                </div>
                <a href="{{ route('properties.create') }}" class="btn btn-primary" style="align-self:center;">
                    + Create New Listing
                </a>
            </div>
        </div>
    </div>
</section>

<section class="listings-section">
    <div class="container">
        <div class="filter-panel">
            <form method="GET" action="{{ route('properties.my') }}" class="filter-form filter-form-compact">
                <div class="filter-group">
                    <label for="search">Search Your Listings</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        class="input-control"
                        placeholder="Filter your properties by title or address..."
                    >
                </div>

                <div class="filter-group">
                    <label for="type">Property Type</label>
                    <select id="type" name="type" class="select-control">
                        <option value="">All Categories</option>
                        @foreach ($propertyTypes as $type)
                            <option value="{{ $type }}" {{ ($filters['type'] ?? '') === $type ? 'selected' : '' }}>
                                {{ $type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-group">
                    <label for="sort">Sort Order</label>
                    <select id="sort" name="sort" class="select-control">
                        <option value="latest" {{ ($filters['sort'] ?? 'latest') === 'latest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ ($filters['sort'] ?? '') === 'oldest' ? 'selected' : '' }}>Oldest First</option>
                        <option value="price_asc" {{ ($filters['sort'] ?? '') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ ($filters['sort'] ?? '') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </div>

                <div style="display:flex; gap:8px;">
                    <button type="submit" class="btn btn-forest">Apply</button>
                    @if (!empty(array_filter($filters)))
                        <a href="{{ route('properties.my') }}" class="btn btn-outline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if ($properties->isEmpty())
            <div class="empty-state">
                <span class="badge badge-clay">Portfolio Empty</span>
                <h3>You haven't published any listings yet</h3>
                <p>Create your first real estate advertisement with photos, pricing, location, and contact details to showcase it to all registered CeylonNest members.</p>
                <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('properties.create') }}" class="btn btn-primary">+ Publish Your First Property</a>
                    <a href="{{ route('properties.index') }}" class="btn btn-outline">Browse All Listings</a>
                </div>
            </div>
        @else
            <div class="property-grid">
                @foreach ($properties as $property)
                    @include('properties._card', ['property' => $property])
                @endforeach
            </div>

            {{ $properties->links('vendor.pagination.ceylonnest') }}
        @endif
    </div>
</section>
@endsection
