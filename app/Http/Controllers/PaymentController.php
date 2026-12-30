<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Services\SslCommerz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(private SslCommerz $gateway, private PaymentService $payments) {}

    /**
     * Pay online for an order that is still unpaid.
     */
    public function payOrder(int $id)
    {
        $order = Order::where('buyer_id', auth()->id())->findOrFail($id);

        if ($order->payment_status !== 'unpaid' || $order->order_status === 'cancelled') {
            return back()->with('error', $this->t('এই অর্ডারের পেমেন্ট করার প্রয়োজন নেই।', 'This order does not need a payment.'));
        }

        return $this->start('order_payment', (float) $order->grand_total, $order->id);
    }

    /**
     * Buy the 7-day consultation pass online.
     */
    public function payPass()
    {
        return $this->start('consultation_pass', PaymentService::PASS_PRICE);
    }

    private function start(string $purpose, float $amount, ?int $orderId = null)
    {
        abort_unless($this->gateway->enabled(), 404);

        $payment = Payment::create([
            'user_id' => auth()->id(),
            'purpose' => $purpose,
            'order_id' => $orderId,
            'amount' => $amount,
            'payment_method' => 'online',
            'trx_id' => PaymentService::newGatewayTrxId(),
            'sender_phone' => auth()->user()->phone,
            'status' => 'initiated',
        ]);

        try {
            return redirect()->away($this->gateway->initiate($payment));
        } catch (\Throwable $e) {
            Log::error('Payment gateway start failed: ' . $e->getMessage());
            $payment->update(['status' => 'failed']);

            return redirect($this->payments->pathFor($payment))->with('error', $this->t(
                'পেমেন্ট গেটওয়ে এখন পাওয়া যাচ্ছে না। পরে আবার চেষ্টা করুন।',
                'The payment gateway is unavailable right now. Please try again later.'
            ));
        }
    }

    /**
     * Called by SSLCommerz (browser POST and server IPN). Runs without session or CSRF,
     * so nothing here is trusted until SSLCommerz confirms the val_id.
     */
    public function callback(Request $request, string $result)
    {
        $payment = Payment::where('trx_id', (string) $request->input('tran_id'))
            ->where('payment_method', 'online')
            ->firstOrFail();

        if (in_array($result, ['success', 'ipn'], true) && $request->filled('val_id') && $payment->status !== 'verified') {
            try {
                if ($this->gateway->isValid($payment, (string) $request->input('val_id'))) {
                    $this->payments->verify($payment);
                }
            } catch (\Throwable $e) {
                Log::error('Payment validation failed: ' . $e->getMessage());
            }
        }

        return $result === 'ipn'
            ? response('OK')
            : redirect()->route('payment.result', $payment->trx_id, 303);
    }

    public function result(string $trxId)
    {
        $payment = Payment::where('trx_id', $trxId)->where('user_id', auth()->id())->firstOrFail();
        $redirect = redirect($this->payments->pathFor($payment));

        return $payment->status === 'verified'
            ? $redirect->with('success', $this->t('পেমেন্ট সফল হয়েছে।', 'Payment successful.'))
            : $redirect->with('error', $this->t('পেমেন্ট সম্পন্ন হয়নি। আপনি আবার চেষ্টা করতে পারেন।', 'Payment was not completed. You can try again.'));
    }

    private function t(string $bn, string $en): string
    {
        return app()->getLocale() === 'bn' ? $bn : $en;
    }
}
