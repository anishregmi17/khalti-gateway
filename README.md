# Anish Khalti Payment Gateway

A standalone PHP package for integrating Khalti payment gateway into your PHP applications.

## Installation

```bash
composer require anish/khalti
```

## Requirements

-   PHP 8.1 or higher
-   cURL extension
-   OpenSSL extension
-   JSON extension

## Usage

### 1. Initialize Khalti

```php
use Anish\Khalti\Khalti;

$khalti = new Khalti(
    secretKey: 'your-secret-key',
    environment: 'test', // or 'live'
);
```

### 2. Initiate a Payment

```php
$response = $khalti->payment([
    'return_url' => 'https://example.com/success',
    'website_url' => 'https://example.com/failure',
    'amount' => 100, // in Rs. (will be converted to paisa automatically)
    'purchase_order_id' => 'ORDER-123',
    'purchase_order_name' => 'Order #123',
]);

// Get payment index (pidx) before redirecting
$pidx = $response->getPidx();

// Redirect user to Khalti payment page
$response->redirect();
```

### 3. Optional Parameters

You can include additional customer and product information:

```php
$response = $khalti->payment([
    'return_url' => 'https://example.com/success',
    'website_url' => 'https://example.com/failure',
    'amount' => 100,
    'purchase_order_id' => 'ORDER-123',
    'purchase_order_name' => 'Order #123',
    'customer_info' => [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone' => '9800000000',
    ],
    'amount_breakdown' => [
        ['label' => 'Subtotal', 'amount' => 90],
        ['label' => 'VAT', 'amount' => 10],
    ],
    'product_details' => [
        [
            'identity' => 'PROD-001',
            'name' => 'Product Name',
            'total_price' => 100,
            'quantity' => 1,
            'unit_price' => 100,
        ],
    ],
]);
```

### 4. Verify a Payment

After the user completes payment, Khalti will redirect back to your `return_url` with a `pidx` parameter. Use this to verify the payment:

```php
$pidx = $_GET['pidx']; // Get pidx from the redirect URL

$verifyResponse = $khalti->verify([
    'pidx' => $pidx,
]);

if ($verifyResponse->isSuccess()) {
    echo 'Payment Successful!';
    echo 'Transaction ID: ' . $verifyResponse->getTransactionId();
    echo 'Amount: Rs ' . $verifyResponse->getTotalAmount();
} else {
    echo 'Payment Failed';
}
```

### 5. Response Methods

The verify response provides several useful methods:

```php
// Payment status
$verifyResponse->isSuccess();        // true if completed
$verifyResponse->isFailure();        // true if failed
$verifyResponse->isPending();       // true if pending
$verifyResponse->isInitiated();     // true if initiated
$verifyResponse->isExpired();       // true if expired
$verifyResponse->isCancelled();     // true if cancelled
$verifyResponse->isRefunded();      // true if refunded
$verifyResponse->isPartiallyRefunded(); // true if partially refunded

// Amount information
$verifyResponse->getTotalAmount();      // Amount in Rs (float)
$verifyResponse->getTotalAmountInPaisa(); // Amount in paisa (int)
$verifyResponse->getFee();              // Fee in Rs (float)
$verifyResponse->getFeeInPaisa();      // Fee in paisa (int)

// Transaction information
$verifyResponse->getTransactionId();     // Transaction ID
$verifyResponse->getPidx();             // Payment index
$verifyResponse->getStatus();            // Current status

// Data access
$verifyResponse->toArray();              // Full response as array
$verifyResponse->toJson();              // Full response as JSON
```

### 6. Refund a Payment

#### Full Refund

```php
$response = $khalti->refund([
    'transaction_id' => 'your-transaction-id',
]);
```

#### Partial Refund

```php
$response = $khalti->refund([
    'transaction_id' => 'your-transaction-id',
    'amount' => 50, // in Rs.
]);
```

#### Bank Refund (requires mobile number)

```php
$response = $khalti->refund([
    'transaction_id' => 'your-transaction-id',
    'mobile' => '9800000000',
]);
```

### 7. Get Bank List

```php
// Get list of banks for e-banking
$banks = $khalti->getBankList('ebanking');

// Get list of banks for mobile checkout
$banks = $khalti->getBankList('mobilecheckout');
```

## Complete Example

```php
<?php

require 'vendor/autoload.php';

use Anish\Khalti\Khalti;

// Initialize Khalti
$khalti = new Khalti(
    secretKey: 'your-secret-key',
    environment: 'test'
);

// Initiate payment
try {
    $response = $khalti->payment([
        'return_url' => 'https://example.com/payment/success',
        'website_url' => 'https://example.com/payment/failure',
        'amount' => 100,
        'purchase_order_id' => 'ORDER-' . time(),
        'purchase_order_name' => 'Test Order',
    ]);

    // Store pidx in session or database for verification
    session_start();
    $_SESSION['khalti_pidx'] = $response->getPidx();

    // Redirect to Khalti
    $response->redirect();
} catch (\Anish\Khalti\Exceptions\InvalidPayloadException $e) {
    echo 'Error: ' . $e->getMessage();
}
```

## Error Handling

The package throws `InvalidPayloadException` for validation errors and `HttpClientException` for HTTP/network errors:

```php
use Anish\Khalti\Exceptions\InvalidPayloadException;
use Anish\Khalti\Exceptions\HttpClientException;

try {
    $response = $khalti->payment([...]);
} catch (InvalidPayloadException $e) {
    // Handle validation errors
    echo 'Validation Error: ' . $e->getMessage();
} catch (HttpClientException $e) {
    // Handle HTTP/network errors
    echo 'Network Error: ' . $e->getMessage();
}
```

## Environment Variables

For production, use environment variables:

```php
$khalti = new Khalti(
    secretKey: $_ENV['KHALTI_SECRET_KEY'],
    environment: $_ENV['KHALTI_ENVIRONMENT'] ?? 'test'
);
```

## Testing

For testing, you can use Khalti's test secret key. Register at [Khalti Developer Portal](https://khalti.com/merchant/) to get your test credentials.

## Documentation

For detailed API specifications and guidelines, refer to the [Official Khalti Documentation](https://docs.khalti.com/).

## License

MIT License

## Author

anishregmi17 - anishregminaglibang@gmail.com
