<?php
namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use App\Services\ApiResponse;
use Throwable;

class PaymentService
{
    public function process(Order $order, array $payload): Payment
    {
        if ($order->status !== 'confirmed') {
            throw new \InvalidArgumentException('Payments can only be processed for orders with status "confirmed".');
        }

        return DB::transaction(function () use ($order, $payload) {
            $payment = Payment::create([
                'order_id' => $order->id,
                'payment_method' => $payload['payment_method'],
                'status' => 'pending',
                'transaction_reference' => null,
                'meta' => $payload['meta'] ?? null,
                'message' => null,
            ]);

            $gateway = PaymentGatewayFactory::make($payload['payment_method']);
            $result = $gateway->process($payload);

            $payment->status = $result['success'] ? 'successful' : 'failed';
            $payment->transaction_reference = $result['transaction_reference'] ?? null;
            $payment->message = $result['message'] ?? null;
            $payment->meta = array_merge($payment->meta ?? [], $result['meta'] ?? []);
            $payment->save();

            return $payment;
        });
    }
}
