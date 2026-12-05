<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    protected $model = Property::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'property_type' => fake()->randomElement(Property::TYPES),
            'property_image' => 'properties/sample-villa.jpg',
            'description' => fake()->paragraphs(2, true),
            'location' => fake()->streetAddress() . ', Colombo, Sri Lanka',
            'price' => fake()->randomFloat(2, 5500000, 125000000),
            'contact_number' => '+94 77 ' . fake()->numerify('### ####'),
            'listing_date' => fake()->dateTimeBetween('-30 days', 'now')->format('Y-m-d'),
            'bedrooms' => fake()->numberBetween(2, 5),
            'bathrooms' => fake()->numberBetween(1, 4),
            'area_sqft' => fake()->numberBetween(1100, 4800),
        ];
    }
}
