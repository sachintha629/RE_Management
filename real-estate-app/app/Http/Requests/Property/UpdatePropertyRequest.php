<?php

namespace App\Http\Requests\Property;

use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Property|null $property */
        $property = $this->route('property');

        return $this->user() !== null
            && $property instanceof Property
            && $this->user()->can('update', $property);
    }

    protected function prepareForValidation(): void
    {
        /** @var Property|null $property */
        $property = $this->route('property');

        $this->merge([
            'property_type' => $this->input('property_type') ?: ($property?->property_type ?? 'House'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'property_type' => ['required', 'string', Rule::in(Property::TYPES)],
            'property_image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'location' => ['required', 'string', 'min:4', 'max:255'],
            'price' => ['required', 'numeric', 'min:1', 'max:999999999999.99'],
            'contact_number' => ['required', 'string', 'min:7', 'max:30', 'regex:/^[0-9+\-\s()]+$/'],
            'listing_date' => ['required', 'date'],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'bathrooms' => ['nullable', 'integer', 'min:0', 'max:30'],
            'area_sqft' => ['nullable', 'integer', 'min:50', 'max:1000000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a descriptive property title.',
            'property_image.image' => 'The uploaded file must be a valid image (JPG, PNG, or WebP).',
            'property_image.max' => 'The property image must not exceed 5 MB.',
            'description.min' => 'Please provide at least 20 characters describing the property.',
            'price.min' => 'Please enter a valid positive price.',
            'contact_number.regex' => 'Contact number may only contain digits, spaces, +, -, and parentheses.',
            'listing_date.required' => 'Please select the listing date.',
        ];
    }
}
