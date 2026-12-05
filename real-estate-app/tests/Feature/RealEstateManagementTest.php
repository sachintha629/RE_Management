<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RealEstateManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_user_can_register_and_password_is_hashed(): void
    {
        $response = $this->post('/register', [
            'name' => 'Dilshan Silva',
            'email' => 'dilshan@example.com',
            'password' => 'SecurePass#2026',
            'password_confirmation' => 'SecurePass#2026',
        ]);

        $response->assertRedirect(route('properties.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'dilshan@example.com')->firstOrFail();
        $this->assertNotEquals('SecurePass#2026', $user->password);
        $this->assertTrue(Hash::check('SecurePass#2026', $user->password));
    }

    public function test_cannot_register_with_existing_email_address(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Duplicate User',
            'email' => 'existing@example.com',
            'password' => 'SecurePass#2026',
            'password_confirmation' => 'SecurePass#2026',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_login_with_valid_credentials_and_fails_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => Hash::make('CorrectHorse88'),
        ]);

        // Invalid password attempt
        $badResponse = $this->from('/login')->post('/login', [
            'email' => 'member@example.com',
            'password' => 'WrongPassword99',
        ]);

        $badResponse->assertRedirect('/login');
        $badResponse->assertSessionHasErrors('email');
        $this->assertGuest();

        // Valid login attempt
        $goodResponse = $this->post('/login', [
            'email' => 'member@example.com',
            'password' => 'CorrectHorse88',
        ]);

        $goodResponse->assertRedirect(route('properties.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_logout_and_cannot_access_protected_pages_afterwards(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get('/properties')->assertRedirect(route('login'));
        $this->get('/my-listings')->assertRedirect(route('login'));
    }

    public function test_unauthenticated_users_cannot_access_protected_routes(): void
    {
        $property = Property::factory()->create();

        $this->get('/properties')->assertRedirect(route('login'));
        $this->get('/my-listings')->assertRedirect(route('login'));
        $this->get('/properties/create')->assertRedirect(route('login'));
        $this->post('/properties', [])->assertRedirect(route('login'));
        $this->get("/properties/{$property->id}")->assertRedirect(route('login'));
        $this->get("/properties/{$property->id}/edit")->assertRedirect(route('login'));
        $this->put("/properties/{$property->id}", [])->assertRedirect(route('login'));
        $this->delete("/properties/{$property->id}")->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_property_listing_and_mass_assignment_is_protected(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $tempImage = tempnam(sys_get_temp_dir(), 'prop_') . '.jpg';
        copy(database_path('seeders/assets/sample-villa.jpg'), $tempImage);
        $uploadedPhoto = new UploadedFile($tempImage, 'oceanfront.jpg', 'image/jpeg', null, true);

        $response = $this->actingAs($owner)->post('/properties', [
            'user_id' => $otherUser->id, // Attempted mass-assignment injection must be ignored
            'title' => 'Mount Lavinia Oceanfront Residence',
            'property_type' => 'House',
            'property_image' => $uploadedPhoto,
            'description' => 'Spacious four-bedroom coastal residence with direct sunset views over the Indian Ocean and landscaped garden.',
            'location' => '14 Hotel Road, Mount Lavinia',
            'price' => 82500000,
            'contact_number' => '+94 77 555 1234',
            'listing_date' => '2026-11-15',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'area_sqft' => 3100,
        ]);

        $property = Property::where('title', 'Mount Lavinia Oceanfront Residence')->firstOrFail();

        $response->assertRedirect(route('properties.show', $property));
        $this->assertEquals($owner->id, $property->user_id);
        Storage::disk('public')->assertExists($property->property_image);
    }

    public function test_all_listings_shows_every_users_properties_while_my_listings_shows_only_own(): void
    {
        $alice = User::factory()->create(['name' => 'Alice Perera']);
        $bob = User::factory()->create(['name' => 'Bob Fernando']);

        Property::factory()->create([
            'user_id' => $alice->id,
            'title' => 'Alice Kandy Villa',
        ]);
        Property::factory()->create([
            'user_id' => $bob->id,
            'title' => 'Bob Galle Apartment',
        ]);

        $allResponse = $this->actingAs($alice)->get('/properties');
        $allResponse->assertOk();
        $allResponse->assertSeeText('Alice Kandy Villa');
        $allResponse->assertSeeText('Bob Galle Apartment');
        $allResponse->assertSeeText('Bob Fernando');

        $myResponse = $this->actingAs($alice)->get('/my-listings');
        $myResponse->assertOk();
        $myResponse->assertSeeText('Alice Kandy Villa');
        $myResponse->assertDontSeeText('Bob Galle Apartment');
    }

    public function test_owner_can_update_and_delete_own_property_listing(): void
    {
        $owner = User::factory()->create();
        $property = Property::factory()->create([
            'user_id' => $owner->id,
            'title' => 'Original Kotte House',
            'price' => 42000000,
        ]);

        $updateResponse = $this->actingAs($owner)->put("/properties/{$property->id}", [
            'title' => 'Updated Kotte Luxury House',
            'property_type' => 'House',
            'description' => 'Updated detailed architectural description exceeding twenty characters easily.',
            'location' => '88 Pagoda Road, Nugegoda',
            'price' => 46500000,
            'contact_number' => '+94 71 222 9988',
            'listing_date' => '2026-11-19',
            'bedrooms' => 4,
            'bathrooms' => 3,
            'area_sqft' => 2600,
        ]);

        $updateResponse->assertRedirect(route('properties.show', $property));
        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Updated Kotte Luxury House',
            'price' => 46500000,
        ]);

        $deleteResponse = $this->actingAs($owner)->delete("/properties/{$property->id}");
        $deleteResponse->assertRedirect(route('properties.my'));
        $this->assertDatabaseMissing('properties', ['id' => $property->id]);
    }

    public function test_user_cannot_edit_update_or_delete_another_users_property_listing(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $property = Property::factory()->create([
            'user_id' => $owner->id,
            'title' => 'Protected Colombo Penthouse',
        ]);

        $this->actingAs($intruder)
            ->get("/properties/{$property->id}/edit")
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put("/properties/{$property->id}", [
                'title' => 'Hijacked Title',
                'property_type' => 'Apartment',
                'description' => 'Attempted unauthorized modification of another user property listing.',
                'location' => 'Colombo 03',
                'price' => 1000,
                'contact_number' => '+94 77 000 0000',
                'listing_date' => '2026-11-20',
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete("/properties/{$property->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('properties', [
            'id' => $property->id,
            'title' => 'Protected Colombo Penthouse',
            'user_id' => $owner->id,
        ]);
    }
}
