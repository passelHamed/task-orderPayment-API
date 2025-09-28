<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user, 'api');

        $this->order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed',
        ]);
    }

    public function test_user_can_pay_for_order_with_credit_card(): void
    {
        $payload = [
            'payment_method' => 'credit_card',
        ];

        $response = $this->postJson("/api/orders/{$this->order->id}/payments", $payload);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'order_id',
                        'payment_method',
                        'status',
                        'transaction_reference',
                        'meta',
                        'message',
                        'created_at'
                    ]
                ])
                ->assertJsonFragment([
                    'status' => 'successful',
                    'payment_method' => 'credit_card',
                ]);
    }

    public function test_user_can_pay_for_order_with_paypal(): void
    {
        $payload = [
            'payment_method' => 'paypal',
        ];

        $response = $this->postJson("/api/orders/{$this->order->id}/payments", $payload);

        $response->assertStatus(201)
                ->assertJsonFragment([
                    'status' => 'successful',
                    'payment_method' => 'paypal',
                ]);
    }
}