<?php

namespace App\Models;

use Database\Factories\PropertyFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Property extends Model
{
    /** @use HasFactory<PropertyFactory> */
    use HasFactory;

    public const TYPES = [
        'House',
        'Apartment',
        'Villa',
        'Land',
        'Commercial',
    ];

    /**
     * Mass-assignable attributes (user_id is intentionally excluded from direct request mass assignment
     * and associated strictly via the authenticated user's Eloquent relationship).
     *
     * @var list<string>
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
     * Attribute type casts.
     *
     * @return array<string, string>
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
     * Resolve public URL for the property image with automatic fallback to controller streaming
     * if public/storage symlink is absent (e.g. after extracting a ZIP archive).
     */
    public function getImageUrlAttribute(): string
    {
        if ($this->property_image && is_file(public_path('storage/' . $this->property_image))) {
            return asset('storage/' . $this->property_image);
        }

        return route('properties.image', $this);
    }

    /**
     * Human-readable Sri Lankan Rupee formatted price.
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'LKR ' . number_format((float) $this->price, 2);
    }

    /**
     * Parameterized Eloquent search and filter scope (prevents SQL injection).
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['search'])) {
            $escaped = addcslashes(trim((string) $filters['search']), '%_\\');
            $term = '%' . $escaped . '%';

            $query->where(function (Builder $subQuery) use ($term) {
                $subQuery->where('title', 'like', $term)
                    ->orWhere('location', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        if (! empty($filters['type']) && in_array($filters['type'], self::TYPES, true)) {
            $query->where('property_type', $filters['type']);
        }

        if (isset($filters['min_price']) && is_numeric($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if (isset($filters['max_price']) && is_numeric($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        $sort = $filters['sort'] ?? 'latest';

        return match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc')->orderBy('id', 'desc'),
            'price_desc' => $query->orderBy('price', 'desc')->orderBy('id', 'desc'),
            'oldest' => $query->orderBy('listing_date', 'asc')->orderBy('id', 'asc'),
            default => $query->orderBy('listing_date', 'desc')->orderBy('id', 'desc'),
        };
    }
}
