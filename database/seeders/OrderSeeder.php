<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        foreach ($users as $user) {
            Order::factory()->count(rand(1, 3))->create([
                'user_id' => $user->id,
                'status' => 'pending',
            ])->each(function ($order) {
                $order->products()->createMany(
                    \App\Models\OrderProduct::factory()->count(rand(1, 5))->make()->toArray()
                );
            });
        }
    }
}