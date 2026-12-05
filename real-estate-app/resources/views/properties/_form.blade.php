@php
    $isEdit = isset($property) && $property->exists;
@endphp

@if ($errors->any())
    <div class="alert alert-error" role="alert" style="margin-bottom:24px;">
        <span>Please review and fix the highlighted fields before saving your advertisement.</span>
    </div>
@endif

<div class="form-grid-2">
    <div class="field-group">
        <label for="title" class="field-label">Property Title <span class="field-required">*</span></label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $isEdit ? $property->title : '') }}"
            class="input-control @error('title') is-invalid @enderror"
            placeholder="e.g., Cinnamon Gardens Courtyard Residence"
            required
        >
        @error('title')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field-group">
        <label for="property_type" class="field-label">Property Category <span class="field-required">*</span></label>
        <select id="property_type" name="property_type" class="select-control @error('property_type') is-invalid @enderror">
            @foreach ($propertyTypes as $type)
                <option value="{{ $type }}" {{ old('property_type', $isEdit ? $property->property_type : 'House') === $type ? 'selected' : '' }}>
                    {{ $type }}
                </option>
            @endforeach
        </select>
        @error('property_type')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="field-group">
    <label for="location" class="field-label">Location / Address <span class="field-required">*</span></label>
    <input
        type="text"
        id="location"
        name="location"
        value="{{ old('location', $isEdit ? $property->location : '') }}"
        class="input-control @error('location') is-invalid @enderror"
        placeholder="e.g., 42 Barnes Place, Colombo 07"
        required
    >
    @error('location')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="form-grid-3">
    <div class="field-group">
        <label for="price" class="field-label">Price (LKR) <span class="field-required">*</span></label>
        <input
            type="number"
            step="0.01"
            min="1"
            id="price"
            name="price"
            value="{{ old('price', $isEdit ? $property->price : '') }}"
            class="input-control tabular-nums @error('price') is-invalid @enderror"
            placeholder="e.g., 48500000"
            required
        >
        @error('price')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field-group">
        <label for="contact_number" class="field-label">Contact Number <span class="field-required">*</span></label>
        <input
            type="text"
            id="contact_number"
            name="contact_number"
            value="{{ old('contact_number', $isEdit ? $property->contact_number : '') }}"
            class="input-control tabular-nums @error('contact_number') is-invalid @enderror"
            placeholder="e.g., +94 77 412 8890"
            required
        >
        @error('contact_number')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field-group">
        <label for="listing_date" class="field-label">Listing Date <span class="field-required">*</span></label>
        <input
            type="date"
            id="listing_date"
            name="listing_date"
            value="{{ old('listing_date', $isEdit ? $property->listing_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
            class="input-control tabular-nums @error('listing_date') is-invalid @enderror"
            required
        >
        @error('listing_date')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-grid-3">
    <div class="field-group">
        <label for="bedrooms" class="field-label">Bedrooms <span style="font-weight:400; color:var(--text-muted);">(Optional)</span></label>
        <input
            type="number"
            min="0"
            max="30"
            id="bedrooms"
            name="bedrooms"
            value="{{ old('bedrooms', $isEdit ? $property->bedrooms : '') }}"
            class="input-control tabular-nums @error('bedrooms') is-invalid @enderror"
            placeholder="e.g., 4"
        >
        @error('bedrooms')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field-group">
        <label for="bathrooms" class="field-label">Bathrooms <span style="font-weight:400; color:var(--text-muted);">(Optional)</span></label>
        <input
            type="number"
            min="0"
            max="30"
            id="bathrooms"
            name="bathrooms"
            value="{{ old('bathrooms', $isEdit ? $property->bathrooms : '') }}"
            class="input-control tabular-nums @error('bathrooms') is-invalid @enderror"
            placeholder="e.g., 3"
        >
        @error('bathrooms')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="field-group">
        <label for="area_sqft" class="field-label">Area in sq.ft <span style="font-weight:400; color:var(--text-muted);">(Optional)</span></label>
        <input
            type="number"
            min="50"
            id="area_sqft"
            name="area_sqft"
            value="{{ old('area_sqft', $isEdit ? $property->area_sqft : '') }}"
            class="input-control tabular-nums @error('area_sqft') is-invalid @enderror"
            placeholder="e.g., 2850"
        >
        @error('area_sqft')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="field-group">
    <label for="description" class="field-label">Property Description <span class="field-required">*</span></label>
    <textarea
        id="description"
        name="description"
        class="textarea-control @error('description') is-invalid @enderror"
        placeholder="Describe architectural features, neighbourhood highlights, road access, utilities, and deed status (minimum 20 characters)..."
        required
    >{{ old('description', $isEdit ? $property->description : '') }}</textarea>
    @error('description')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div class="field-group">
    <label for="property_image" class="field-label">
        Property Image
        @if (!$isEdit)
            <span class="field-required">*</span>
        @else
            <span style="font-weight:400; color:var(--text-muted);">(Upload a new image only if you wish to replace the current photo)</span>
        @endif
    </label>

    <div class="upload-dropzone">
        <input
            type="file"
            id="property_image"
            name="property_image"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            data-image-input
            class="input-control @error('property_image') is-invalid @enderror"
            style="max-width:440px; margin:0 auto;"
            {{ !$isEdit ? 'required' : '' }}
        >
        <div class="field-hint" data-image-meta style="margin-top:8px;">
            Accepted formats: JPG, JPEG, PNG, WebP &bull; Maximum file size: 5 MB
        </div>

        <div
            class="image-preview-box {{ $isEdit ? '' : 'is-hidden' }}"
            data-image-preview-wrap
        >
            <img
                src="{{ $isEdit ? $property->image_url : 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7' }}"
                alt="Property preview"
                data-image-preview
            >
        </div>
    </div>
    @error('property_image')
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>

<div style="display:flex; align-items:center; justify-content:space-between; gap:14px; padding-top:14px; border-top:1px solid var(--border-hairline); flex-wrap:wrap;">
    <a href="{{ $isEdit ? route('properties.show', $property) : route('properties.index') }}" class="btn btn-outline">
        Cancel
    </a>
    <button type="submit" class="btn btn-primary btn-lg">
        {{ $isEdit ? 'Save Updated Listing' : 'Publish Real Estate Listing' }}
    </button>
</div>
