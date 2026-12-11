<?php

namespace PayLuy\Khqr;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\RequestException;
use PayLuy\Khqr\Exceptions\AuthException;
use PayLuy\Khqr\Exceptions\NetworkException;
use PayLuy\Khqr\Exceptions\PayLuyException;
use PayLuy\Khqr\Exceptions\ValidationException;

class PayLuyClient
{
    protected Client $http;
    protected string $apiKey;
    protected string $baseUrl;
    protected int $timeout;

    public function __construct(string $apiKey, string $baseUrl = 'https://api.payluy.sbs', int $timeout = 15)
    {
        if (empty($apiKey)) {
            throw new AuthException('API key is required');
        }

        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;

        $this->http = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => $this->timeout,
            'headers' => [
                'x-api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    /**
     * Send HTTP request to PAYLUY API.
     */
    protected function request(string $method, string $path, ?array $data = null): array
    {
        try {
            $options = [];
            if ($data !== null) {
                $options['json'] = $data;
            }

            $response = $this->http->request($method, $path, $options);
            $body = (string) $response->getBody();

            return json_decode($body, true) ?? [];
        } catch (RequestException $e) {
            $statusCode = $e->getResponse()?->getStatusCode();
            $body = $e->getResponse() ? (string) $e->getResponse()->getBody() : '';
            $responseData = json_decode($body, true) ?? [];
            $message = $responseData['message'] ?? $e->getMessage();

            if ($statusCode === 401) {
                throw new AuthException($message, $statusCode, $responseData);
            }
            if ($statusCode === 400) {
                throw new ValidationException($message, $statusCode, $responseData);
            }

            throw new PayLuyException($message, $statusCode, $responseData);
        } catch (GuzzleException $e) {
            throw new NetworkException('Network error: ' . $e->getMessage());
        }
    }

    /**
     * Create a new payment session.
     */
    public function createPayment(
        float $amount,
        string $currency = 'USD',
        bool $pluginJs = false,
        ?string $tranId = null
    ): array {
        if ($amount <= 0) {
            throw new ValidationException('amount must be positive');
        }

        if (!in_array(strtoupper($currency), ['USD', 'KHR'], true)) {
            throw new ValidationException('currency must be USD or KHR');
        }

        $payload = [
            'amount' => $amount,
            'currency' => strtoupper($currency),
            'plugin_js' => $pluginJs,
        ];

        if ($tranId !== null) {
            $payload['tran_id'] = $tranId;
        }

        return $this->request('POST', '/api/payment/v1/generate', $payload);
    }

    /**
     * Get payment transaction status.
     */
    public function getStatus(string $tranId): array
    {
        if (empty($tranId)) {
            throw new ValidationException('tran_id is required');
        }

        return $this->request('GET', '/api/payment/status/' . urlencode($tranId));
    }

    /**
     * Wait for payment to complete (blocking).
     */
    public function waitForPayment(string $tranId, int $interval = 3, int $timeout = 300): array
    {
        $start = time();

        while ((time() - $start) < $timeout) {
            $res = $this->getStatus($tranId);
            $status = $res['status'] ?? null;

            if ($status === 'paid') {
                return [
                    'status' => 'paid',
                    'paid_at' => $res['paidAt'] ?? null,
                    'data' => $res,
                ];
            }

            if ($status === 'expired') {
                return ['status' => 'expired', 'data' => $res];
            }

            sleep($interval);
        }

        throw new PayLuyException('Payment timed out');
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }
}
