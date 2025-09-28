<?php
namespace App\Repositories;

use App\Models\Payment;
use App\Models\Order;

class PaymentRepository
{
    public function listForOrder(Order $order, $perPage = 10)
    {
        return $order->payments()->paginate($perPage);
    }

    public function all($perPage = 20)
    {
        return Payment::with('order')->paginate($perPage);
    }
}
