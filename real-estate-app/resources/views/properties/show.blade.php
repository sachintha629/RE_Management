@extends('layouts.app')

@section('title', $property->title . ' — CeylonNest Real Estate')

@section('content')
    <section class="detail-section">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('properties.index') }}">&larr; All Listings</a>
                <span>/</span>
                <span>{{ $property->property_type }}</span>
                <span>/</span>
                <span style="color:var(--text-primary); font-weight:600;">{{ $property->title }}</span>
            </nav>

            <div class="detail-layout">
                <div>
                    <div class="detail-photo-frame">
                        <img src="{{ $property->image_url }}" alt="{{ $property->title }}">
                    </div>

                    <div class="detail-card">
                        <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                            <span class="badge badge-forest">{{ $property->property_type }}</span>
                            <span class="badge badge-clay">Listed {{ $property->listing_date->format('d F Y') }}</span>
                            @if ((int) auth()->id() === (int) $property->user_id)
                                <span class="badge badge-owner">Published by You</span>
                            @endif
                        </div>

                        <h1 class="detail-title">{{ $property->title }}</h1>

                        <div class="card-location" style="font-size:0.95rem; margin-bottom:0;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span>{{ $property->location }}</span>
                        </div>

                        <h2 style="font-family:var(--font-display); font-size:1.2rem; color:var(--bg-forest); margin:24px 0 6px;">
                            Property Description
                        </h2>
                        <div class="detail-description">{{ $property->description }}</div>

                        <h2 style="font-family:var(--font-display); font-size:1.2rem; color:var(--bg-forest); margin:28px 0 0;">
                            Listing Specifications
                        </h2>
                        <div class="specs-grid tabular-nums">
                            <div class="spec-box">
                                <div class="spec-box-label">Property Category</div>
                                <div class="spec-box-value">{{ $property->property_type }}</div>
                            </div>
                            <div class="spec-box">
                                <div class="spec-box-label">Listing Date</div>
                                <div class="spec-box-value">{{ $property->listing_date->format('Y-m-d') }} ({{ $property->listing_date->format('d M Y') }})</div>
                            </div>
                            <div class="spec-box">
                                <div class="spec-box-label">Location / Address</div>
                                <div class="spec-box-value">{{ $property->location }}</div>
                            </div>
                            <div class="spec-box">
                                <div class="spec-box-label">Asking Price</div>
                                <div class="spec-box-value">{{ $property->formatted_price }}</div>
                            </div>
                            @if ($property->bedrooms !== null)
                                <div class="spec-box">
                                    <div class="spec-box-label">Bedrooms</div>
                                    <div class="spec-box-value">{{ $property->bedrooms }}</div>
                                </div>
                            @endif
                            @if ($property->bathrooms !== null)
                                <div class="spec-box">
                                    <div class="spec-box-label">Bathrooms</div>
                                    <div class="spec-box-value">{{ $property->bathrooms }}</div>
                                </div>
                            @endif
                            @if ($property->area_sqft !== null)
                                <div class="spec-box">
                                    <div class="spec-box-label">Floor / Land Area</div>
                                    <div class="spec-box-value">{{ number_format($property->area_sqft) }} sq.ft</div>
                                </div>
                            @endif
                            <div class="spec-box">
                                <div class="spec-box-label">Published By</div>
                                <div class="spec-box-value">{{ $property->user->name }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <aside class="sidebar-sticky">
                    <div class="detail-card">
                        <div style="font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:var(--text-muted);">
                            Asking Price
                        </div>
                        <div class="price-spotlight tabular-nums">{{ $property->formatted_price }}</div>

                        <div class="contact-callout">
                            <div style="font-size:0.76rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); font-weight:700;">
                                Publisher Details
                            </div>
                            <div style="font-weight:700; font-size:1.05rem; color:var(--bg-forest); margin-top:4px;">
                                {{ $property->user->name }}
                            </div>
                            <div style="font-size:0.86rem; color:var(--text-secondary); margin-top:2px;">
                                Member since {{ $property->user->created_at->format('M Y') }}
                            </div>

                            <div style="margin-top:14px; padding-top:12px; border-top:1px solid var(--border-hairline);">
                                <div style="font-size:0.76rem; text-transform:uppercase; letter-spacing:0.06em; color:var(--text-muted); font-weight:700;">
                                    Direct Contact Number
                                </div>
                                <div class="tabular-nums" style="font-size:1.15rem; font-weight:700; color:var(--accent-clay); margin-top:3px;">
                                    {{ $property->contact_number }}
                                </div>
                            </div>
                        </div>

                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $property->contact_number) }}" class="btn btn-primary" style="width:100%;">
                            Call {{ $property->contact_number }}
                        </a>
                    </div>

                    @can('update', $property)
                        <div class="owner-panel">
                            <h3>Manage Your Advertisement</h3>
                            <p>Because you published this listing, you can update its details or remove it from the marketplace.</p>
                            <div class="owner-btn-row">
                                <a href="{{ route('properties.edit', $property) }}" class="btn btn-forest btn-sm">
                                    Edit Listing
                                </a>

                                @can('delete', $property)
                                    <form
                                        method="POST"
                                        action="{{ route('properties.destroy', $property) }}"
                                        data-delete-form
                                        data-property-title="{{ $property->title }}"
                                        style="margin:0;"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete Listing
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    @endcan
                </aside>
            </div>

            @if ($relatedProperties->isNotEmpty())
                <div style="margin-top:56px;">
                    <div class="section-heading">
                        <div>
                            <h2 class="section-title" style="font-size:1.55rem;">More Recent Advertisements</h2>
                            <p class="section-subtitle">Explore other recently published properties on CeylonNest.</p>
                        </div>
                        <a href="{{ route('properties.index') }}" class="btn btn-outline btn-sm">View All &rarr;</a>
                    </div>

                    <div class="property-grid">
                        @foreach ($relatedProperties as $item)
                            @include('properties._card', ['property' => $item])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
