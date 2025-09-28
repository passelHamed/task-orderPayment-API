<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private array $registerPayload = [
        'name' => 'passel hamed',
        'email' => 'passelhamed50@gmail.com',
        'password' => '1234567',
        'password_confirmation' => '1234567',
    ];

    public function test_user_can_register_successfully(): void
    {
        $response = $this->postJson('/api/auth/register', $this->registerPayload);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'access_token',
                        'token_type',
                        'expires_in',
                        'user' => [
                            'id',
                            'name',
                            'email',
                        ],
                    ],
                ])
                ->assertJsonFragment([
                    'name' => $this->registerPayload['name'],
                    'email' => $this->registerPayload['email'],
                ]);
    }

    public function test_registered_user_can_login_successfully(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('password'),
        ]);

        $payload = [
            'email' => $user->email,
            'password' => 'password',
        ];

        $response = $this->postJson('/api/auth/login', $payload);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'access_token',
                        'token_type',
                        'expires_in',
                        'user' => [
                            'id',
                            'name',
                            'email',
                        ],
                    ],
                ])
                ->assertJsonFragment([
                    'email' => $user->email,
                ]);
    }
}
