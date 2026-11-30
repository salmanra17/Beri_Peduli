<?php

namespace App\Services;

use App\Models\Donasi;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Notification;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized', true);
        Config::$is3ds = config('midtrans.is_3ds', true);
    }

    /**
     * Buat transaksi pembayaran untuk donasi (mendukung direct CoreApi & fallback Snap).
     *
     * @return array{
     *     snap_token: ?string,
     *     payment_url: ?string,
     *     va_number: ?string,
     *     bill_code: ?string,
     *     qr_url: ?string,
     *     bank: ?string,
     * }
     */
    public function createPayment(Donasi $donasi): array
    {
        $metode = strtolower(trim((string) $donasi->metode_pembayaran));
        $grossAmount = (int) $donasi->jumlah_donasi;
        $orderId = (string) $donasi->midtrans_order_id;
        $user = $donasi->user;

        $customerDetails = [
            'first_name' => $user?->name ?? 'Donatur',
            'email' => $user?->email ?? 'donatur@beripeduli.id',
        ];

        $itemDetails = [
            [
                'id' => 'DONASI-'.$donasi->kampanye_id,
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => mb_substr('Donasi: '.$donasi->kampanye->judul, 0, 50),
            ],
        ];

        $vaNumber = null;
        $billCode = null;
        $qrUrl = null;
        $bankName = null;
        $snapToken = null;
        $paymentUrl = null;

        // 1. Coba request via CoreApi untuk direct VA / QR / Biller
        try {
            if (str_contains($metode, 'bca')) {
                $charge = CoreApi::charge([
                    'payment_type' => 'bank_transfer',
                    'bank_transfer' => ['bank' => 'bca'],
                    'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails,
                ]);
                $vaNumber = $charge->va_numbers[0]->va_number ?? null;
                $bankName = 'BCA';
                $paymentUrl = 'https://simulator.sandbox.midtrans.com/bca/va/index';
            } elseif (str_contains($metode, 'mandiri')) {
                $charge = CoreApi::charge([
                    'payment_type' => 'echannel',
                    'echannel' => [
                        'bill_info1' => 'Donasi:',
                        'bill_info2' => 'BeriPeduli',
                    ],
                    'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails,
                ]);
                $vaNumber = $charge->bill_key ?? null;
                $billCode = $charge->biller_code ?? '70012';
                $bankName = 'Mandiri';
                $paymentUrl = 'https://simulator.sandbox.midtrans.com/mandiri/bill/index';
            } elseif (str_contains($metode, 'bni')) {
                $charge = CoreApi::charge([
                    'payment_type' => 'bank_transfer',
                    'bank_transfer' => ['bank' => 'bni'],
                    'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails,
                ]);
                $vaNumber = $charge->va_numbers[0]->va_number ?? null;
                $bankName = 'BNI';
                $paymentUrl = 'https://simulator.sandbox.midtrans.com/bni/va/index';
            } elseif (str_contains($metode, 'bri')) {
                $charge = CoreApi::charge([
                    'payment_type' => 'bank_transfer',
                    'bank_transfer' => ['bank' => 'bri'],
                    'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails,
                ]);
                $vaNumber = $charge->va_numbers[0]->va_number ?? null;
                $bankName = 'BRI';
                $paymentUrl = 'https://simulator.sandbox.midtrans.com/bri/va/index';
            } elseif (str_contains($metode, 'permata')) {
                $charge = CoreApi::charge([
                    'payment_type' => 'bank_transfer',
                    'bank_transfer' => ['bank' => 'permata'],
                    'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails,
                ]);
                $vaNumber = $charge->permata_va_number ?? null;
                $bankName = 'Permata';
                $paymentUrl = 'https://simulator.sandbox.midtrans.com/permata/va/index';
            } elseif (str_contains($metode, 'cimb')) {
                $charge = CoreApi::charge([
                    'payment_type' => 'bank_transfer',
                    'bank_transfer' => ['bank' => 'cimb'],
                    'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails,
                ]);
                $vaNumber = $charge->va_numbers[0]->va_number ?? null;
                $bankName = 'CIMB Niaga';
                $paymentUrl = 'https://simulator.sandbox.midtrans.com/cimb/va/index';
            } elseif (str_contains($metode, 'qris') || str_contains($metode, 'gopay')) {
                $charge = CoreApi::charge([
                    'payment_type' => 'qris',
                    'qris' => ['acquirer' => 'gopay'],
                    'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $grossAmount],
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails,
                ]);
                $actions = $charge->actions ?? [];
                foreach ($actions as $action) {
                    if (isset($action->name) && str_contains((string) $action->name, 'qr-code')) {
                        $qrUrl = $action->url;
                        break;
                    }
                }
                $bankName = 'QRIS';
                $paymentUrl = 'https://simulator.sandbox.midtrans.com/qris/index';
            }
        } catch (\Exception $e) {
            Log::warning('CoreApi charge attempt error: '.$e->getMessage());
        }

        // 2. Jika bukan virtual account / QRIS atau jika CoreApi gagal, gunakan Snap
        if (! $vaNumber && ! $qrUrl) {
            try {
                $snapParams = [
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => $grossAmount,
                    ],
                    'customer_details' => $customerDetails,
                    'item_details' => $itemDetails,
                    'callbacks' => [
                        'finish' => route('donasi.finish'),
                    ],
                ];

                $enabledPayments = $this->resolveEnabledPayments($metode);
                if (! empty($enabledPayments)) {
                    $snapParams['enabled_payments'] = $enabledPayments;
                }

                $snapRes = Snap::createTransaction($snapParams);
                $snapToken = $snapRes->token ?? null;
                $paymentUrl = $snapRes->redirect_url ?? null;
            } catch (\Exception $e) {
                Log::error('Snap createTransaction error: '.$e->getMessage());
            }
        }

        // Fallback payment_url
        if (! $paymentUrl && $snapToken) {
            $paymentUrl = config('midtrans.is_production')
                ? 'https://app.midtrans.com/snap/v4/redirection/'.$snapToken
                : 'https://app.sandbox.midtrans.com/snap/v4/redirection/'.$snapToken;
        }

        return [
            'snap_token' => $snapToken,
            'payment_url' => $paymentUrl,
            'va_number' => $vaNumber,
            'bill_code' => $billCode,
            'qr_url' => $qrUrl,
            'bank' => $bankName,
        ];
    }

    /**
     * Petakan metode donasi ke jenis pembayaran Midtrans Snap.
     *
     * @return array<int, string>
     */
    public function resolveEnabledPayments(string $metode): array
    {
        $metode = strtolower($metode);

        return match (true) {
            str_contains($metode, 'bca') => ['bca_va'],
            str_contains($metode, 'mandiri') => ['echannel'],
            str_contains($metode, 'bni') => ['bni_va'],
            str_contains($metode, 'bri') => ['bri_va'],
            str_contains($metode, 'permata') => ['permata_va'],
            str_contains($metode, 'cimb') => ['cimb_va'],
            str_contains($metode, 'qris') => ['qris', 'gopay'],
            str_contains($metode, 'gopay') => ['gopay', 'qris'],
            str_contains($metode, 'shopee') => ['shopeepay'],
            str_contains($metode, 'kartu') => ['credit_card'],
            default => [],
        };
    }

    /**
     * Buat Snap token untuk donasi (kompatibilitas).
     */
    public function createSnapToken(Donasi $donasi): string
    {
        $user = $donasi->user;

        $params = [
            'transaction_details' => [
                'order_id' => $donasi->midtrans_order_id,
                'gross_amount' => (int) $donasi->jumlah_donasi,
            ],
            'customer_details' => [
                'first_name' => $user?->name ?? 'Donatur',
                'email' => $user?->email ?? 'donatur@beripeduli.id',
            ],
            'item_details' => [
                [
                    'id' => 'DONASI-'.$donasi->kampanye_id,
                    'price' => (int) $donasi->jumlah_donasi,
                    'quantity' => 1,
                    'name' => 'Donasi: '.mb_substr($donasi->kampanye->judul, 0, 50),
                ],
            ],
            'callbacks' => [
                'finish' => route('donasi.finish'),
            ],
        ];

        return Snap::getSnapToken($params);
    }

    /**
     * Parse notifikasi dari Midtrans webhook.
     */
    public function parseNotification(): Notification
    {
        return new Notification;
    }

    /**
     * Cek status transaksi langsung ke Midtrans API.
     * Berguna saat webhook tidak tersedia (localhost/dev).
     */
    public function checkTransactionStatus(string $orderId): string
    {
        try {
            $status = Transaction::status($orderId);

            $transactionStatus = $status->transaction_status ?? 'pending';
            $fraudStatus = $status->fraud_status ?? 'accept';

            return $this->resolveStatus($transactionStatus, $fraudStatus);
        } catch (\Exception $e) {
            Log::info('Midtrans checkTransactionStatus (pending/404): '.$e->getMessage());

            return 'menunggu';
        }
    }

    /**
     * Konversi transaction_status Midtrans ke status_pembayaran lokal.
     */
    public function resolveStatus(string $transactionStatus, string $fraudStatus): string
    {
        return match (true) {
            in_array($transactionStatus, ['capture', 'settlement']) && $fraudStatus !== 'deny' => 'berhasil',
            in_array($transactionStatus, ['cancel', 'deny', 'expire']) => 'gagal',
            default => 'menunggu',
        };
    }
}
