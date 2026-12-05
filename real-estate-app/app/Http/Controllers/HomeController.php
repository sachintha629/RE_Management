<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the CeylonNest Real Estate welcome page with live marketplace counts.
     */
    public function index(): View
    {
        return view('welcome', [
            'listingCount' => Schema::hasTable('properties') ? Property::count() : 0,
            'memberCount' => Schema::hasTable('users') ? User::count() : 0,
            'propertyTypes' => Property::TYPES,
        ]);
    }
}
