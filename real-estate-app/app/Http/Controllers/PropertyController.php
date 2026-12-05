<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PropertyController extends Controller
{
    /**
     * Display all real estate listings published by all registered users.
     */
    public function index(Request $request): View
    {
        $query = Property::with('user');
        $this->applyFilters($query, $request);

        $properties = $query->paginate(9)->withQueryString();

        return view('properties.index', [
            'properties' => $properties,
            'filters' => $request->only(['search', 'type', 'min_price', 'max_price', 'sort']),
            'propertyTypes' => Property::TYPES,
            'totalMarketplaceCount' => Property::count(),
            'myListingsCount' => $request->user()->properties()->count(),
        ]);
    }

    /**
     * Display only the real estate listings published by the currently logged-in user.
     */
    public function myListings(Request $request): View
    {
        $userProperties = $request->user()->properties();
        $totalOwned = (clone $userProperties)->count();
        $totalPortfolioValue = (float) (clone $userProperties)->sum('price');

        $query = Property::with('user')->where('user_id', $request->user()->id);
        $this->applyFilters($query, $request);

        $properties = $query->paginate(9)->withQueryString();

        return view('properties.my-listings', [
            'properties' => $properties,
            'filters' => $request->only(['search', 'type', 'sort']),
            'propertyTypes' => Property::TYPES,
            'totalOwned' => $totalOwned,
            'totalPortfolioValue' => $totalPortfolioValue,
        ]);
    }

    /**
     * Show the form to create a new property listing.
     */
    public function create(): View
    {
        return view('properties.create', [
            'propertyTypes' => Property::TYPES,
        ]);
    }

    /**
     * Validate and save a new property listing linked to the logged-in user.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProperty($request, true);
        $validated['property_image'] = $request->file('property_image')->store('properties', 'public');

        $property = $request->user()->properties()->create($validated);

        return redirect()
            ->route('properties.show', $property)
            ->with('status', 'Your property advertisement has been published.');
    }

    /**
     * Show full details of a single property listing.
     */
    public function show(Property $property): View
    {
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
     * Show the edit form for a property belonging to the logged-in user.
     */
    public function edit(Property $property): View
    {
        $this->authorizeOwner($property);

        return view('properties.edit', [
            'property' => $property,
            'propertyTypes' => Property::TYPES,
        ]);
    }

    /**
     * Validate and update a property belonging to the logged-in user.
     */
    public function update(Request $request, Property $property): RedirectResponse
    {
        $this->authorizeOwner($property);

        $validated = $this->validateProperty($request, false);
        unset($validated['property_image']);

        if ($request->hasFile('property_image')) {
            $this->deleteOldImage($property->property_image);
            $validated['property_image'] = $request->file('property_image')->store('properties', 'public');
        }

        $property->update($validated);

        return redirect()
            ->route('properties.show', $property)
            ->with('status', 'Your property listing has been updated.');
    }

    /**
     * Delete a property belonging to the logged-in user.
     */
    public function destroy(Property $property): RedirectResponse
    {
        $this->authorizeOwner($property);

        $this->deleteOldImage($property->property_image);
        $property->delete();

        return redirect()
            ->route('properties.my')
            ->with('status', 'Property advertisement deleted permanently.');
    }

    /**
     * Serve property images from storage (or seeder assets fallback if storage link is missing).
     */
    public function image(Property $property): BinaryFileResponse
    {
        $path = ltrim((string) $property->property_image, '/\\');

        if ($path !== '' && Storage::disk('public')->exists($path)) {
            return response()->file(Storage::disk('public')->path($path));
        }

        $seedPath = database_path('seeders/assets/' . basename($path));
        if (is_file($seedPath)) {
            return response()->file($seedPath);
        }

        abort(404);
    }

    /**
     * Ensure only the user who created the property can edit or delete it.
     */
    private function authorizeOwner(Property $property): void
    {
        if ((int) $property->user_id !== (int) auth()->id()) {
            abort(403, 'You are not allowed to edit or delete another user\'s listing.');
        }
    }

    /**
     * Shared validation rules for creating and updating property listings.
     *
     * @return array<string, mixed>
     */
    private function validateProperty(Request $request, bool $imageRequired): array
    {
        $imageRule = $imageRequired ? 'required' : 'nullable';

        return $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'property_type' => ['required', 'string', Rule::in(Property::TYPES)],
            'property_image' => [$imageRule, 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'location' => ['required', 'string', 'min:4', 'max:255'],
            'price' => ['required', 'numeric', 'min:1', 'max:999999999999.99'],
            'contact_number' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'listing_date' => ['required', 'date'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'area_sqft' => ['nullable', 'integer', 'min:50', 'max:1000000'],
        ]);
    }

    /**
     * Apply search, category, price, and sort filters to a property query.
     */
    private function applyFilters(Builder $query, Request $request): void
    {
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function (Builder $q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && in_array($request->input('type'), Property::TYPES, true)) {
            $query->where('property_type', $request->input('type'));
        }

        if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        $sort = $request->input('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc')->orderBy('id', 'desc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc')->orderBy('id', 'desc');
        } elseif ($sort === 'oldest') {
            $query->orderBy('listing_date', 'asc')->orderBy('id', 'asc');
        } else {
            $query->orderBy('listing_date', 'desc')->orderBy('id', 'desc');
        }
    }

    /**
     * Remove old uploaded photo from storage while keeping shared demo seed photos.
     */
    private function deleteOldImage(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (is_file(database_path('seeders/assets/' . basename($path)))) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
