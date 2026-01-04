<?php

declare(strict_types=1);

namespace Anish\Khalti\Contracts;

interface PaymentGatewayInterface
{
    public function payment(array $data);
    public function verify(array $data): BasePaymentVerifyResponse;
}

