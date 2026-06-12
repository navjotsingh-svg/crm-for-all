<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Plan;
use App\Models\PlanPayment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PlanCheckoutService
{
    public function __construct(
        protected RazorpayService $razorpay,
        protected PlanLimitService $limits,
    ) {}

    public function planAmount(Plan $plan, string $billingCycle): float
    {
        return $billingCycle === 'yearly'
            ? (float) $plan->price_yearly
            : (float) $plan->price_monthly;
    }

    public function createOrder(Company $company, Plan $plan, User $user, string $billingCycle): array
    {
        if (! $plan->is_active) {
            throw ValidationException::withMessages(['plan_id' => 'This plan is not available.']);
        }

        if (! $this->razorpay->isConfigured()) {
            throw ValidationException::withMessages([
                'razorpay' => 'Payment gateway is not configured. Add RAZORPAY_KEY and RAZORPAY_SECRET to your .env file.',
            ]);
        }

        $amount = $this->planAmount($plan, $billingCycle);

        if ($amount <= 0) {
            throw ValidationException::withMessages(['plan_id' => 'This plan has no price set. Contact support.']);
        }

        $amountPaise = (int) round($amount * 100);
        $receipt = 'plan_'.$company->id.'_'.time();

        $order = $this->razorpay->createOrder($amountPaise, $receipt, [
            'company_id' => (string) $company->id,
            'plan_id' => (string) $plan->id,
            'billing_cycle' => $billingCycle,
        ]);

        PlanPayment::create([
            'company_id' => $company->id,
            'plan_id' => $plan->id,
            'payment_type' => PlanPayment::TYPE_PLAN,
            'user_id' => $user->id,
            'razorpay_order_id' => $order['id'],
            'amount' => $amount,
            'currency' => $order['currency'] ?? config('razorpay.currency', 'INR'),
            'billing_cycle' => $billingCycle,
            'status' => PlanPayment::STATUS_PENDING,
            'meta' => ['receipt' => $receipt],
        ]);

        return [
            'order_id' => $order['id'],
            'amount' => $amountPaise,
            'currency' => $order['currency'] ?? config('razorpay.currency', 'INR'),
            'key' => $this->razorpay->keyId(),
            'company_name' => $company->name,
            'plan_name' => $plan->name,
            'billing_cycle' => $billingCycle,
        ];
    }

    public function verifyAndActivate(
        Company $company,
        string $orderId,
        string $paymentId,
        string $signature,
        User $user,
    ): PlanPayment {
        $payment = PlanPayment::where('razorpay_order_id', $orderId)
            ->where('company_id', $company->id)
            ->firstOrFail();

        if ($payment->isPaid()) {
            return $payment;
        }

        if (! $this->razorpay->verifyPaymentSignature($orderId, $paymentId, $signature)) {
            $payment->update(['status' => PlanPayment::STATUS_FAILED]);

            throw ValidationException::withMessages([
                'payment' => 'Payment verification failed. Please contact support if amount was deducted.',
            ]);
        }

        return DB::transaction(function () use ($payment, $paymentId) {
            $payment->update([
                'razorpay_payment_id' => $paymentId,
                'status' => PlanPayment::STATUS_PAID,
                'paid_at' => now(),
            ]);

            $this->applyPaidPayment($payment);

            return $payment->fresh(['plan', 'company']);
        });
    }

    public function createExtraSeatOrder(Company $company, User $user, int $seats = 1): array
    {
        if ($seats < 1 || $seats > 50) {
            throw ValidationException::withMessages(['seats' => 'Invalid seat count.']);
        }

        if (! $this->razorpay->isConfigured()) {
            throw ValidationException::withMessages([
                'razorpay' => 'Payment gateway is not configured. Add RAZORPAY_KEY and RAZORPAY_SECRET to your .env file.',
            ]);
        }

        $plan = $company->plan;
        if (! $plan || $plan->hasUnlimitedUsers()) {
            throw ValidationException::withMessages(['plan' => 'Your plan already includes unlimited staff.']);
        }

        $unitPrice = $this->limits->extraSeatPrice($company);
        if ($unitPrice <= 0) {
            throw ValidationException::withMessages(['plan' => 'Per-seat price is not configured for your plan. Contact support.']);
        }

        $amount = round($unitPrice * $seats, 2);
        $amountPaise = (int) round($amount * 100);
        $receipt = 'seat_'.$company->id.'_'.time();

        $order = $this->razorpay->createOrder($amountPaise, $receipt, [
            'company_id' => (string) $company->id,
            'payment_type' => PlanPayment::TYPE_EXTRA_SEAT,
            'seats' => (string) $seats,
        ]);

        PlanPayment::create([
            'company_id' => $company->id,
            'plan_id' => $plan->id,
            'payment_type' => PlanPayment::TYPE_EXTRA_SEAT,
            'user_id' => $user->id,
            'razorpay_order_id' => $order['id'],
            'amount' => $amount,
            'currency' => $order['currency'] ?? config('razorpay.currency', 'INR'),
            'billing_cycle' => 'one_time',
            'seats_purchased' => $seats,
            'status' => PlanPayment::STATUS_PENDING,
            'meta' => ['receipt' => $receipt, 'unit_price' => $unitPrice],
        ]);

        return [
            'order_id' => $order['id'],
            'amount' => $amountPaise,
            'currency' => $order['currency'] ?? config('razorpay.currency', 'INR'),
            'key' => $this->razorpay->keyId(),
            'seats' => $seats,
            'unit_price' => $unitPrice,
            'description' => $seats.' extra staff seat'.($seats > 1 ? 's' : ''),
        ];
    }

    public function verifyExtraSeat(
        Company $company,
        string $orderId,
        string $paymentId,
        string $signature,
    ): PlanPayment {
        $payment = PlanPayment::where('razorpay_order_id', $orderId)
            ->where('company_id', $company->id)
            ->where('payment_type', PlanPayment::TYPE_EXTRA_SEAT)
            ->firstOrFail();

        if ($payment->isPaid()) {
            return $payment;
        }

        if (! $this->razorpay->verifyPaymentSignature($orderId, $paymentId, $signature)) {
            $payment->update(['status' => PlanPayment::STATUS_FAILED]);

            throw ValidationException::withMessages([
                'payment' => 'Payment verification failed. Please contact support if amount was deducted.',
            ]);
        }

        return DB::transaction(function () use ($payment, $paymentId) {
            $payment->update([
                'razorpay_payment_id' => $paymentId,
                'status' => PlanPayment::STATUS_PAID,
                'paid_at' => now(),
            ]);

            $this->applyPaidPayment($payment);

            return $payment->fresh(['plan', 'company']);
        });
    }

    protected function applyPaidPayment(PlanPayment $payment): void
    {
        if ($payment->payment_type === PlanPayment::TYPE_EXTRA_SEAT) {
            $seats = max(1, (int) $payment->seats_purchased);
            $payment->company->increment('extra_staff_seats', $seats);

            return;
        }

        $plan = $payment->plan;
        $endsAt = $payment->billing_cycle === 'yearly'
            ? now()->addYear()
            : now()->addMonth();

        $payment->company->update([
            'plan_id' => $plan->id,
            'subscription_status' => 'active',
            'subscribed_at' => now(),
            'subscription_ends_at' => $endsAt,
            'trial_ends_at' => null,
        ]);
    }

    public function staffOverLimitWarning(Company $company, ?Plan $targetPlan = null): ?string
    {
        $plan = $targetPlan ?? $company->plan;

        if (! $plan || $plan->hasUnlimitedUsers()) {
            return null;
        }

        $usage = $this->limits->usage($company);
        $baseMax = $plan->effectiveMaxUsers();

        if ($usage['users'] > $baseMax + (int) ($company->extra_staff_seats ?? 0)) {
            return "You have {$usage['users']} staff members but your plan allows {$baseMax}"
                .(($company->extra_staff_seats ?? 0) > 0 ? ' (+'.(int) $company->extra_staff_seats.' purchased)' : '')
                .'. Purchase an extra seat or remove a staff member to continue.';
        }

        return null;
    }
}
