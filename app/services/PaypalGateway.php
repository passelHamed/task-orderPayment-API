<?php
namespace App\Services;

class PaypalGateway implements PaymentGatewayInterface
{
    public function process(array $payload): array
    {
        $simulate = $payload['simulate_success'] ?? null;
        $success = $simulate === null ? true : (bool)$simulate;

        return [
            'success' => $success,
            'transaction_reference' => $success ? 'pp_' . uniqid() : null,
            'message' => $success ? 'PayPal processed' : 'PayPal failed',
            'meta' => ['gateway' => 'paypal'],
        ];
    }
}
