@php
    $isOwner = auth()->check() && (int) auth()->id() === (int) $property->user_id;
@endphp

<article class="property-card">
    <a href="{{ route('properties.show', $property) }}" class="card-media">
        <img src="{{ $property->image_url }}" alt="{{ $property->title }}" loading="lazy">
        <div class="card-badges-top">
            <span class="badge badge-forest">{{ $property->property_type }}</span>
            @if ($isOwner)
                <span class="badge badge-owner">Your Listing</span>
            @endif
        </div>
        <div class="card-price-tag tabular-nums">{{ $property->formatted_price }}</div>
    </a>

    <div class="card-body">
        <div class="card-location">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
            <span>{{ $property->location }}</span>
        </div>

        <h2 class="card-title">
            <a href="{{ route('properties.show', $property) }}">{{ $property->title }}</a>
        </h2>

        <div class="card-specs tabular-nums">
            @if ($property->bedrooms !== null)
                <span>{{ $property->bedrooms }} Beds</span>
            @endif
            @if ($property->bathrooms !== null)
                <span>{{ $property->bathrooms }} Baths</span>
            @endif
            @if ($property->area_sqft !== null)
                <span>{{ number_format($property->area_sqft) }} sq.ft</span>
            @endif
            <span>Listed {{ $property->listing_date->format('d M Y') }}</span>
        </div>

        <p class="card-excerpt">{{ $property->description }}</p>

        <div class="card-publisher">
            <span>Published by <strong>{{ $property->user->name }}</strong></span>
            <span class="tabular-nums">{{ $property->contact_number }}</span>
        </div>

        <div class="card-actions">
            <a href="{{ route('properties.show', $property) }}" class="btn btn-outline btn-sm btn-expand">
                View Details
            </a>

            @can('update', $property)
                <a href="{{ route('properties.edit', $property) }}" class="btn btn-forest btn-sm">
                    Edit
                </a>
            @endcan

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
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            @endcan
        </div>
    </div>
</article>
