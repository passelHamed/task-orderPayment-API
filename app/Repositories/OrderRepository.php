<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderProduct;
use Illuminate\Support\Facades\DB;
use App\Exceptions\OrderDeletionException;

class OrderRepository
{
    public function all(array $filters = [])
    {
        return Order::with('products')
            ->when(isset($filters['status']), fn($q) => $q->where('status', $filters['status']))
            ->when(isset($filters['product_name']), function ($q) use ($filters) {
                $q->whereHas('products', function ($query) use ($filters) {
                    $query->where('product_name', 'like', '%' . $filters['product_name'] . '%');
                });
            })
            ->paginate(10);
    }

    public function store(array $data, string $userId): Order
    {
        return DB::transaction(function () use ($data, $userId) {
            $order = Order::create([
                'user_id' => $userId,
                'status' => 'pending',
                'total'  => 0,
            ]);

            $this->syncProducts($order, $data['products'] ?? []);

            return $order->load('products');
        });
    }

    public function update(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            if (isset($data['status'])) {
                $order->update(['status' => $data['status']]);
            }

            if (!empty($data['products'])) {
                $order->products()->delete();
                $this->syncProducts($order, $data['products']);
            }

            return $order->load('products');
        });
    }

    public function delete(Order $order): bool
    {
        if ($order->payments()->exists()) {
            throw new OrderDeletionException("Order has associated payments and cannot be deleted.");
        }

        return $order->delete();
    }

    private function syncProducts(Order $order, array $products): void
    {
        $total = 0;

        foreach ($products as $p) {
            $subtotal = $p['quantity'] * $p['price'];

            $order->products()->create([
                'product_name' => $p['product_name'],
                'quantity'     => $p['quantity'],
                'price'        => $p['price'],
                'subtotal'     => $subtotal,
            ]);

            $total += $subtotal;
        }

        $order->update(['total' => $total]);
    }
}
