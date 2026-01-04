<?php

declare(strict_types=1);

namespace Anish\Khalti\DTOs;

use Anish\Khalti\Contracts\BasePaymentResponse;

class KhaltiPaymentResponseDTO extends BasePaymentResponse
{
    public function redirect(): never
    {
        header('Location: ' . $this->data['payment_url']);
        exit();
    }

    public function getRedirectUrl(): string
    {
        return $this->data['payment_url'];
    }

    public function getPidx(): string
    {
        return $this->data['pidx'];
    }
}

