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

        try {
            $response = Http::timeout($timeout)
                ->acceptJson()
                ->withToken($token)
                ->get($endpoint);
        } catch (\Throwable $e) {
            Log::warning('SlickPay getInvoice exception', [
                'invoice_id' => $invoiceId,
                'message' => $e->getMessage(),
            ]);

            return [];
        }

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
     * Extract normalized invoice data from Slick Pay API payloads (data/invoice/root).
     */
    private function extractInvoiceData(array $response): array
    {
        if (is_array($response['data'] ?? null)) {
            return $response['data'];
        }

        if (is_array($response['invoice'] ?? null)) {
            return $response['invoice'];
        }

        return $response;
    }

    /**
     * Determine whether an invoice payload indicates a settled/paid payment.
     */
    public function isInvoicePaid(array $response): bool
    {
        $data = $this->extractInvoiceData($response);
        $status = mb_strtolower(trim((string) ($data['status'] ?? '')));
        $completed = $data['completed'] ?? ($response['completed'] ?? null);
        $paidFlag = $data['paid'] ?? null;
        $payStatus = $data['pay_status'] ?? null;
        $txStatus = mb_strtolower(trim((string) ($data['transaction']['status'] ?? '')));

        return in_array($status, ['paid', 'completed', 'success', 'succeeded', 'accomplie', 'accompli', 'paye', 'payé', 'payee', 'payée'], true)
            || in_array($txStatus, ['completed', 'paid', 'success', 'succeeded'], true)
            || $completed === true || $completed === 1 || $completed === '1'
            || $paidFlag === true || $paidFlag === 1 || $paidFlag === '1'
            || $payStatus === true || $payStatus === 1 || $payStatus === '1';
    }

    /**
     * Determine whether an invoice payload indicates a failed/cancelled payment.
     */
    public function isInvoiceFailed(array $response): bool
    {
        $data = $this->extractInvoiceData($response);
        $status = mb_strtolower(trim((string) ($data['status'] ?? '')));
        $payStatus = $data['pay_status'] ?? null;
        $txStatus = mb_strtolower(trim((string) ($data['transaction']['status'] ?? '')));

        return in_array($status, [
            'failed', 'canceled', 'cancelled', 'expired', 'rejected',
            'echoue', 'échoué', 'echouee', 'échouée', 'annule', 'annulé', 'annulee', 'annulée',
            'expire', 'expiré', 'expiree', 'expirée', 'rejete', 'rejeté', 'rejetee', 'rejetée',
            'refuse', 'refusé', 'refusee', 'refusée', 'erreur', 'error',
        ], true)
            || in_array($txStatus, ['failed', 'canceled', 'cancelled', 'rejected', 'declined', 'error'], true)
            || $payStatus === -1 || $payStatus === '-1';
    }
}
