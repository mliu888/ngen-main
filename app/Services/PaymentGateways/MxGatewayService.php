<?php

namespace App\Services\PaymentGateways;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MxGatewayService
{
    protected $endpoint;
    protected $mid;
    protected $consumerKey;
    protected $consumerSecret;
    protected $lastError;

    public function __construct($mid, $consumerKey, $consumerSecret, $isSandbox = false)
    {
        if ($isSandbox) {
            $this->endpoint = 'https://sandbox.api.mxmerchant.com';
        } else {
            $this->endpoint = 'https://api.mxmerchant.com';
        }

        $this->mid = $mid;
        $this->consumerKey = $consumerKey;
        $this->consumerSecret = $consumerSecret;
    }

    /**
     * Get HTTP client with authentication and SSL settings
     */
    protected function httpClient()
    {
        $client = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
            ->connectTimeout(60)
            ->timeout(60);

        // Disable SSL verification for local development only
        if (app()->environment('local', 'development')) {
            $client = $client->withoutVerifying();
        }

        return $client;
    }

    public function getTransactionFromRRN($rrn)
    {
        try {
            $searchParams = [
                'merchantId' => $this->mid,
                'transactionType' => 'Sale',
                'tenderType' => 'Card',
                'status' => 'Approved',
                'dateType' => 'Custom',
                'startDate' => date('Y-m-d', strtotime('-7 days')) . 'T00:00:00Z',
                'endDate' => date('Y-m-d', strtotime('+1 day')) . 'T23:59:59Z', // Include today
                'filter' => $rrn
            ];

            Log::info('MX Merchant: Searching for transaction by RRN', [
                'rrn' => $rrn,
                'merchant_id' => $this->mid,
                'endpoint' => $this->endpoint,
                'search_params' => $searchParams,
            ]);

            $response = $this->httpClient()
                ->retry(3, 1000, null, false)
                ->get($this->endpoint . '/checkout/v3/payment', $searchParams);

            Log::info('MX Merchant: Search response', [
                'rrn' => $rrn,
                'http_status' => $response->status(),
                'response_body' => $response->body(),
            ]);

            // check status is 200
            if ($response->status() !== 200) {
                $this->lastError = 'HTTP status ' . $response->status();
                Log::error('MX Merchant: HTTP error in getTransactionFromRRN', [
                    'rrn' => $rrn,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);
                return null;
            }

            $json = $response->json();

            Log::info('MX Merchant: Parsed response', [
                'rrn' => $rrn,
                'record_count' => $json['recordCount'] ?? 0,
                'records_returned' => isset($json['records']) ? count($json['records']) : 0,
            ]);

            if (($json['recordCount'] ?? 0) == 0) {
                // Try alternative search without filter, just by date range
                Log::info('MX Merchant: No records found with filter, trying broader search', [
                    'rrn' => $rrn,
                ]);
                
                return $this->searchTransactionByReference($rrn);
            }

            // loop records and find the one with the given rrn
            foreach ($json['records'] as $index => $record) {
                Log::info('MX Merchant: Checking record', [
                    'index' => $index,
                    'record_id' => $record['id'] ?? 'N/A',
                    'record_reference' => $record['reference'] ?? 'N/A',
                    'looking_for_rrn' => $rrn,
                    'match' => ($record['reference'] ?? '') == $rrn,
                ]);

                if (($record['reference'] ?? '') == $rrn) {
                    Log::info('MX Merchant: Found matching transaction', [
                        'rrn' => $rrn,
                        'mx_id' => $record['id'],
                    ]);
                    return $this->getTransaction($record['id']);
                }
            }

            $this->lastError = 'Transaction not found with RRN';
            Log::warning('MX Merchant: RRN not found in records', [
                'rrn' => $rrn,
                'records_checked' => count($json['records'] ?? []),
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error('MX Merchant API Error in getTransactionFromRRN', [
                'rrn' => $rrn,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            $this->lastError = $e->getMessage();
            return null;
        }
    }

    /**
     * Alternative search method - get recent transactions and search by reference
     */
    protected function searchTransactionByReference($rrn)
    {
        try {
            // Search without filter to get all recent transactions
            $searchParams = [
                'merchantId' => $this->mid,
                'transactionType' => 'Sale',
                'tenderType' => 'Card',
                'status' => 'Approved',
                'dateType' => 'Custom',
                'startDate' => date('Y-m-d') . 'T00:00:00Z', // Just today
                'endDate' => date('Y-m-d', strtotime('+1 day')) . 'T23:59:59Z',
                'limit' => 100, // Get last 100 transactions
            ];

            Log::info('MX Merchant: Broader search without filter', [
                'rrn' => $rrn,
                'search_params' => $searchParams,
            ]);

            $response = $this->httpClient()
                ->get($this->endpoint . '/checkout/v3/payment', $searchParams);

            if ($response->status() !== 200) {
                Log::error('MX Merchant: Broader search failed', [
                    'status' => $response->status(),
                ]);
                $this->lastError = 'Transaction not found';
                return null;
            }

            $json = $response->json();

            Log::info('MX Merchant: Broader search results', [
                'rrn' => $rrn,
                'record_count' => $json['recordCount'] ?? 0,
            ]);

            // Search through all records for matching reference
            foreach ($json['records'] ?? [] as $record) {
                if (($record['reference'] ?? '') == $rrn) {
                    Log::info('MX Merchant: Found transaction in broader search', [
                        'rrn' => $rrn,
                        'mx_id' => $record['id'],
                    ]);
                    return $this->getTransaction($record['id']);
                }
            }

            // Log all references found for debugging
            $allReferences = array_map(fn($r) => $r['reference'] ?? 'N/A', $json['records'] ?? []);
            Log::warning('MX Merchant: RRN not found in any records', [
                'looking_for' => $rrn,
                'references_found' => $allReferences,
            ]);

            $this->lastError = 'Transaction not found';
            return null;

        } catch (\Exception $e) {
            Log::error('MX Merchant: Broader search exception', [
                'rrn' => $rrn,
                'error' => $e->getMessage(),
            ]);
            $this->lastError = 'Transaction not found';
            return null;
        }
    }

    public function getTransaction($transactionId)
    {
        try {
            Log::info('MX Merchant: Fetching transaction details', [
                'transaction_id' => $transactionId,
            ]);

            $response = $this->httpClient()
                ->get($this->endpoint . '/checkout/v3/payment/' . $transactionId);

            // check status is 200
            if ($response->status() !== 200) {
                $this->lastError = 'HTTP status ' . $response->status();
                Log::error('MX Merchant: Failed to fetch transaction', [
                    'transaction_id' => $transactionId,
                    'status' => $response->status(),
                ]);
                return null;
            }

            $json = $response->json();

            Log::info('MX Merchant: Transaction details fetched', [
                'transaction_id' => $transactionId,
                'reference' => $json['reference'] ?? 'N/A',
                'amount' => $json['amount'] ?? 'N/A',
                'status' => $json['status'] ?? 'N/A',
            ]);

            return $json;

        } catch (\Exception $e) {
            Log::error('MX Merchant API Error in getTransaction', [
                'transactionId' => $transactionId,
                'error' => $e->getMessage()
            ]);
            $this->lastError = $e->getMessage();
            return null;
        }
    }

    public function processCardSale(float $amount, array $card): array|null
    {
        if (isset($card['token'])) {
            $cardAccount = [
                "token" => $card['token'],
            ];
        } else {
            $cardAccount = [
                "number" => $card['number'],
                "expiryMonth" => $card['month'],
                "expiryYear" => $card['year'],
                "avsStreet" => $card['address'],
                "avsZip" => $card['zip'],
                "cvv" => $card['cvv'],
            ];
        }

        $body = [
            'paymentType' => 'Sale',
            'cardAccount' => $cardAccount,
            'entryClass' => 'WEB',
            'source' => 'API',
            'merchantId' => $this->mid,
            'amount' => $amount,
            'tenderType' => 'Card'
        ];
        try {
            $response = $this->httpClient()
                ->retry(3, 1000, null, false)
                ->post($this->endpoint . '/checkout/v3/payment?echo=true&includeCustomerMatches=true', $body);
            // check status is 201
            if ($response->status() !== 201) {
                Log::error('MX Merchant API Error', [
                    'request' => $body,
                    'response' => $response->json(),
                ]);
                $this->lastError = 'HTTP status ' . $response->status();
                return null;
            }
            return $response->json();
        } catch (\Exception $e) {
            Log::error('MX Merchant API Error in processCardSale', [
                'request' => $body,
                'error' => $e->getMessage()
            ]);
            $this->lastError = $e->getMessage();
            return null;
        }
    }

    public function voidPayment($paymentId)
    {
        try {
            Log::info('MX Merchant: Attempting void', [
                'payment_id' => $paymentId,
            ]);

            $response = $this->httpClient()
                ->delete($this->endpoint . "/checkout/v3/payment/{$paymentId}");

            if ($response->status() !== 204) {
                Log::error('MX Merchant API Error in voidPayment', [
                    'paymentId' => $paymentId,
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);
                $errorData = $response->json();
                $errorMessage = $errorData['message'] ?? 'HTTP status ' . $response->status();

                // Check for common void failure reasons and provide helpful message
                if (stripos($errorMessage, 'TRANSACTION NOT ALLOWED') !== false ||
                    stripos($errorMessage, 'not allowed') !== false ||
                    stripos($errorMessage, 'settled') !== false) {
                    $this->lastError = 'Void failed: The batch has likely settled. Please use Refund instead of Void for transactions after batch settlement.';
                } else {
                    $this->lastError = $errorMessage;
                }
                return null;
            }

            Log::info('MX Merchant Void Success', [
                'paymentId' => $paymentId
            ]);

            return ['success' => true, 'id' => $paymentId];
        } catch (\Exception $e) {
            Log::error('MX Merchant API Error in voidPayment', [
                'paymentId' => $paymentId,
                'error' => $e->getMessage()
            ]);
            $this->lastError = $e->getMessage();
            return null;
        }
    }

    /**
     * Refund/Void a transaction using MX Merchant's force delete
     *
     * MX Merchant API uses DELETE /payment/{id}?force=true for both void and refund:
     * - If not settled: voids the payment
     * - If settled: creates a refund for the same amount
     *
     * Note: MX Merchant does not support partial refunds via API.
     * The $amount parameter is kept for interface compatibility but not used.
     */
    public function refundTransaction(int $transactionId, float $amount)
    {
        try {
            $url = $this->endpoint . "/checkout/v3/payment/{$transactionId}?force=true";

            Log::info('MX Merchant: Attempting refund', [
                'transaction_id' => $transactionId,
                'amount' => $amount,
                'url' => $url,
            ]);

            $response = $this->httpClient()
                ->delete($url);

            if ($response->status() !== 204) {
                Log::error('MX Merchant API Error in refundTransaction', [
                    'url' => $url,
                    'transactionId' => $transactionId,
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);
                $errorData = $response->json();
                $this->lastError = $errorData['message'] ?? $errorData['Message'] ?? 'HTTP status ' . $response->status();
                return null;
            }

            Log::info('MX Merchant Refund/Void Success', [
                'transactionId' => $transactionId,
                'amount' => $amount
            ]);

            return ['success' => true, 'id' => $transactionId];
        } catch (\Exception $e) {
            Log::error('MX Merchant API Error in refundTransaction', [
                'transactionId' => $transactionId,
                'amount' => $amount,
                'error' => $e->getMessage()
            ]);
            $this->lastError = $e->getMessage();
            return null;
        }
    }

    public function getLastError()
    {
        return $this->lastError;
    }
}