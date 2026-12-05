@extends('layouts.app')

@section('title', 'All Real Estate Listings — CeylonNest')

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="page-hero-card">
            <div>
                <span class="badge badge-forest" style="background:rgba(255,255,255,0.14); margin-bottom:10px;">Island-Wide Marketplace</span>
                <h1>All Real Estate Listings</h1>
                <p>Explore verified residential, coastal, hillside, and commercial properties published by registered CeylonNest members.</p>
            </div>

            <div class="portfolio-stats tabular-nums">
                <div class="stat-chip">
                    <div class="stat-chip-label">Total Marketplace</div>
                    <div class="stat-chip-value">{{ $totalMarketplaceCount }} Listings</div>
                </div>
                <div class="stat-chip">
                    <div class="stat-chip-label">Your Published</div>
                    <div class="stat-chip-value">{{ $myListingsCount }}</div>
                </div>
                <a href="{{ route('properties.create') }}" class="btn btn-primary" style="align-self:center;">
                    + Publish New Listing
                </a>
            </div>
        </div>
    </div>
</section>

<section class="listings-section">
    <div class="container">
        <div class="filter-panel">
            <form method="GET" action="{{ route('properties.index') }}" class="filter-form">
                <div class="filter-group">
                    <label for="search">Keyword or Location</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $filters['search'] ?? '' }}"
                        class="input-control"
                        placeholder="Search Colombo, Galle, Kandy, Villa..."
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
                    <label for="min_price">Min Price (LKR)</label>
                    <input
                        type="number"
                        id="min_price"
                        name="min_price"
                        value="{{ $filters['min_price'] ?? '' }}"
                        class="input-control"
                        placeholder="0"
                        min="0"
                    >
                </div>

                <div class="filter-group">
                    <label for="max_price">Max Price (LKR)</label>
                    <input
                        type="number"
                        id="max_price"
                        name="max_price"
                        value="{{ $filters['max_price'] ?? '' }}"
                        class="input-control"
                        placeholder="Any"
                        min="0"
                    >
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
                    <button type="submit" class="btn btn-forest">Filter</button>
                    @if (!empty(array_filter($filters)))
                        <a href="{{ route('properties.index') }}" class="btn btn-outline">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="listings-meta-bar tabular-nums">
            <div>
                Displaying <strong>{{ $properties->count() }}</strong> of <strong>{{ $properties->total() }}</strong> matching advertisements
            </div>
            <div>
                <a href="{{ route('properties.my') }}" style="color:var(--accent-clay); font-weight:700;">
                    Go to My Listings &rarr;
                </a>
            </div>
        </div>

        @if ($properties->isEmpty())
            <div class="empty-state">
                <span class="badge badge-clay">No Matching Properties</span>
                <h3>No listings match your current search criteria</h3>
                <p>Try broadening your price range, clearing the category filter, or publish a new real estate advertisement.</p>
                <div style="display:flex; justify-content:center; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('properties.index') }}" class="btn btn-outline">View All Listings</a>
                    <a href="{{ route('properties.create') }}" class="btn btn-primary">+ Publish Listing</a>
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
