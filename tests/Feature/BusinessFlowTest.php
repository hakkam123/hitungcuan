<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_the_first_business(): void
    {
        $response = $this->post('/daftar', [
            'username' => 'Hakkam',
            'business_name' => 'Dapur Cuan',
            'email' => 'hakkam@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('businesses', ['name' => 'Dapur Cuan']);
        $this->assertAuthenticated();
    }

    public function test_free_user_cannot_create_a_second_business(): void
    {
        $user = User::factory()->create();
        $business = $user->businesses()->create(['name' => 'Usaha Pertama']);

        $response = $this->actingAs($user)
            ->withSession(['business_id' => $business->id])
            ->post('/usaha', ['name' => 'Usaha Kedua']);

        $response->assertRedirect('/premium');
        $this->assertDatabaseMissing('businesses', ['name' => 'Usaha Kedua']);
    }

    public function test_premium_user_can_create_a_second_business(): void
    {
        $user = User::factory()->create([
            'account_tier' => 'premium',
            'premium_until' => now()->addMonth(),
        ]);
        $business = $user->businesses()->create(['name' => 'Usaha Pertama']);

        $response = $this->actingAs($user)
            ->withSession(['business_id' => $business->id])
            ->post('/usaha', ['name' => 'Usaha Kedua']);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('businesses', [
            'user_id' => $user->id,
            'name' => 'Usaha Kedua',
        ]);
    }
}
