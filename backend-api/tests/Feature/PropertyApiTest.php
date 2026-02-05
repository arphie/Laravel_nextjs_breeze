<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PropertyApiTest extends TestCase
{
    use WithFaker;

    /**
     * A test to ensure a property can be created via the API.
     */
    public function test_can_create_property(): void
    {
        $user = User::factory()->create();

        $propertyData = [
            'address' => $this->faker->address,
            'asset_type' => 'Single-Family Home',
            'condition' => 'Excellent',
            'features' => [
                'bedrooms' => 4,
                'bathrooms' => 3,
                'garage' => true,
            ],
            'financials' => [
                'purchase_price' => 500000,
                'monthly_rent' => 2500,
            ],
        ];

        $response = $this->actingAs($user)->postJson('/api/properties', $propertyData);

        $response->assertStatus(201)
            ->assertJsonFragment([
                'address' => $propertyData['address'],
                'asset_type' => $propertyData['asset_type'],
                'condition' => $propertyData['condition'],
                'features' => $propertyData['features'],
                'financials' => $propertyData['financials'],
            ]);

        $this->assertDatabaseHas('properties', ['address' => $propertyData['address'], 'owner_id' => $user->id]);
    }
}
