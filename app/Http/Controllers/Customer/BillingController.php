<?php

namespace App\Http\Controllers\Customer;

use App\Enums\BuilderStep;
use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\Order;
use App\Models\Plan;
use App\Payments\GatewayOrder;
use App\Payments\PaymentVerificationException;
use App\Services\BillingService;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BillingController extends Controller
{
    public function __construct(private BillingService $billing) {}

    public function plans(Invitation $invitation): View
    {
        return view('customer.billing.plans', [
            'invitation' => $invitation->load('plan'),
            // Current plan + upgrades only.
            'plans' => Plan::active()->where(fn ($q) => $q
                ->where('price', '>', max(0, (int) $invitation->plan?->price))
                ->orWhere('id', $invitation->plan_id))
                ->where('price', '>', 0)->get(),
        ]);
    }

    /** Live price preview with coupon (no order is created). */
    public function quote(Request $request, Invitation $invitation): JsonResponse
    {
        $data = $this->validated($request);
        $quote = $this->billing->quote($request->user(), Plan::findOrFail($data['plan_id']), $data['coupon'] ?? null);

        return response()->json([
            'subtotal' => Money::format($quote['subtotal']),
            'discount' => Money::format($quote['discount']),
            'total' => Money::format($quote['total']),
            'message' => $quote['coupon'] ? __('billing.coupon.applied', ['amount' => Money::format($quote['discount'])]) : null,
        ]);
    }

    public function checkout(Request $request, Invitation $invitation): View|RedirectResponse
    {
        $data = $this->validated($request);
        $result = $this->billing->checkout($request->user(), $invitation, Plan::findOrFail($data['plan_id']), $data['coupon'] ?? null);

        return $this->afterOrder($result['order'], $result['checkout']);
    }

    /** Retry payment for a pending/failed order. */
    public function pay(Order $order): View|RedirectResponse
    {
        return $this->afterOrder($order, $this->billing->startPayment($order));
    }

    /** Razorpay Checkout success callback: verified server-side before anything changes. */
    public function verify(Request $request, Order $order): RedirectResponse
    {
        $payload = $request->validate([
            'razorpay_order_id' => ['required', 'string', 'max:100'],
            'razorpay_payment_id' => ['required', 'string', 'max:100'],
            'razorpay_signature' => ['required', 'string', 'max:200'],
        ]);

        try {
            $order = $this->billing->confirmPayment($order, $payload);
        } catch (PaymentVerificationException) {
            return redirect()->route('orders.show', $order)->with('error', __('billing.verification_failed', ['number' => $order->number]));
        }

        if (! $order->isPaid()) {
            return redirect()->route('orders.show', $order)->with('error', __('billing.verification_failed', ['number' => $order->number]));
        }

        return $this->successRedirect($order);
    }

    public function orders(Request $request): View
    {
        return view('customer.billing.orders', [
            'orders' => $request->user()->orders()->with(['plan:id,name,name_mr', 'invitation:id,slug,bride_name_mr,groom_name_mr'])->latest()->paginate(15),
        ]);
    }

    public function show(Order $order): View
    {
        return view('customer.billing.order', [
            'order' => $order->load(['plan', 'invitation', 'payments' => fn ($q) => $q->latest()]),
            'gatewayConfigured' => $this->billing->gatewayConfigured(),
        ]);
    }

    private function afterOrder(Order $order, ?GatewayOrder $checkout): View|RedirectResponse
    {
        if ($order->fresh()->isPaid()) {
            return $this->successRedirect($order->fresh());
        }

        if (! $checkout) {
            return redirect()->route('orders.show', $order)->with('error', __('billing.gateway_unavailable', ['number' => $order->number]));
        }

        return view('customer.billing.checkout', ['order' => $order->load('plan', 'invitation', 'user'), 'checkout' => $checkout]);
    }

    private function successRedirect(Order $order): RedirectResponse
    {
        $target = $order->invitation
            ? route('invitations.builder', [$order->invitation, BuilderStep::Publish])
            : route('orders.show', $order);

        return redirect($target)->with('success', __('billing.paid_success', ['plan' => $order->plan->displayName()]));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'plan_id' => ['required', 'integer', Rule::exists('plans', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'coupon' => ['nullable', 'string', 'max:40'],
        ]);
    }
}
