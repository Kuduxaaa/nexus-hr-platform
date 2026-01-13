<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @test */
    public function user_can_login_via_api()
    {
        $response = $this->postJson('/api/v1/login', [
            'email' => 'luka@itconnect.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'user' => [
                    'id',
                    'name',
                    'role',
                    'company_id',
                ],
            ]);

        $this->assertEquals('Bearer', $response->json('token_type'));
    }

    /** @test */
    public function user_cannot_login_with_wrong_password()
    {
        $response = $this->postJson('/api/v1/login', [
            'email' => 'luka@itconnect.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function inactive_user_cannot_login()
    {
        $user = User::where('email', 'luka@itconnect.com')->first();
        $user->update(['is_active' => false]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'luka@itconnect.com',
            'password' => 'password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function user_can_logout_via_api()
    {
        $user = User::where('email', 'luka@itconnect.com')->first();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/v1/logout');

        $response->assertStatus(200)
            ->assertJson(['message' => 'Session closed']);
    }

    /** @test */
    public function authenticated_user_can_get_profile()
    {
        $user = User::where('email', 'luka@itconnect.com')->first();

        $response = $this->actingAs($user, 'sanctum')
            ->getJson('/api/v1/user');

        $response->assertStatus(200)
            ->assertJson([
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ]);
    }
}
