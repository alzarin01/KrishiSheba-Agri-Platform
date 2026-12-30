<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Facades\Http;

/**
 * SSLCommerz hosted checkout (covers bKash, Nagad, Rocket and cards).
 * Active only when SSLCZ_STORE_ID and SSLCZ_STORE_PASSWORD are set.
 */
class SslCommerz
{
    public function enabled(): bool
    {
        return filled(config('services.sslcommerz.store_id'))
            && filled(config('services.sslcommerz.store_password'));
    }

    private function baseUrl(): string
    {
        return config('services.sslcommerz.sandbox')
            ? 'https://sandbox.sslcommerz.com'
            : 'https://securepay.sslcommerz.com';
    }

    /**
     * Open a payment session and return the hosted payment page URL.
     */
    public function initiate(Payment $payment): string
    {
        $user = $payment->user;

        $response = Http::asForm()->timeout(20)->post($this->baseUrl() . '/gwprocess/v4/api.php', [
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
            'total_amount' => $payment->amount,
            'currency' => 'BDT',
            'tran_id' => $payment->trx_id,
            'success_url' => route('payment.callback', 'success'),
            'fail_url' => route('payment.callback', 'fail'),
            'cancel_url' => route('payment.callback', 'cancel'),
            'ipn_url' => route('payment.callback', 'ipn'),
            'cus_name' => $user->name,
            'cus_email' => $user->email,
            'cus_add1' => $user->address ?: ($user->district ?: 'Bangladesh'),
            'cus_city' => $user->district ?: 'Dhaka',
            'cus_postcode' => '1000',
            'cus_country' => 'Bangladesh',
            'cus_phone' => $user->phone ?: 'N/A',
            'shipping_method' => 'NO',
            'product_name' => $payment->purpose === 'consultation_pass' ? '7-day consultation pass' : 'KrishiSheba order',
            'product_category' => 'agriculture',
            'product_profile' => 'general',
        ])->throw()->json();

        $url = $response['GatewayPageURL'] ?? null;

        if (($response['status'] ?? null) !== 'SUCCESS' || !$url) {
            throw new \RuntimeException('SSLCommerz: ' . ($response['failedreason'] ?? 'no gateway URL returned'));
        }

        return $url;
    }

    /**
     * Ask SSLCommerz itself whether the payment is real. The browser callback is never trusted.
     */
    public function isValid(Payment $payment, string $valId): bool
    {
        $data = Http::timeout(20)->get($this->baseUrl() . '/validator/api/validationserverAPI.php', [
            'val_id' => $valId,
            'store_id' => config('services.sslcommerz.store_id'),
            'store_passwd' => config('services.sslcommerz.store_password'),
            'format' => 'json',
        ])->throw()->json();

        return in_array($data['status'] ?? null, ['VALID', 'VALIDATED'], true)
            && ($data['tran_id'] ?? null) === $payment->trx_id
            && ($data['currency_type'] ?? 'BDT') === 'BDT'
            && (float) ($data['currency_amount'] ?? $data['amount'] ?? 0) >= (float) $payment->amount;
    }
}
