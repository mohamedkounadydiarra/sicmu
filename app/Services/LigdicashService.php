<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LigdicashService
{
    private string $apiKey;
    private string $authToken;
    private string $baseUrl;

    public function __construct()
    {
        $this->apiKey = env('LIGDICASH_API_KEY');
        $this->authToken = env('LIGDICASH_API_TOKEN');
        $this->baseUrl = 'https://app.ligdicash.com';
    }

    public function initiatePayment(array $data): array
    {
        $items = [];
        foreach ($data['items'] as $item) {
            $items[] = [
                "name"        => $item['name'],
                "description" => $item['description'] ?? '',
                "quantity"    => $item['quantity'],
                "unit_price"  => $item['price'],
                "total_price" => $item['price'] * $item['quantity'],
            ];
        }

        $payload = [
            "commande" => [
                "invoice" => [
                    "items"              => $items,
                    "total_amount"       => $data['total_amount'],
                    "devise"             => "XOF",
                    "description"        => $data['description'],
                    "customer_firstname" => $data['customer_firstname'] ?? 'Client',
                    "customer_lastname"  => $data['customer_lastname'] ?? 'Sicmu',
                    "customer_email"     => $data['customer_email'] ?? 'client@sicmu.com',
                ],
                "store" => [
                    "name"        => $data['store_name'] ?? 'Sicmu Store',
                    "website_url" => $data['store_website_url'] ?? config('app.url'),
                ],
                "actions" => [
                    "return_url" => $data['return_url'] ?? config('app.url'),
                    "cancel_url" => $data['cancel_url'] ?? config('app.url'),
                ],
            ],
        ];

        Log::info('LigdiCash Payload', $payload);

        $response = Http::withHeaders([
            'Apikey'         => $this->apiKey,
            'Authorization'  => 'Bearer ' . $this->authToken,
            'Accept'         => 'application/json',
            'Content-Type'   => 'application/json',
        ])->post($this->baseUrl . '/pay/v01/redirect/checkout-invoice/create', $payload);

        $result = $response->json();

        Log::info('LigdiCash Response', ['body' => $result, 'status' => $response->status()]);

        if (!$response->successful()) {
            throw new \Exception('Erreur HTTP ' . $response->status());
        }

        if (($result['response_code'] ?? '') !== '00') {
            throw new \Exception('LigdiCash : ' . ($result['response_text'] ?? 'Erreur') . ' - ' . ($result['description'] ?? ''));
        }

        return $result;
    }

    public function checkStatus(string $token): array
    {
        $response = Http::withHeaders([
            'Apikey'         => $this->apiKey,
            'Authorization'  => 'Bearer ' . $this->authToken,
            'Accept'         => 'application/json',
        ])->get($this->baseUrl . '/pay/v01/redirect/checkout-invoice/confirm', [
            'invoiceToken' => $token,
        ]);

        return $response->json();
    }
}
