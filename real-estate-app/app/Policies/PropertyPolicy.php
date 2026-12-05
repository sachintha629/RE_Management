<?php

namespace App\Policies;

use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    /**
     * All authenticated users may browse the marketplace of published listings.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * All authenticated users may view full details of any property listing.
     */
    public function view(User $user, Property $property): bool
    {
        return true;
    }

    /**
     * Any authenticated user may publish a new real estate advertisement.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Only the user who published the listing is authorized to update it.
     */
    public function update(User $user, Property $property): bool
    {
        return (int) $user->id === (int) $property->user_id;
    }

    /**
     * Only the user who published the listing is authorized to delete it.
     */
    public function delete(User $user, Property $property): bool
    {
        return (int) $user->id === (int) $property->user_id;
    }
}
