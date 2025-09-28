<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user, 'api');
    }

    /** @test */
    public function user_can_create_order_with_products()
    {
        $payload = [
            'products' => [
                ['product_name' => 'Laptop', 'quantity' => 2, 'price' => 1000],
                ['product_name' => 'Mouse',  'quantity' => 3, 'price' => 50],
            ],
        ];

        $response = $this->postJson('/api/orders', $payload);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'user_id',
                        'total',
                        'status',
                        'products' => [
                            ['id', 'order_id', 'product_name', 'quantity', 'price', 'subtotal']
                        ],
                    ],
                ]);

        $data = $response->json('data');
        $this->assertEquals($this->user->id, $data['user_id']);
        $this->assertEquals(2*1000 + 3*50, $data['total']);
        $this->assertCount(2, $data['products']);
    }

    /** @test */
    public function user_can_view_their_orders_with_products()
    {
        $order = Order::factory()->create(['user_id' => $this->user->id]);
        OrderProduct::factory()->count(2)->create(['order_id' => $order->id]);

        $response = $this->getJson('/api/orders');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'data' => [
                            [
                                'id',
                                'user_id',
                                'total',
                                'status',
                                'products'
                            ]
                        ]
                    ]
                ]);

        $orders = $response->json('data.data');
        $this->assertCount(1, $orders);
        $this->assertCount(2, $orders[0]['products']);
    }

    /** @test */
    public function order_creation_fails_without_products()
    {
        $payload = [];
        $response = $this->postJson('/api/orders', $payload);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['products']);
    }
}
