<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\PlatformNotification;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Payment states: initiated (sent to gateway) -> verified | failed,
 *                 pending (manual TrxID, awaiting admin) -> verified | rejected.
 */
class PaymentService
{
    public const PASS_PRICE = 100.00;
    public const PASS_DAYS = 7;

    /**
     * Validation rules for a manually entered bKash/Nagad Transaction ID.
     */
    public static function trxRules(): array
    {
        return [
            'string',
            'regex:/^[A-Za-z0-9-]{8,30}$/',
            function (string $attribute, mixed $value, Closure $fail) {
                if (Payment::where('trx_id', strtoupper($value))->where('status', '!=', 'rejected')->exists()) {
                    $fail(self::t('এই TrxID আগেই ব্যবহার করা হয়েছে।', 'This Transaction ID has already been used.'));
                }
            },
        ];
    }

    public static function trxMessages(): array
    {
        return [
            'trx_id.required' => self::t('পেমেন্টের Transaction ID (TrxID) দিন।', 'Please enter the payment Transaction ID.'),
            'trx_id.required_if' => self::t('পেমেন্টের Transaction ID (TrxID) দিন।', 'Please enter the payment Transaction ID.'),
            'trx_id.regex' => self::t('TrxID সঠিক নয়। ৮-৩০টি ইংরেজি অক্ষর ও সংখ্যা দিন।', 'Invalid TrxID. Use 8-30 letters and digits.'),
        ];
    }

    private static function t(string $bn, string $en): string
    {
        return app()->getLocale() === 'bn' ? $bn : $en;
    }

    public static function newGatewayTrxId(): string
    {
        return 'KS' . now()->format('ymdHis') . strtoupper(Str::random(8));
    }

    /**
     * Active pass: add 7 days to the current expiry. Otherwise: 7 days from now.
     */
    public function extendPass(User $farmer): void
    {
        $farmer = User::lockForUpdate()->findOrFail($farmer->id);
        $base = $farmer->session_expires_at?->isFuture() ? $farmer->session_expires_at->copy() : now();
        $farmer->session_expires_at = $base->addDays(self::PASS_DAYS);
        $farmer->save();
    }

    /**
     * Mark a payment as verified and apply its effect exactly once.
     */
    public function verify(Payment $payment): void
    {
        $changed = DB::transaction(function () use ($payment) {
            $locked = Payment::lockForUpdate()->findOrFail($payment->id);

            if ($locked->status === 'verified') {
                return false;
            }

            // A manual pass was already activated when the TrxID was submitted.
            $needsPass = $locked->purpose === 'consultation_pass' && $locked->status !== 'pending';

            $locked->status = 'verified';
            $locked->save();

            if ($needsPass) {
                $this->extendPass($locked->user);
            }

            if ($locked->order_id && ($order = Order::lockForUpdate()->find($locked->order_id))) {
                $order->payment_status = $order->order_status === 'cancelled' ? 'refund_due' : 'paid';
                $order->payment_method = $locked->payment_method;
                $order->trx_id = $locked->trx_id;
                $order->save();
            }

            return true;
        });

        $payment->refresh();

        if ($changed) {
            Notifier::send($payment->user, new PlatformNotification(
                'পেমেন্ট যাচাই সম্পন্ন', 'Payment verified',
                "৳{$payment->amount} পেমেন্ট ({$payment->trx_id}) যাচাই করা হয়েছে।",
                "Your payment of BDT {$payment->amount} ({$payment->trx_id}) was verified.",
                $this->pathFor($payment), 'fa-circle-check', true,
            ));
        }
    }

    /**
     * Reject a manual TrxID and undo what it unlocked.
     */
    public function reject(Payment $payment, string $reason): void
    {
        DB::transaction(function () use ($payment, $reason) {
            $locked = Payment::lockForUpdate()->findOrFail($payment->id);

            if ($locked->status !== 'pending') {
                throw new \DomainException(self::t('শুধু অপেক্ষমাণ পেমেন্ট প্রত্যাখ্যান করা যায়।', 'Only pending payments can be rejected.'));
            }

            $locked->status = 'rejected';
            $locked->admin_notes = $reason;
            $locked->save();

            if ($locked->purpose === 'consultation_pass') {
                $farmer = User::lockForUpdate()->findOrFail($locked->user_id);
                $farmer->session_expires_at = $farmer->session_expires_at?->copy()->subDays(self::PASS_DAYS);
                $farmer->save();
            }

            if ($locked->order_id) {
                Order::where('id', $locked->order_id)->update(['payment_status' => 'unpaid', 'trx_id' => null]);
            }
        });

        $payment->refresh();

        Notifier::send($payment->user, new PlatformNotification(
            'পেমেন্ট প্রত্যাখ্যান হয়েছে', 'Payment rejected',
            "TrxID {$payment->trx_id} যাচাই করা যায়নি। কারণ: {$reason}",
            "TrxID {$payment->trx_id} could not be verified. Reason: {$reason}",
            $this->pathFor($payment), 'fa-circle-xmark', true,
        ));
    }

    public function pathFor(Payment $payment): string
    {
        return $payment->order_id
            ? route('order.tracking', $payment->order_id, false)
            : route('farmer.consultation.pass', [], false);
    }
}
