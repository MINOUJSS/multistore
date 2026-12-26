<?php

namespace App\Services\Payments;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SlickPayService
{
    /**
     * Resolve the Slick Pay API v2 base URL for the given environment.
     */
    public function resolveBaseUrl(?bool $sandbox = null): string
    {
        $isSandbox = $sandbox ?? (bool) config('slickpay.sandbox', true);
        $url = $isSandbox
            ? config('slickpay.sandbox_url', 'https://devapi.slick-pay.com/api/v2')
            : config('slickpay.production_url', 'https://prodapi.slick-pay.com/api/v2');

        return rtrim((string) $url, '/');
    }

    /**
     * Create a Slick Pay invoice and return the normalized API payload (id, url, raw).
     */
    public function createInvoice(array $payload, ?string $publicKey = null, ?bool $sandbox = null): array
    {
        $token = trim((string) ($publicKey ?: config('slickpay.public_key', '')));
        if ($token === '') {
            throw new \RuntimeException('Slick Pay public key is not configured.');
        }

        $endpoint = $this->resolveBaseUrl($sandbox).'/users/invoices';
        $timeout = (int) config('slickpay.timeout', 20);

        $response = Http::timeout($timeout)
            ->acceptJson()
            ->asJson()
            ->withToken($token)
            ->post($endpoint, $payload);

        if ($response->failed()) {
            Log::error('SlickPay createInvoice failed', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new \RuntimeException('Slick Pay API error ('.$response->status().').');
        }

        $json = $response->json() ?? [];
        $data = is_array($json['data'] ?? null) ? $json['data'] : $json;

        $paymentUrl = $data['url'] ?? $json['url'] ?? null;
        $invoiceId = $data['id'] ?? $json['id'] ?? null;

        if (empty($paymentUrl)) {
            Log::error('SlickPay createInvoice missing payment URL', ['response' => $json]);
            throw new \RuntimeException('Slick Pay did not return a checkout URL.');
        }

        return [
            'invoice_id' => $invoiceId !== null ? (string) $invoiceId : null,
            'url' => (string) $paymentUrl,
            'raw' => $json,
        ];
    }

    /**
     * Fetch live invoice status/details from Slick Pay API v2 for verification.
     */
    public function getInvoice(string $invoiceId, ?string $publicKey = null, ?bool $sandbox = null): array
    {
        $token = trim((string) ($publicKey ?: config('slickpay.public_key', '')));
        if ($token === '') {
            throw new \RuntimeException('Slick Pay public key is not configured.');
        }

        $endpoint = $this->resolveBaseUrl($sandbox).'/users/invoices/'.urlencode($invoiceId);
        $timeout = (int) config('slickpay.timeout', 20);

        $response = Http::timeout($timeout)
            ->acceptJson()
            ->withToken($token)
            ->get($endpoint);

        if ($response->failed()) {
            Log::warning('SlickPay getInvoice failed', [
                'invoice_id' => $invoiceId,
                'status' => $response->status(),
            ]);

            return [];
        }

        return $response->json() ?? [];
    }

    /**
     * Determine whether an invoice payload indicates a settled/paid payment.
     */
    public function isInvoicePaid(array $response): bool
    {
        $data = is_array($response['data'] ?? null) ? $response['data'] : $response;
        $status = strtolower((string) ($data['status'] ?? ''));
        $completed = $data['completed'] ?? null;
        $paidFlag = $data['paid'] ?? null;

        return in_array($status, ['paid', 'completed', 'success', 'succeeded'], true)
            || $completed === true || $completed === 1 || $completed === '1'
            || $paidFlag === true || $paidFlag === 1 || $paidFlag === '1';
    }

    /**
     * Determine whether an invoice payload indicates a failed/cancelled payment.
     */
    public function isInvoiceFailed(array $response): bool
    {
        $data = is_array($response['data'] ?? null) ? $response['data'] : $response;
        $status = strtolower((string) ($data['status'] ?? ''));

        return in_array($status, ['failed', 'canceled', 'cancelled', 'expired', 'rejected'], true);
    }
}
