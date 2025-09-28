<?php
namespace App\Services;

class CreditCardGateway implements PaymentGatewayInterface
{
    public function process(array $payload): array
    {
        $simulate = $payload['simulate_success'] ?? null;
        $success = $simulate === null ? true : (bool)$simulate;

        return [
            'success' => $success,
            'transaction_reference' => $success ? 'cc_' . uniqid() : null,
            'message' => $success ? 'Credit card processed' : 'Credit card declined',
            'meta' => ['gateway' => 'credit_card'],
        ];
    }
}
