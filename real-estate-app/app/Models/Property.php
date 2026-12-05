<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    public const TYPES = [
        'House',
        'Apartment',
        'Villa',
        'Land',
        'Commercial',
    ];

    /**
     * Fields allowed for mass assignment (user_id is set securely via the logged-in user).
     */
    protected $fillable = [
        'title',
        'property_type',
        'property_image',
        'description',
        'location',
        'price',
        'contact_number',
        'listing_date',
        'bedrooms',
        'bathrooms',
        'area_sqft',
    ];

    /**
     * Automatic type conversions when reading attributes.
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'listing_date' => 'date',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
            'area_sqft' => 'integer',
        ];
    }

    /**
     * Inverse One-to-Many relationship: Each property listing belongs to one user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the browser URL for the property's photo.
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->property_image && file_exists(public_path('storage/' . $this->property_image))) {
            return asset('storage/' . $this->property_image);
        }

        return route('properties.image', $this);
    }

    /**
     * Format price nicely in Sri Lankan Rupees.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'LKR ' . number_format((float) $this->price, 2);
    }
}
