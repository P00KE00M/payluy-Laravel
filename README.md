# PayLuy Laravel SDK

**Official PHP Laravel SDK for PAYLUY KHQR Payment API**

Integrate PAYLUY KHQR payments into your Laravel applications.

[Website](https://payluy.sbs) · [API Docs](https://payluy.sbs/docs)

## Installation

```bash
composer require payluy/khqr
```

Publish config:

```bash
php artisan vendor:publish --tag=payluy-config
```

Configuration

Add to .env:

```env
PAYLUY_API_KEY=your_api_key_here
PAYLUY_BASE_URL=https://api.payluy.sbs
PAYLUY_CURRENCY=USD
```

Usage

Using Facade

```php
use PayLuy\Khqr\Facades\PayLuy;

$result = PayLuy::createPayment(10.50, 'USD', false, 'ORDER-123');
```

Using Helper

```php
$result = payluy()->createPayment(10.50, 'USD');
```

Using Dependency Injection

```php
use PayLuy\Khqr\PayLuyClient;

public function __construct(private PayLuyClient $payluy) {}

$this->payluy->createPayment(10.50, 'USD', tranId: 'ORDER-123');
```

Check Payment Status

```php
$status = PayLuy::getStatus('ORDER-123');
```

Wait for Payment

```php
$result = PayLuy::waitForPayment('ORDER-123', interval: 3, timeout: 300);

if ($result['status'] === 'paid') {
    // Payment confirmed
}
```

Features

· ✅ Create KHQR payment sessions
· ✅ USD & KHR currency support
· ✅ Check transaction status
· ✅ Wait for payment confirmation
· ✅ Custom transaction IDs
· ✅ Laravel Facade + Helper + DI
· ✅ Auto-discovery service provider
· ✅ Custom exceptions

Requirements

· PHP 8.1+
· Laravel 12+

License

MIT
