<?php

namespace App\Services;

use App\Models\Infaq;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PaymentGatewayService
{
    public function usesMidtrans(): bool
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        $driver = (string) config('services.payment_gateway.driver', 'placeholder');

        return $driver === 'midtrans' || $serverKey !== '';
    }

    /**
     * Membuat instruksi pembayaran ke Payment Gateway (Midtrans Snap API atau Placeholder).
     *
     * @return array<string, mixed>
     */
    public function createPaymentInstruction(Infaq $infaq): array
    {
        $expiredAt = $infaq->tanggal_infaq->copy()->addHours(24);

        if ($this->usesMidtrans()) {
            return $this->createMidtransSnapInstruction($infaq, $expiredAt);
        }

        return [
            'gateway' => config('services.payment_gateway.driver', 'placeholder'),
            'kode_pembayaran' => $infaq->kode_pembayaran,
            'metode_pembayaran' => $infaq->metode_pembayaran,
            'jumlah' => (float) $infaq->jumlah,
            'instruksi' => match (strtolower($infaq->metode_pembayaran)) {
                'qris' => [
                    'tipe' => 'QRIS',
                    'qr_string' => 'PLACEHOLDER-QRIS-' . $infaq->kode_pembayaran,
                    'pesan' => 'Scan QR Code menggunakan aplikasi e-wallet atau mobile banking Anda.',
                ],
                'ewallet' => [
                    'tipe' => 'EWALLET',
                    'redirect_url' => url('/payment/placeholder/' . $infaq->kode_pembayaran),
                    'pesan' => 'Klik tautan pembayaran untuk menyelesaikan transaksi melalui e-wallet.',
                ],
                default => [
                    'tipe' => 'VIRTUAL_ACCOUNT',
                    'nomor_va' => '8800' . str_pad((string) $infaq->id, 12, '0', STR_PAD_LEFT),
                    'pesan' => 'Transfer sesuai nominal ke nomor Virtual Account sebelum kedaluwarsa.',
                ],
            },
            'kedaluwarsa_pada' => $expiredAt->toIso8601String(),
        ];
    }

    /**
     * Memanggil Midtrans Snap API untuk mendapatkan snap_token dan redirect_url.
     *
     * @return array<string, mixed>
     */
    protected function createMidtransSnapInstruction(Infaq $infaq, \Carbon\CarbonInterface $expiredAt): array
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        $infaq->loadMissing('user');

        $payload = [
            'transaction_details' => [
                'order_id' => $infaq->kode_pembayaran,
                'gross_amount' => (int) round((float) $infaq->jumlah),
            ],
            'customer_details' => [
                'first_name' => $infaq->user?->name ?? 'Jamaah Masjid',
                'email' => $infaq->user?->email ?? 'jamaah@masjid.local',
                'phone' => $infaq->user?->no_telepon ?? '',
            ],
            'item_details' => [[
                'id' => 'INFAQ-' . $infaq->id,
                'price' => (int) round((float) $infaq->jumlah),
                'quantity' => 1,
                'name' => 'Infaq Masjid (' . strtoupper($infaq->metode_pembayaran) . ')',
            ]],
            'enabled_payments' => match (strtolower($infaq->metode_pembayaran)) {
                'qris' => ['qris', 'gopay', 'shopeepay'],
                'ewallet' => ['gopay', 'shopeepay', 'dana', 'ovo'],
                'va_bca' => ['bca_va', 'bri_va', 'bni_va', 'permata_va', 'echannel'],
                default => ['qris', 'bca_va', 'bri_va', 'bni_va', 'gopay', 'shopeepay'],
            },
        ];

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
        ])->timeout(15)->post((string) config('services.midtrans.snap_url'), $payload);

        if ($response->failed()) {
            $errMsg = $response->json('error_messages.0') ?? $response->body();
            throw new RuntimeException('Gagal membuat transaksi Midtrans: ' . $errMsg);
        }

        $snapData = $response->json();

        return [
            'gateway' => 'midtrans',
            'kode_pembayaran' => $infaq->kode_pembayaran,
            'metode_pembayaran' => $infaq->metode_pembayaran,
            'jumlah' => (float) $infaq->jumlah,
            'snap_token' => $snapData['token'] ?? null,
            'redirect_url' => $snapData['redirect_url'] ?? null,
            'client_key' => config('services.midtrans.client_key'),
            'snap_js_url' => config('services.midtrans.snap_js_url'),
            'instruksi' => [
                'tipe' => 'MIDTRANS_SNAP',
                'snap_token' => $snapData['token'] ?? null,
                'redirect_url' => $snapData['redirect_url'] ?? null,
                'pesan' => 'Selesaikan pembayaran melalui popup Midtrans Snap.',
            ],
            'kedaluwarsa_pada' => $expiredAt->toIso8601String(),
        ];
    }

    /**
     * Memetakan transaction_status Midtrans ke status internal infaq.
     */
    public function mapMidtransTransactionStatus(string $txStatus, string $fraudStatus = 'accept'): string
    {
        return match (strtolower($txStatus)) {
            'capture' => strtolower($fraudStatus) === 'challenge' ? 'pending' : 'berhasil',
            'settlement' => 'berhasil',
            'pending' => 'pending',
            'expire' => 'kedaluwarsa',
            'deny', 'cancel', 'failure' => 'gagal',
            default => 'pending',
        };
    }

    /**
     * Mengecek status transaksi langsung ke Midtrans Status API (/v2/{order_id}/status).
     *
     * @return array{status: string, raw: array<string, mixed>}
     */
    public function checkTransactionStatus(string $orderId): array
    {
        $serverKey = (string) config('services.midtrans.server_key', '');
        if ($serverKey === '') {
            throw new RuntimeException('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        $baseUrl = rtrim((string) config('services.midtrans.api_url', 'https://api.sandbox.midtrans.com'), '/');

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Basic ' . base64_encode($serverKey . ':'),
        ])->timeout(15)->get("{$baseUrl}/v2/{$orderId}/status");

        if ($response->status() === 404) {
            return ['status' => 'pending', 'raw' => []];
        }

        if ($response->failed()) {
            $errMsg = $response->json('status_message') ?? $response->body();
            throw new RuntimeException('Gagal mengecek status Midtrans: ' . $errMsg);
        }

        $data = $response->json() ?? [];
        $txStatus = (string) ($data['transaction_status'] ?? 'pending');
        $fraudStatus = (string) ($data['fraud_status'] ?? 'accept');

        return [
            'status' => $this->mapMidtransTransactionStatus($txStatus, $fraudStatus),
            'raw' => $data,
        ];
    }

    /**
     * Memverifikasi keaslian callback dari Midtrans (SHA-512) maupun Placeholder (HMAC-SHA256).
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyCallback(array $payload, ?string $signature): bool
    {
        // Midtrans Webhook Format
        if (! empty($payload['signature_key']) && ! empty($payload['order_id']) && isset($payload['status_code'], $payload['gross_amount'])) {
            $serverKey = (string) config('services.midtrans.server_key', '');
            if ($serverKey === '') {
                return false;
            }
            $expected = hash('sha512', $payload['order_id'] . $payload['status_code'] . $payload['gross_amount'] . $serverKey);

            return hash_equals($expected, (string) $payload['signature_key']);
        }

        // Placeholder HMAC-SHA256 Format
        $secret = config('services.payment_gateway.webhook_secret', 'impact-masjid-secret');

        if (empty($signature) || empty($payload['kode_pembayaran']) || empty($payload['status'])) {
            return false;
        }

        $expected = hash_hmac('sha256', $payload['kode_pembayaran'] . '|' . $payload['status'], $secret);

        return hash_equals($expected, $signature);
    }

    /**
     * Menormalkan payload webhook Midtrans maupun Placeholder menjadi ['kode_pembayaran', 'status'].
     *
     * @param  array<string, mixed>  $payload
     * @return array{kode_pembayaran: ?string, status: ?string}
     */
    public function normalizeCallbackPayload(array $payload): array
    {
        if (! empty($payload['order_id']) && ! empty($payload['transaction_status'])) {
            return [
                'kode_pembayaran' => (string) $payload['order_id'],
                'status' => $this->mapMidtransTransactionStatus(
                    (string) $payload['transaction_status'],
                    (string) ($payload['fraud_status'] ?? 'accept')
                ),
            ];
        }

        return [
            'kode_pembayaran' => $payload['kode_pembayaran'] ?? null,
            'status' => $payload['status'] ?? null,
        ];
    }

    /**
     * Helper untuk menghasilkan signature callback (berguna saat testing/simulasi).
     */
    public function generateSignature(string $kodePembayaran, string $status): string
    {
        $secret = config('services.payment_gateway.webhook_secret', 'impact-masjid-secret');

        return hash_hmac('sha256', $kodePembayaran . '|' . $status, $secret);
    }
}
