<?php

namespace App\Services;

interface PaymentGatewayInterface
{
    public function process(array $payload): array;
}
