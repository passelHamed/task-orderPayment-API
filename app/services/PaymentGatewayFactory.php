<?php
namespace App\Services;

use InvalidArgumentException;

class PaymentGatewayFactory
{
    public static function make(string $method): PaymentGatewayInterface
    {
        return match (strtolower($method)) {
            'credit_card' => new CreditCardGateway(),
            'paypal'      => new PaypalGateway(),
            default       => throw new InvalidArgumentException("Payment method [{$method}] not supported"),
        };
    }
}
