<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Plan;
use App\Services\PlanCheckoutService;
use App\Services\PlanLimitService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanCheckoutController extends Controller
{
    public function adminBilling(PlanLimitService $limits, PlanCheckoutService $checkout): View
    {
        $company = auth()->user()->company;

        abort_unless($company, 403, 'Your account is not linked to a company.');

        return $this->billingView($company, $limits, $checkout, null);
    }

    public function organizationBilling(Company $company, PlanLimitService $limits, PlanCheckoutService $checkout): View
    {
        $this->authorizeOrganizationCompany($company);

        return $this->billingView(
            $company,
            $limits,
            $checkout,
            route('organization.billing.index')
        );
    }

    public function createOrder(Request $request, PlanCheckoutService $checkout): JsonResponse
    {
        $validated = $request->validate([
            'plan_id' => ['required', 'integer', 'exists:plans,id'],
            'billing_cycle' => ['required', 'in:monthly,yearly'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
        ]);

        $company = $this->resolveCompany(
            $request->route('company')?->id ?? $validated['company_id'] ?? null
        );
        $plan = Plan::findOrFail($validated['plan_id']);

        $payload = $checkout->createOrder(
            $company,
            $plan,
            $request->user(),
            $validated['billing_cycle']
        );

        return response()->json($payload);
    }

    public function verify(Request $request, PlanCheckoutService $checkout): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
            'company_id' => ['nullable', 'integer', 'exists:companies,id'],
        ]);

        $company = $this->resolveCompany(
            $request->route('company')?->id ?? $validated['company_id'] ?? null
        );

        $payment = $checkout->verifyAndActivate(
            $company,
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature'],
            $request->user(),
        );

        $message = 'Payment successful! '.$payment->plan->name.' is now active until '
            .$company->fresh()->subscription_ends_at?->format('M d, Y').'.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'redirect' => $this->billingRedirectUrl($company),
            ]);
        }

        return redirect($this->billingRedirectUrl($company))->with('success', $message);
    }

    public function createExtraSeatOrder(Request $request, PlanCheckoutService $checkout): JsonResponse
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'seats' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $company = auth()->user()->company;
        abort_unless($company, 403);

        $payload = $checkout->createExtraSeatOrder(
            $company,
            $request->user(),
            $validated['seats'] ?? 1,
        );

        return response()->json($payload);
    }

    public function verifyExtraSeat(Request $request, PlanCheckoutService $checkout): JsonResponse
    {
        abort_unless(auth()->user()?->role === 'admin', 403);

        $validated = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);

        $company = auth()->user()->company;
        abort_unless($company, 403);

        $payment = $checkout->verifyExtraSeat(
            $company,
            $validated['razorpay_order_id'],
            $validated['razorpay_payment_id'],
            $validated['razorpay_signature'],
        );

        $seats = (int) $payment->seats_purchased;

        return response()->json([
            'success' => true,
            'message' => "Payment successful! {$seats} extra staff seat".($seats > 1 ? 's' : '').' added to your plan.',
            'redirect' => route('staff.create'),
        ]);
    }

    protected function billingView(
        Company $company,
        PlanLimitService $limits,
        PlanCheckoutService $checkout,
        ?string $billingBackUrl,
    ): View {
        $company->load('plan');

        $plans = Plan::active()->get();
        $planWarnings = [];
        foreach ($plans as $availablePlan) {
            $warning = $checkout->staffOverLimitWarning($company, $availablePlan);
            if ($warning) {
                $planWarnings[$availablePlan->id] = $warning;
            }
        }

        $usage = $limits->usage($company);

        return view('subscription.billing', [
            'company' => $company,
            'plan' => $company->plan,
            'usage' => $usage,
            'plans' => $plans,
            'planWarnings' => $planWarnings,
            'billingBackUrl' => $billingBackUrl,
            'razorpayConfigured' => app(\App\Services\RazorpayService::class)->isConfigured(),
            'orderUrl' => $this->orderUrl($company),
            'verifyUrl' => $this->verifyUrl($company),
            'staffOverLimit' => $checkout->staffOverLimitWarning($company),
            'seatPrice' => $limits->extraSeatPrice($company),
            'seatsRemaining' => $limits->seatsRemaining($company),
            'seatsNeeded' => max(1, $limits->extraSeatsNeeded($company) ?: 1),
        ]);
    }

    protected function resolveCompany(?int $companyId): Company
    {
        $user = auth()->user();

        if ($user->role === 'organization') {
            $company = Company::findOrFail($companyId);
            $this->authorizeOrganizationCompany($company);

            return $company;
        }

        if ($user->role === 'admin') {
            $company = $user->company;
            abort_unless($company, 403);

            if ($companyId && (int) $companyId !== (int) $company->id) {
                abort(403);
            }

            return $company;
        }

        abort(403);
    }

    protected function authorizeOrganizationCompany(Company $company): void
    {
        if ($company->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }

    protected function orderUrl(Company $company): string
    {
        if (auth()->user()->role === 'organization') {
            return route('organization.companies.billing.order', $company);
        }

        return route('admin.billing.order');
    }

    protected function verifyUrl(Company $company): string
    {
        if (auth()->user()->role === 'organization') {
            return route('organization.companies.billing.verify', $company);
        }

        return route('admin.billing.verify');
    }

    protected function billingRedirectUrl(Company $company): string
    {
        if (auth()->user()->role === 'organization') {
            return route('organization.companies.billing', $company);
        }

        return route('admin.billing');
    }
}
