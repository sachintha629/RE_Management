<?php

namespace Database\Seeders;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic Sri Lankan real estate accounts and listings.
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('properties');

        $assetDir = database_path('seeders/assets');
        if (File::isDirectory($assetDir)) {
            foreach (File::files($assetDir) as $file) {
                Storage::disk('public')->put(
                    'properties/' . $file->getFilename(),
                    File::get($file->getPathname())
                );
            }
        }

        $kavindu = User::updateOrCreate(
            ['email' => 'kavindu@ceylonnest.lk'],
            [
                'name' => 'Kavindu Perera',
                'password' => Hash::make('Password@123'),
            ]
        );

        $nethmi = User::updateOrCreate(
            ['email' => 'nethmi@ceylonnest.lk'],
            [
                'name' => 'Nethmi Jayawardena',
                'password' => Hash::make('Password@123'),
            ]
        );

        $ashan = User::updateOrCreate(
            ['email' => 'ashan@ceylonnest.lk'],
            [
                'name' => 'Ashan Fernando',
                'password' => Hash::make('Password@123'),
            ]
        );

        $listings = [
            [
                'user_id' => $kavindu->id,
                'title' => 'Cinnamon Gardens Courtyard Residence',
                'property_type' => 'House',
                'property_image' => 'properties/colombo-courtyard-house.jpg',
                'description' => 'Architect-designed two-storey residence nestled on a quiet tree-lined lane in Colombo 07. Features natural teak timber louvers, an internal tropical courtyard with reflection pond, solar net-metering, modern pantry with quartz island, maid quarters, and covered parking for three vehicles.',
                'location' => '42 Barnes Place, Colombo 07',
                'price' => 145000000.00,
                'contact_number' => '+94 77 412 8890',
                'listing_date' => '2026-11-12',
                'bedrooms' => 4,
                'bathrooms' => 4,
                'area_sqft' => 3850,
            ],
            [
                'user_id' => $kavindu->id,
                'title' => 'Skyline Harbour View Apartment at Rajagiriya',
                'property_type' => 'Apartment',
                'property_image' => 'properties/rajagiriya-skyline-apartment.jpg',
                'description' => 'Bright 18th-floor luxury apartment overlooking the Diyawanna wetlands and Colombo city skyline. Includes floor-to-ceiling double-glazed balconies, central VRV air conditioning, resident infinity pool, gymnasium, 24-hour concierge security, and backup power.',
                'location' => 'Parliament Road, Rajagiriya, Sri Jayawardenepura Kotte',
                'price' => 54000000.00,
                'contact_number' => '+94 77 412 8890',
                'listing_date' => '2026-11-18',
                'bedrooms' => 3,
                'bathrooms' => 2,
                'area_sqft' => 1720,
            ],
            [
                'user_id' => $nethmi->id,
                'title' => 'Thalpe Coastal Boutique Pool Villa',
                'property_type' => 'Villa',
                'property_image' => 'properties/thalpe-coastal-villa.jpg',
                'description' => 'Contemporary Dutch-colonial inspired coastal villa just 15 minutes south of Galle Fort. Surrounded by mature frangipani and coconut palms with a 40-foot saltwater lap pool, open-plan verandah dining pavilion, en-suite garden bedrooms, and clear Sinnakkara deed.',
                'location' => 'Matara Road, Thalpe, Galle',
                'price' => 98500000.00,
                'contact_number' => '+94 71 845 3321',
                'listing_date' => '2026-11-22',
                'bedrooms' => 4,
                'bathrooms' => 4,
                'area_sqft' => 3400,
            ],
            [
                'user_id' => $nethmi->id,
                'title' => 'Hantana Misty Ridge Residential Land Plot',
                'property_type' => 'Land',
                'property_image' => 'properties/kandy-hantana-land.jpg',
                'description' => '25-perch elevated residential land parcel with panoramic views across the Knuckles and Hantana mountain range. 20-foot carpeted access road, three-phase electricity, pipe-borne water connection, and approved municipal building plan in a serene cool-climate neighborhood.',
                'location' => '2nd Lane, Hantana Housing Scheme, Kandy',
                'price' => 28750000.00,
                'contact_number' => '+94 71 845 3321',
                'listing_date' => '2026-11-26',
                'bedrooms' => null,
                'bathrooms' => null,
                'area_sqft' => 6800,
            ],
            [
                'user_id' => $ashan->id,
                'title' => 'Pelawatte Modern Family Home with Rooftop Terrace',
                'property_type' => 'House',
                'property_image' => 'properties/pelawatte-family-home.jpg',
                'description' => 'Brand-new three-level family home located near Overseas School in Pelawatte, Battaramulla. Thoughtfully planned cross-ventilated living spaces, landscaped rear garden, upstairs family lounge, landscaped rooftop entertainment deck, and roller-shutter double garage.',
                'location' => '18 Lake Drive, Pelawatte, Battaramulla',
                'price' => 69500000.00,
                'contact_number' => '+94 76 290 5514',
                'listing_date' => '2026-12-01',
                'bedrooms' => 4,
                'bathrooms' => 3,
                'area_sqft' => 2950,
            ],
            [
                'user_id' => $ashan->id,
                'title' => 'Nawala Flagship Corner Commercial Space',
                'property_type' => 'Commercial',
                'property_image' => 'properties/nawala-commercial-hub.jpg',
                'description' => 'High-visibility three-storey commercial building with tempered glass showroom frontage on Nawala Main Road. Equipped with passenger elevator, dedicated customer parking forecourt for 8 vehicles, fiber-optic connectivity, and three-phase 60A power supply.',
                'location' => '215 Nawala Road, Nugegoda',
                'price' => 118000000.00,
                'contact_number' => '+94 76 290 5514',
                'listing_date' => '2026-12-03',
                'bedrooms' => null,
                'bathrooms' => 3,
                'area_sqft' => 4600,
            ],
        ];

        foreach ($listings as $item) {
            $userId = $item['user_id'];
            unset($item['user_id']);

            Property::updateOrCreate(
                ['title' => $item['title'], 'user_id' => $userId],
                array_merge($item, ['user_id' => $userId])
            );
        }
    }
}
