<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\PickupJob;
use App\Models\ReferralCommission;
use App\Models\ValorTransaction;
use App\Services\PaymentGateways\ValorGatewayService;
use App\Services\PaymentGateways\MxGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Build a ValorGatewayService from AppSettings credentials.
     */
    protected function makeValorService(): ValorGatewayService
    {
        return new ValorGatewayService(
            AppSetting::get('mx_merchant_id', ''),
            AppSetting::get('mx_consumer_key', ''),
            AppSetting::get('mx_consumer_secret', ''),
            AppSetting::get('valor_app_id', ''),
            AppSetting::bool('valor_sandbox')
        );
    }

    /**
     * POST /payment/valor/initiate
     * Start a new terminal payment request.
     */
    public function initiate(Request $request)
    {
        if (!AppSetting::bool('valor_enabled')) {
            return response()->json(['success' => false, 'message' => 'Valor EMV gateway is disabled.'], 403);
        }

        $data = $request->validate([
            'pickup_job_id' => 'required|integer|exists:pickup_jobs,id',
            'amount'        => 'required|numeric|min:0.01',
            'epi'           => 'nullable|string',
        ]);

        $epi    = $data['epi'] ?? AppSetting::get('valor_default_epi', '');
        $appKey = AppSetting::get('valor_app_key', '');

        if (!$epi) {
            return response()->json(['success' => false, 'message' => 'No terminal EPI configured.'], 422);
        }

        $valor     = $this->makeValorService();
        $reqTxnId  = $valor->sendPaymentRequest((float) $data['amount'], $appKey, $epi);

        if (!$reqTxnId) {
            return response()->json([
                'success' => false,
                'message' => $valor->getLastError() ?: 'Failed to send request to terminal.',
            ], 422);
        }

        return response()->json([
            'success'     => true,
            'req_txn_id'  => $reqTxnId,
            'epi'         => $epi,
        ]);
    }

    /**
     * POST /payment/valor/status
     * Poll the terminal for a payment result.
     */
    public function pollStatus(Request $request)
    {
        if (!AppSetting::bool('valor_enabled')) {
            return response()->json(['success' => false, 'message' => 'Valor EMV gateway is disabled.'], 403);
        }

        $data = $request->validate([
            'req_txn_id'    => 'required|string',
            'epi'           => 'required|string',
            'pickup_job_id' => 'required|integer|exists:pickup_jobs,id',
            'amount'        => 'required|numeric|min:0.01',
        ]);

        $appKey  = AppSetting::get('valor_app_key', '');
        $valor   = $this->makeValorService();
        $result  = $valor->getPaymentResult($appKey, $data['epi'], $data['req_txn_id'], 8);

        // Timeout / no response yet → still pending
        if ($result === null) {
            return response()->json(['success' => true, 'status' => 'pending']);
        }

        $errorNo = $result['error_no'] ?? null;
        $state   = $result['response']['STATE'] ?? null;

        if ($errorNo === 'S00' && $state === '0') {
            // Payment approved
            $pickupJob = PickupJob::find($data['pickup_job_id']);
            $amount    = (float) $data['amount'];

            // Store valor transaction record
            $mxResult = null;
            $rrn      = $result['response']['RRN'] ?? null;
            if ($rrn) {
                $mxResult = $valor->getMxTransactionResult($rrn);
            }

            $transaction = $valor->storeTransaction(
                $data['req_txn_id'],
                $data['epi'],
                $amount,
                $result,
                $mxResult,
                Auth::id()
            );

            // Link transaction to pickup job
            if ($transaction) {
                $transaction->update(['pickup_job_id' => $pickupJob->id]);
            }

            // Determine payment status on the job
            $amountPaid = $amount;
            $payStatus  = $amountPaid >= (float) $pickupJob->total_amount ? 'paid' : 'partial';

            $pickupJob->update([
                'payment_method'       => 'valor_emv',
                'payment_status'       => $payStatus,
                'amount_paid'          => $amountPaid,
                'valor_transaction_id' => $transaction?->id,
            ]);

            // Auto-create referral commission when fully paid
            if ($payStatus === 'paid') {
                $source = $pickupJob->referralSource;
                if ($source && $source->commission_type !== 'none' && !$pickupJob->commission) {
                    $commissionAmount = $source->calculateCommission((float) $pickupJob->total_amount);
                    if ($commissionAmount > 0) {
                        ReferralCommission::create([
                            'referral_source_id' => $source->id,
                            'pickup_job_id'      => $pickupJob->id,
                            'job_revenue'        => $pickupJob->total_amount,
                            'amount'             => $commissionAmount,
                            'status'             => 'pending',
                        ]);
                    }
                }
            }

            $cardLast4  = $transaction?->card_last4;
            $authCode   = $transaction?->auth_code ?? ($result['response']['CODE'] ?? null);
            $maskedPan  = $transaction?->masked_pan ?? ($result['response']['MASKED_PAN'] ?? null);

            return response()->json([
                'success'    => true,
                'status'     => 'approved',
                'card_last4' => $cardLast4,
                'auth_code'  => $authCode,
                'masked_pan' => $maskedPan,
            ]);
        }

        // Declined or error
        if ($errorNo === 'S00' && $state !== '0') {
            $msg = $result['response']['ERROR_MSG'] ?? $result['response']['AUTH_RSP_TEXT'] ?? 'Transaction declined';
            return response()->json(['success' => false, 'status' => 'declined', 'message' => $msg]);
        }

        // Still pending (error_no not S00 but no definitive failure)
        return response()->json(['success' => true, 'status' => 'pending']);
    }

    /**
     * POST /payment/valor/cancel
     * Cancel a pending terminal transaction.
     */
    public function cancel(Request $request)
    {
        $data = $request->validate([
            'req_txn_id' => 'required|string',
            'epi'        => 'required|string',
        ]);

        $appKey = AppSetting::get('valor_app_key', '');
        $valor  = $this->makeValorService();
        $ok     = $valor->cancelTransaction($appKey, $data['epi'], $data['req_txn_id']);

        if ($ok) {
            return response()->json(['success' => true, 'message' => 'Transaction cancelled.']);
        }

        return response()->json([
            'success' => false,
            'message' => $valor->getLastError() ?: 'Failed to cancel transaction.',
        ], 422);
    }

    /**
     * POST /payment/valor/refund
     */
    public function refund(Request $request)
    {
        $data = $request->validate([
            'valor_transaction_id' => 'required|integer|exists:valor_transactions,id',
            'amount'               => 'required|numeric|min:0.01',
            'reason'               => 'nullable|string|max:500',
        ]);

        $transaction = ValorTransaction::findOrFail($data['valor_transaction_id']);

        if (!$transaction->canBeRefunded()) {
            return response()->json(['success' => false, 'message' => 'This transaction cannot be refunded.'], 422);
        }

        $valor   = $this->makeValorService();
        $appKey  = AppSetting::get('valor_app_key', '');
        $amount  = (float) $data['amount'];

        // Try MX refund first
        $refundTxn = $valor->refundTransaction($transaction->id, $amount, Auth::id());

        if (!$refundTxn && $transaction->valor_txn_id) {
            // Fallback: Valor native refund
            $nativeResult = $valor->valorRefund(
                $appKey,
                $transaction->epi,
                $transaction->valor_txn_id,
                $amount,
                $transaction->rrn
            );
            if ($nativeResult) {
                $transaction->update(['status' => 'refunded', 'refunded_at' => now()]);
                // Update pickup job
                if ($transaction->pickupJob) {
                    $transaction->pickupJob->update(['payment_status' => 'partial']);
                }
                return response()->json(['success' => true, 'message' => 'Refund processed via terminal.']);
            }
        }

        if ($refundTxn) {
            if ($transaction->pickupJob) {
                $newPaid = max(0, (float) $transaction->pickupJob->amount_paid - $amount);
                $payStatus = $newPaid <= 0 ? 'unpaid' : ($newPaid < (float) $transaction->pickupJob->total_amount ? 'partial' : 'paid');
                $transaction->pickupJob->update(['amount_paid' => $newPaid, 'payment_status' => $payStatus]);
            }
            return response()->json(['success' => true, 'message' => 'Refund of $' . number_format($amount, 2) . ' processed.']);
        }

        return response()->json([
            'success' => false,
            'message' => $valor->getLastError() ?: 'Refund failed.',
        ], 422);
    }

    /**
     * POST /payment/valor/void
     */
    public function voidTxn(Request $request)
    {
        $data = $request->validate([
            'valor_transaction_id' => 'required|integer|exists:valor_transactions,id',
            'reason'               => 'nullable|string|max:500',
        ]);

        $transaction = ValorTransaction::findOrFail($data['valor_transaction_id']);

        if (!$transaction->canBeVoided()) {
            return response()->json(['success' => false, 'message' => 'This transaction cannot be voided.'], 422);
        }

        $valor    = $this->makeValorService();
        $voidTxn  = $valor->voidTransaction($transaction->id, Auth::id());

        if ($voidTxn) {
            if ($transaction->pickupJob) {
                $transaction->pickupJob->update([
                    'amount_paid'    => 0,
                    'payment_status' => 'unpaid',
                ]);
            }
            return response()->json(['success' => true, 'message' => 'Transaction voided successfully.']);
        }

        return response()->json([
            'success' => false,
            'message' => $valor->getLastError() ?: 'Void failed.',
        ], 422);
    }
}
