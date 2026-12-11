<?php

namespace PayLuy\Khqr\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array createPayment(float $amount, string $currency = 'USD', bool $pluginJs = false, ?string $tranId = null)
 * @method static array getStatus(string $tranId)
 * @method static array waitForPayment(string $tranId, int $interval = 3, int $timeout = 300)
 * @method static string getBaseUrl()
 *
 * @see \PayLuy\Khqr\PayLuyClient
 */
class PayLuy extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'payluy';
    }
}
