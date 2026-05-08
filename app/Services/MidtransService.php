<?php

namespace App\Services;

use App\Models\Pemesanan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class MidtransService
{
    public function enabled(): bool
    {
        return (bool) config('services.midtrans.enabled')
            && filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    /**
     * @return array{order_id:string,token:string,redirect_url:string}
     */
    public function createSnapTransaction(Pemesanan $pemesanan): array
    {
        $orderId = $this->generateOrderId($pemesanan);
        $eventTitle = (string) ($pemesanan->jadwal?->event?->judul ?: 'Tiket Eventix');
        $itemDetails = $pemesanan->detailPemesanans->count() > 0
            ? $pemesanan->detailPemesanans->values()->map(function ($detail, int $index) use ($eventTitle) {
                return [
                    'id' => 'ticket-' . $detail->id,
                    'price' => (int) $detail->harga,
                    'quantity' => 1,
                    'name' => Str::limit($eventTitle . ' - ' . ($detail->kelas ?? 'Regular') . ' #' . ($index + 1), 50, ''),
                ];
            })->all()
            : [[
                'id' => 'booking-' . $pemesanan->id,
                'price' => (int) $pemesanan->total_harga,
                'quantity' => 1,
                'name' => Str::limit($eventTitle, 50, ''),
            ]];

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (int) $pemesanan->total_harga,
            ],
            'customer_details' => [
                'first_name' => Str::limit((string) ($pemesanan->nama_pemesan ?: 'Pelanggan Eventix'), 40, ''),
                'email' => $pemesanan->user?->email,
                'phone' => $pemesanan->no_hp,
            ],
            'item_details' => $itemDetails,
            'callbacks' => [
                'finish' => route('user.bookings.show', $pemesanan),
                'unfinish' => route('user.bookings.pay', $pemesanan),
                'error' => route('user.bookings.pay', $pemesanan),
            ],
        ];

        $response = Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->asJson()
            ->post($this->baseUrl() . '/snap/v1/transactions', $payload)
            ->throw()
            ->json();

        return [
            'order_id' => (string) ($response['order_id'] ?? $orderId),
            'token' => (string) ($response['token'] ?? ''),
            'redirect_url' => (string) ($response['redirect_url'] ?? ''),
        ];
    }

    public function validSignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $serverKey = (string) config('services.midtrans.server_key');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '' || $serverKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function baseUrl(): string
    {
        return (bool) config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    private function generateOrderId(Pemesanan $pemesanan): string
    {
        return 'EVX-' . $pemesanan->id . '-' . now()->format('YmdHis');
    }
}
