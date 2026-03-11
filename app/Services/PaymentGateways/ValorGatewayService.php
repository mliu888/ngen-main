<?php

namespace App\Services\PaymentGateways;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use DateTime;

class ValorGatewayService
{
    protected $endpoint;
    protected $onlineUrl;
    protected $appId;
    protected $channelId;
    protected MxGatewayService $mxGateway;
    protected $lastError;

    public function __construct($mid, $consumerKey, $consumerSecret, $appId, $isSandbox = false)
    {
        if ($isSandbox) {
            $this->endpoint = 'https://securelink-staging.valorpaytech.com:4430';
            $this->onlineUrl = 'https://demo.valorpaytech.com';
            $this->channelId = '15b0cc8ae4805bd147846d503cab6a8c';
        } else {
            $this->endpoint = 'https://securelink.valorpaytech.com';
            $this->onlineUrl = 'https://online.valorpaytech.com';
            $this->channelId = 'b1250869d4c7ee31088321e467da0f95';
        }
        $this->appId = $appId;
        $this->mxGateway = new MxGatewayService($mid, $consumerKey, $consumerSecret, $isSandbox);
    }

    public function sendPaymentRequest(float $amount, string $appKey, string $epi): ?string
    {
        // check device online
       /* if (!$this->isOnlineDevice($appKey, $epi)) {
            Log::error('Valor Gateway API Error: Device is offline', [
                'epi' => $epi
            ]);
            $this->lastError = 'Device is offline';
            return null;
        } */
        $amountCents = (string) round($amount * 100, 0);
        // generate 25 length random string for REQ_TXN_ID based on current time
        $reqTxnId = 'INV' . DateTime::createFromFormat('U.u', microtime(true))->format('Ymd\THisu');
        $requestBody = [
            "appid" => $this->appId,
            "appkey" => $appKey,
            "epi" => $epi,
            "txn_type" => "vc_publish",
            "channel_id" => $this->channelId,
            "version" => "1",
            "payload" => [
                "TRAN_MODE" => "1",
                "TRAN_CODE" => "1",
                "AMOUNT" => $amountCents,
                "REQ_TXN_ID" => $reqTxnId
            ]
        ];
        try {
            $response = Http::connectTimeout(20)
                ->timeout(20)
                ->post($this->endpoint . '/?status=', $requestBody);
            // check status is 200
            if ($response->status() !== 200) {
                Log::error('Valor Gateway API Error in sendPaymentRequest', [
                    'url' => $this->endpoint . '/?status=',
                    'request' => $requestBody,
                    'response' => $response->json(),
                ]);
                $this->lastError = 'HTTP status ' . $response->status();
                return null;
            }
            return $reqTxnId;
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Valor Gateway API timeout in sendPaymentRequest', [
                'request' => $requestBody,
            ]);
            $this->lastError = 'Connection timeout sending payment to terminal';
            return null;
        } catch (\Exception $e) {
            Log::error('Valor Gateway API Error in sendPaymentRequest', [
                'request' => $requestBody,
                'error' => $e->getMessage()
            ]);
            $this->lastError = $e->getMessage();
            return null;
        }
    }

 public function isOnlineDevice($appKey, $epi): bool
{
    try {
        Log::info('Checking Valor device status', [
            'epi' => $epi,
            'url' => $this->onlineUrl . '/api/vc/devices/status'
        ]);

        // Increase timeout to 30 seconds
        $response = Http::connectTimeout(30)
            ->timeout(30)
            ->withHeaders([
                'appid' => $this->appId,
                'appkey' => $appKey
            ])
            ->get($this->onlineUrl . '/api/vc/devices/status');

        // Log the full response for debugging
        Log::info('Valor device status response', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        // Check status is 200
        if ($response->status() !== 200) {
            Log::warning('Valor Gateway API returned non-200 status in isOnlineDevice', [
                'status' => $response->status(),
                'url' => $this->onlineUrl . '/api/vc/devices/status',
                'response' => $response->json(),
            ]);
            // Return true to allow payment attempt - let sendPaymentRequest handle the error
            return true;
        }

        $json = $response->json();
        
        // Check if devices array exists
        if (!isset($json['devices']) || !is_array($json['devices'])) {
            Log::warning('Valor device status response missing devices array', [
                'response' => $json
            ]);
            // Return true to allow payment attempt
            return true;
        }

        // Find the specific device
        foreach ($json['devices'] as $device) {
            if ($device['EPI'] == $epi) {
                $isOnline = ($device['isOnline'] ?? '0') == '1';
                
                Log::info('Found Valor device', [
                    'epi' => $epi,
                    'isOnline' => $isOnline,
                    'device_data' => $device
                ]);
                
                return $isOnline;
            }
        }

        // Device not found in list
        Log::warning('Valor device not found in status list', [
            'epi' => $epi,
            'devices_returned' => count($json['devices'])
        ]);
        
        // Return true to allow payment attempt - device might still work
        return true;

    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        // Network timeout - device might still be online, just can't check
        Log::warning('Valor Gateway API timeout in isOnlineDevice', [
            'epi' => $epi,
            'error' => 'Connection timeout checking device status',
        ]);
        $this->lastError = 'Connection timeout checking device status';
        // Return true to allow payment attempt
        return true;

    } catch (\Exception $e) {
        Log::error('Valor Gateway API Error in isOnlineDevice', [
            'url' => $this->onlineUrl . '/api/vc/devices/status',
            'epi' => $epi,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        $this->lastError = $e->getMessage();
        // Return true to allow payment attempt
        return true;
    }
}


    /**
     * Get payment result from Valor terminal
     *
     * @param string $appKey
     * @param string $epi
     * @param string $reqTxnId
     * @param int $timeout Timeout in seconds (default 10 for polling, use higher for final check)
     * @return array|null
     */
    public function getPaymentResult(string $appKey, string $epi, string $reqTxnId, int $timeout = 10)
    {
        $requestBody = [
            "appid" => $this->appId,
            "appkey" => $appKey,
            "epi" => $epi,
            "txn_type" => "vc_status",
            "req_txn_id" => $reqTxnId
        ];
        try {
            $response = Http::connectTimeout($timeout)
                ->timeout($timeout)
                ->post($this->endpoint . '/?status=', $requestBody);
            // check status is 200
            if ($response->status() !== 200) {
                Log::error('Valor Gateway API Error', [
                    'url' => $this->endpoint . '/?status=',
                    'request' => $requestBody,
                    'response' => $response->json(),
                ]);
                $this->lastError = 'HTTP status ' . $response->status();
                return null;
            }
            // log for debugging
            Log::info('Valor Gateway API Response in getPaymentStatus', [
                'request' => $requestBody,
                'response' => $response->json(),
            ]);
            return $response->json();
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Timeout - this is expected when polling and terminal hasn't responded yet
            Log::debug('Valor Gateway API timeout in getPaymentStatus (expected during polling)', [
                'req_txn_id' => $reqTxnId,
                'timeout' => $timeout,
            ]);
            $this->lastError = 'Connection timeout - terminal may still be processing';
            return null;
        } catch (\Exception $e) {
            Log::error('Valor Gateway API Error in getPaymentStatus', [
                'request' => $requestBody,
                'error' => $e->getMessage()
            ]);
            $this->lastError = $e->getMessage();
            return null;
        }
    }

    public function getPaymentReference(array $response): ?string
    {
        if (isset($response['error_no']) && $response['error_no'] === 'S00') {
            $state = $response['response']['STATE'] ?? null;
            if ($state === '0') {
                return $response['response']['RRN'] ?? null;
            }
            $msg = $response['response']['ERROR_MSG'] ?? 'Unknown error';
            $this->lastError = 'Transaction not approved. Error: ' . $msg;
        } else {
            $this->lastError = json_encode($response);
        }
        return null;
    }
    public function getMxTransactionResult(string $rrn)
    {
        return $this->mxGateway->getTransactionFromRRN($rrn);
    }
    public function getLastError()
    {
        return $this->lastError;
    }

    /**
     * Cancel a pending transaction on the Valor terminal
     *
     * @param string $appKey
     * @param string $epi
     * @param string $reqTxnId The REQ_TXN_ID of the pending transaction
     * @return bool True if cancel was successful
     */
    public function cancelTransaction(string $appKey, string $epi, string $reqTxnId): bool
    {
        $requestBody = [
            "appid" => $this->appId,
            "appkey" => $appKey,
            "epi" => $epi,
            "txn_type" => "vc_cancel",
            "req_txn_id" => $reqTxnId
        ];

        try {
            $response = Http::connectTimeout(15)
                ->timeout(15)
                ->post($this->endpoint . '/?status=', $requestBody);

            Log::info('Valor Gateway cancel transaction response', [
                'request' => $requestBody,
                'status' => $response->status(),
                'response' => $response->json(),
            ]);

            if ($response->status() !== 200) {
                $this->lastError = 'HTTP status ' . $response->status();
                return false;
            }

            $json = $response->json();

            // Check if cancel was successful
            if (isset($json['error_no']) && $json['error_no'] === 'S00') {
                return true;
            }

            $this->lastError = $json['error_msg'] ?? 'Cancel failed';
            return false;

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::warning('Valor Gateway API timeout in cancelTransaction', [
                'req_txn_id' => $reqTxnId,
            ]);
            $this->lastError = 'Connection timeout while canceling transaction';
            return false;
        } catch (\Exception $e) {
            Log::error('Valor Gateway API Error in cancelTransaction', [
                'request' => $requestBody,
                'error' => $e->getMessage()
            ]);
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    /**
     * Store transaction in database
     */
    public function storeTransaction(
        string $reqTxnId,
        string $epi,
        float $amount,
        ?array $valorResponse = null,
        ?array $mxResponse = null,
        ?int $userId = null
    ) {
        $data = [
            'req_txn_id' => $reqTxnId,
            'epi' => $epi,
            'amount' => $amount,
            'transaction_type' => 'sale',
            'user_id' => $userId,
        ];

        // Extract Valor response data
        if ($valorResponse && isset($valorResponse['error_no']) && $valorResponse['error_no'] === 'S00') {
            $response = $valorResponse['response'];
            $data['valor_txn_id'] = $response['TXN_ID'] ?? null;
            $data['rrn'] = $response['RRN'] ?? null;
            $data['auth_code'] = $response['CODE'] ?? null;
            $data['valor_state'] = $response['STATE'] ?? null;
            $data['valor_status'] = $response['AUTH_RSP_TEXT'] ?? null;
            $data['masked_pan'] = $response['MASKED_PAN'] ?? null;
            $data['card_entry_mode'] = $response['ENTRY_MODE'] ?? null;
            $data['valor_response'] = $valorResponse;
            
            // Set status based on STATE
            $data['status'] = ($response['STATE'] ?? null) === '0' ? 'approved' : 'declined';
        } else {
            $data['status'] = 'error';
            $data['valor_error_msg'] = isset($valorResponse['response']['ERROR_MSG']) 
                ? $valorResponse['response']['ERROR_MSG'] 
                : json_encode($valorResponse);
            $data['valor_response'] = $valorResponse;
        }

        // Extract MX response data
        if ($mxResponse) {
            $data['mx_transaction_id'] = $mxResponse['id'] ?? null;
            $data['mx_payment_token'] = $mxResponse['paymentToken'] ?? null;
            $data['mx_reference'] = $mxResponse['reference'] ?? null;
            $data['mx_batch'] = $mxResponse['batch'] ?? null;
            $data['mx_device'] = $mxResponse['device'] ?? null;
            $data['merchant_id'] = $mxResponse['merchantId'] ?? null;
            
            if (isset($mxResponse['cardAccount'])) {
                $data['card_type'] = $mxResponse['cardAccount']['cardType'] ?? null;
                $data['card_last4'] = $mxResponse['cardAccount']['last4'] ?? null;
            }
            
            $data['mx_response'] = $mxResponse;
        }

        return \App\Models\ValorTransaction::create($data);
    }

    /**
     * Process void through MX Gateway
     */
    public function voidTransaction(int $transactionId, ?int $userId = null)
    {
        $transaction = \App\Models\ValorTransaction::find($transactionId);
        
        if (!$transaction) {
            $this->lastError = 'Transaction not found';
            return null;
        }

        if (!$transaction->canBeVoided()) {
            $this->lastError = 'Transaction cannot be voided';
            return null;
        }

        if (!$transaction->mx_transaction_id) {
            $this->lastError = 'MX Transaction ID not found';
            return null;
        }

        // Void through MX Gateway
        $result = $this->mxGateway->voidPayment($transaction->mx_transaction_id);
        
        if ($result) {
            // Create void transaction record
            $voidTransaction = \App\Models\ValorTransaction::create([
                'req_txn_id' => 'VOID-' . time() . '-' . $transaction->id,
                'epi' => $transaction->epi,
                'amount' => $transaction->amount,
                'transaction_type' => 'void',
                'status' => 'approved',
                'original_transaction_id' => $transaction->id,
                'mx_transaction_id' => $result['id'] ?? null,
                'mx_response' => $result,
                'user_id' => $userId,
            ]);

            // Update original transaction
            $transaction->update([
                'status' => 'voided',
                'voided_at' => now(),
            ]);

            return $voidTransaction;
        }

        $this->lastError = $this->mxGateway->getLastError();
        return null;
    }

    /**
     * Process refund through MX Gateway
     */
    public function refundTransaction(int $transactionId, float $amount, ?int $userId = null)
    {
        $transaction = \App\Models\ValorTransaction::find($transactionId);

        if (!$transaction) {
            $this->lastError = 'Transaction not found';
            return null;
        }

        if (!$transaction->canBeRefunded()) {
            $this->lastError = 'Transaction cannot be refunded';
            return null;
        }

        if (!$transaction->mx_transaction_id) {
            $this->lastError = 'MX Transaction ID not found';
            return null;
        }

        // For test mode transactions, use the actual charged amount for refund
        // Otherwise validate against the display amount
        $refundAmount = $amount;
        if ($transaction->wasTestMode()) {
            // In test mode, we must refund the actual charged amount, not the display amount
            $refundAmount = $transaction->getRefundableAmount();
            \Illuminate\Support\Facades\Log::info('Test mode refund: using actual charged amount', [
                'transaction_id' => $transactionId,
                'display_amount' => $transaction->amount,
                'actual_charged_amount' => $refundAmount,
                'requested_amount' => $amount,
            ]);
        } elseif ($amount > $transaction->amount) {
            $this->lastError = 'Refund amount cannot exceed original amount';
            return null;
        }

        // Refund through MX Gateway
        $result = $this->mxGateway->refundTransaction($transaction->mx_transaction_id, $refundAmount);

        if ($result) {
            // Create refund transaction record
            $refundTransaction = \App\Models\ValorTransaction::create([
                'req_txn_id' => 'REFUND-' . time() . '-' . $transaction->id,
                'epi' => $transaction->epi,
                'amount' => $amount,
                'transaction_type' => 'refund',
                'status' => 'approved',
                'original_transaction_id' => $transaction->id,
                'mx_transaction_id' => $result['id'] ?? null,
                'mx_response' => $result,
                'user_id' => $userId,
            ]);

            // Update original transaction if fully refunded
            if ($amount >= $transaction->amount) {
                $transaction->update([
                    'status' => 'refunded',
                    'refunded_at' => now(),
                ]);
            }

            return $refundTransaction;
        }

        $this->lastError = $this->mxGateway->getLastError();
        return null;
    }

   /**
 * Process refund directly through Valor Terminal API
 *
 * @param string $appKey Device app key
 * @param string $epi Device EPI
 * @param string $refTxnId Original transaction's valor_txn_id (TXN_ID from sale response)
 * @param float $amount Amount to refund
 * @param string|null $rrn Reference Retrieval Number from original transaction
 * @return array|null Response array on success, null on failure
 */
public function valorRefund(string $appKey, string $epi, string $refTxnId, float $amount, ?string $rrn = null): ?array
{
    $amountCents = (string) round($amount * 100, 0);
    
    // Generate a new REQ_TXN_ID for this refund request
    $reqTxnId = 'REFUND' . DateTime::createFromFormat('U.u', microtime(true))->format('Ymd\THisu');

    // FIXED: Use same structure as sendPaymentRequest - wrap in payload
    $requestBody = [
        "appid" => $this->appId,
        "appkey" => $appKey,
        "epi" => $epi,
        "txn_type" => "vc_publish",      // ← CHANGED from "refund" to "vc_publish"
        "channel_id" => $this->channelId,
        "version" => "1",
        "payload" => [
            "TRAN_MODE" => "2",           // ← 2 = refund mode
            "TRAN_CODE" => "2",           // ← 2 = refund transaction
            "AMOUNT" => $amountCents,
            "REQ_TXN_ID" => $reqTxnId,    // ← NEW: Required request transaction ID
            "REF_TXN_ID" => $refTxnId,    // ← Original transaction ID to refund
        ]
    ];

    // Add RRN if provided
    if ($rrn) {
        $requestBody['payload']['RRN'] = $rrn;
    }

    try {
        Log::info('Valor native refund request', [
            'epi' => $epi,
            'ref_txn_id' => $refTxnId,
            'rrn' => $rrn,
            'amount' => $amount,
            'amount_cents' => $amountCents,
            'request_body' => $requestBody,
        ]);

        $response = Http::connectTimeout(30)
            ->timeout(30)
            ->post($this->endpoint . '/?status=', $requestBody);

        if ($response->status() !== 200) {
            $errorBody = $response->json() ?? [];
            $errorMsg = $errorBody['error_msg'] 
                ?? $errorBody['mesg'] 
                ?? $errorBody['desc']
                ?? $errorBody['response']['ERROR_MSG'] 
                ?? $errorBody['message'] 
                ?? $response->body();
            
            Log::error('Valor native refund HTTP error', [
                'status' => $response->status(),
                'response' => $response->body(),
                'parsed_error' => $errorMsg,
            ]);
            
            $this->lastError = $errorMsg;
            return null;
        }

        $json = $response->json();

        Log::info('Valor native refund response', [
            'ref_txn_id' => $refTxnId,
            'response' => $json,
        ]);

        // Check for success
        if (isset($json['error_no']) && $json['error_no'] === 'S00') {
            $responseData = $json['response'] ?? [];

            // STATE 0 = approved
            if (($responseData['STATE'] ?? null) === '0') {
                return [
                    'success' => true,
                    'txn_id' => $responseData['TXN_ID'] ?? null,
                    'rrn' => $responseData['RRN'] ?? null,
                    'auth_code' => $responseData['CODE'] ?? null,
                    'response' => $json,
                ];
            }

            $this->lastError = 'Refund declined: ' . ($responseData['AUTH_RSP_TEXT'] ?? $responseData['ERROR_MSG'] ?? 'Unknown error');
            return null;
        }

        $this->lastError = 'Valor API error: ' . ($json['mesg'] ?? $json['error_msg'] ?? json_encode($json));
        return null;

    } catch (\Illuminate\Http\Client\ConnectionException $e) {
        Log::error('Valor native refund timeout', [
            'ref_txn_id' => $refTxnId,
        ]);
        $this->lastError = 'Connection timeout processing refund';
        return null;
    } catch (\Exception $e) {
        Log::error('Valor native refund exception', [
            'ref_txn_id' => $refTxnId,
            'error' => $e->getMessage(),
        ]);
        $this->lastError = $e->getMessage();
        return null;
    }
}

/**
 * Process void directly through Valor Terminal API
 */
public function valorVoid(string $appKey, string $epi, string $refTxnId, float $amount, ?string $rrn = null): ?array
{
    return $this->valorRefund($appKey, $epi, $refTxnId, $amount, $rrn);
}
    /**
     * Get MX Gateway instance for direct access
     */
    public function getMxGateway(): MxGatewayService
    {
        return $this->mxGateway;
    }
}