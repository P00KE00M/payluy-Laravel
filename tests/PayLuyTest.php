<?php

namespace PayLuy\Khqr\Tests;

use Orchestra\Testbench\TestCase;
use PayLuy\Khqr\Exceptions\ValidationException;
use PayLuy\Khqr\PayLuyClient;
use PayLuy\Khqr\PayLuyServiceProvider;

class PayLuyTest extends TestCase
{
    protected function getPackageProviders($app): array
    {
        return [PayLuyServiceProvider::class];
    }

    public function test_client_requires_api_key(): void
    {
        $this->expectException(\PayLuy\Khqr\Exceptions\AuthException::class);
        new PayLuyClient('');
    }

    public function test_create_payment_validates_amount(): void
    {
        $client = new PayLuyClient('test-key');
        $this->expectException(ValidationException::class);
        $client->createPayment(-5);
    }

    public function test_create_payment_validates_currency(): void
    {
        $client = new PayLuyClient('test-key');
        $this->expectException(ValidationException::class);
        $client->createPayment(10, 'EUR');
    }

    public function test_service_provider_registers_singleton(): void
    {
        config()->set('payluy.api_key', 'test-key');
        $this->assertInstanceOf(PayLuyClient::class, app('payluy'));
    }
}
