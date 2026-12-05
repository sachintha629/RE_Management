<?php

namespace App\Http\Controllers;

use App\Http\Requests\Property\StorePropertyRequest;
use App\Http\Requests\Property\UpdatePropertyRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PropertyController extends Controller
{
    /**
     *Seed asset filenames preserved on update/delete so shared demo images remain reusable.
     *
     * @var list<string>
     */
    private const SEED_IMAGES = [
        'properties/colombo-courtyard-house.jpg',
        'properties/rajagiriya-skyline-apartment.jpg',
        'properties/thalpe-coastal-villa.jpg',
        'properties/kandy-hantana-land.jpg',
        'properties/pelawatte-family-home.jpg',
        'properties/nawala-commercial-hub.jpg',
        'properties/sample-villa.jpg',
    ];

    /**
     * 2.5 View All Real Estate Listings (published by all registered users).
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Property::class);

        $filters = $request->only(['search', 'type', 'min_price', 'max_price', 'sort']);

        $properties = Property::with('user')
            ->filter($filters)
            ->paginate(9)
            ->withQueryString();

        return view('properties.index', [
            'properties' => $properties,
            'filters' => $filters,
            'propertyTypes' => Property::TYPES,
            'totalMarketplaceCount' => Property::count(),
            'myListingsCount' => $request->user()->properties()->count(),
        ]);
    }

    /**
     * 2.6 View My Listings (published exclusively by the currently logged-in user).
     */
    public function myListings(Request $request): View
    {
        $filters = $request->only(['search', 'type', 'sort']);

        $userPropertiesQuery = $request->user()->properties();

        $totalOwned = (clone $userPropertiesQuery)->count();
        $totalPortfolioValue = (float) (clone $userPropertiesQuery)->sum('price');

        $properties = $request->user()
            ->properties()
            ->with('user')
            ->filter($filters)
            ->paginate(9)
            ->withQueryString();

        return view('properties.my-listings', [
            'properties' => $properties,
            'filters' => $filters,
            'propertyTypes' => Property::TYPES,
            'totalOwned' => $totalOwned,
            'totalPortfolioValue' => $totalPortfolioValue,
        ]);
    }

    /**
     * 2.4 Show form to create a new real estate advertisement.
     */
    public function create(): View
    {
        Gate::authorize('create', Property::class);

        return view('properties.create', [
            'propertyTypes' => Property::TYPES,
        ]);
    }

    /**
     * 2.4 Validate and store a new real estate listing associated with the logged-in user.
     */
    public function store(StorePropertyRequest $request): RedirectResponse
    {
        Gate::authorize('create', Property::class);

        $validated = $request->validated();

        $imagePath = $request->file('property_image')->store('properties', 'public');
        $validated['property_image'] = $imagePath;

        $property = $request->user()->properties()->create($validated);

        return redirect()
            ->route('properties.show', $property)
            ->with('status', 'Your property advertisement has been published to the marketplace.');
    }

    /**
     * Display full details of a single real estate listing.
     */
    public function show(Property $property): View
    {
        Gate::authorize('view', $property);

        $property->load('user');

        $relatedProperties = Property::with('user')
            ->where('id', '!=', $property->id)
            ->orderBy('listing_date', 'desc')
            ->limit(3)
            ->get();

        return view('properties.show', [
            'property' => $property,
            'relatedProperties' => $relatedProperties,
        ]);
    }

    /**
     * 2.7 Show edit form pre-populated with existing listing data (owner only).
     */
    public function edit(Property $property): View
    {
        Gate::authorize('update', $property);

        return view('properties.edit', [
            'property' => $property,
            'propertyTypes' => Property::TYPES,
        ]);
    }

    /**
     * 2.7 Validate and update an existing real estate listing (owner only).
     */
    public function update(UpdatePropertyRequest $request, Property $property): RedirectResponse
    {
        Gate::authorize('update', $property);

        $validated = $request->validated();
        unset($validated['property_image']);

        if ($request->hasFile('property_image')) {
            $newImagePath = $request->file('property_image')->store('properties', 'public');
            $this->deleteStoredImageIfUnshared($property->property_image);
            $validated['property_image'] = $newImagePath;
        }

        $property->update($validated);

        return redirect()
            ->route('properties.show', $property)
            ->with('status', 'Your property listing has been updated successfully.');
    }

    /**
     * 2.8 Delete a property listing belonging to the logged-in user (owner only).
     */
    public function destroy(Property $property): RedirectResponse
    {
        Gate::authorize('delete', $property);

        $this->deleteStoredImageIfUnshared($property->property_image);
        $property->delete();

        return redirect()
            ->route('properties.my')
            ->with('status', 'Property advertisement deleted permanently.');
    }

    /**
     * Stream property image from storage (automatic fallback if storage symlink is absent).
     */
    public function image(Property $property): BinaryFileResponse
    {
        Gate::authorize('view', $property);

        $relativePath = ltrim((string) $property->property_image, '/\\');

        if ($relativePath !== '' && Storage::disk('public')->exists($relativePath)) {
            return response()->file(Storage::disk('public')->path($relativePath));
        }

        $seedFallback = database_path('seeders/assets/' . basename($relativePath));
        if (is_file($seedFallback)) {
            return response()->file($seedFallback);
        }

        abort(404);
    }

    /**
     * Delete old uploaded image from public disk while keeping shared demo seed assets intact.
     */
    private function deleteStoredImageIfUnshared(?string $path): void
    {
        if (! $path || in_array($path, self::SEED_IMAGES, true)) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
