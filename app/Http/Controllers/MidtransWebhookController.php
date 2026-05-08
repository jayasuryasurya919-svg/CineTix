<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Services\MidtransService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MidtransWebhookController extends Controller
{
    public function notification(
        Request $request,
        MidtransService $midtransService,
        NotificationService $notificationService
    ): JsonResponse {
        if (!$midtransService->enabled()) {
            return response()->json(['message' => 'Midtrans disabled.'], 404);
        }

        $payload = $request->all();
        if (!$midtransService->validSignature($payload)) {
            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus = strtolower((string) ($payload['fraud_status'] ?? ''));
        $transactionId = (string) ($payload['transaction_id'] ?? '');

        $pemesanan = Pemesanan::where('payment_reference', $orderId)->first();
        if (!$pemesanan) {
            return response()->json(['message' => 'Booking not found.'], 404);
        }

        $updates = [
            'payment_method' => 'midtrans',
            'gateway_provider' => 'midtrans',
            'gateway_transaction_id' => $transactionId ?: $pemesanan->gateway_transaction_id,
            'gateway_status' => $transactionStatus,
        ];

        if (in_array($transactionStatus, ['capture', 'settlement'], true) && ($fraudStatus === '' || $fraudStatus === 'accept')) {
            $wasPaid = strtolower((string) $pemesanan->status) === 'paid';

            $pemesanan->update($updates + [
                'status' => 'paid',
                'paid_at' => $pemesanan->paid_at ?: now(),
                'verification_status' => 'approved',
                'verification_note' => null,
                'verified_at' => now(),
                'vendor_settlement_status' => $pemesanan->vendor_payout_amount > 0 ? 'ready' : 'not_applicable',
            ]);

            if (!$wasPaid) {
                $notificationService->notifyPaymentConfirmed($pemesanan->fresh(['jadwal.event', 'jadwal.studio', 'user']));
            }

            return response()->json(['message' => 'Payment settled.']);
        }

        if ($transactionStatus === 'pending') {
            $pemesanan->update($updates + [
                'status' => 'pending',
                'verification_status' => 'pending',
                'vendor_settlement_status' => $pemesanan->vendor_payout_amount > 0 ? 'pending' : 'not_applicable',
            ]);

            return response()->json(['message' => 'Payment pending.']);
        }

        if (in_array($transactionStatus, ['deny', 'cancel'], true)) {
            $pemesanan->update($updates + [
                'status' => 'failed',
                'verification_status' => 'rejected',
                'verification_note' => 'Transaksi Midtrans ditolak atau dibatalkan.',
                'vendor_settlement_status' => $pemesanan->vendor_payout_amount > 0 ? 'pending' : 'not_applicable',
            ]);

            return response()->json(['message' => 'Payment failed.']);
        }

        if ($transactionStatus === 'expire') {
            $pemesanan->update($updates + [
                'status' => 'expired',
                'verification_status' => 'rejected',
                'verification_note' => 'Batas waktu pembayaran Midtrans telah habis.',
                'vendor_settlement_status' => $pemesanan->vendor_payout_amount > 0 ? 'pending' : 'not_applicable',
            ]);

            return response()->json(['message' => 'Payment expired.']);
        }

        $pemesanan->update($updates);

        return response()->json(['message' => 'Notification accepted.']);
    }
}
