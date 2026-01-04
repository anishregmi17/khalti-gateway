<?php

declare(strict_types=1);

namespace Anish\Khalti\Contracts;

abstract class BasePaymentGateway implements PaymentGatewayInterface
{
    public function __construct(protected readonly HttpClientInterface $httpClient) {}
}

