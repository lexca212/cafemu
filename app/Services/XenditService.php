<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class XenditService
{
    protected string $apiKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->apiKey = config('services.xendit.key');
        $this->baseUrl = config('services.xendit.base_url', 'https://api.xendit.co');
    }

    public function createInvoice(array $payload): array
    {
        if (empty($this->apiKey)) {
            return [];
        }

        $response = Http::withBasicAuth($this->apiKey, '')
            ->post("{$this->baseUrl}/v2/invoices", array_merge([
                'should_send_email' => false,
                'payment_methods' => ['QRIS'],
            ], $payload));

        return $response->successful() ? $response->json() : [];
    }

    public function getInvoice(string $invoiceId): array
    {
        if (empty($this->apiKey) || empty($invoiceId)) {
            return [];
        }

        $response = Http::withBasicAuth($this->apiKey, '')
            ->get("{$this->baseUrl}/v2/invoices/{$invoiceId}");

        return $response->successful() ? $response->json() : [];
    }
}
