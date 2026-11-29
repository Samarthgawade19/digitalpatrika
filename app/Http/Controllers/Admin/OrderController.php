<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\BillingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private BillingService $billing) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $orders = Order::with(['user:id,name,email', 'plan:id,name', 'invitation:id,slug'])
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('number', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%"))))
            ->when(in_array($request->query('status'), array_column(OrderStatus::cases(), 'value'), true),
                fn ($query) => $query->where('status', $request->query('status')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'q'));
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load(['user', 'plan', 'coupon', 'invitation', 'payments' => fn ($q) => $q->latest()])]);
    }

    /** Record an offline payment (cash / UPI / bank transfer) received by the business. */
    public function markPaid(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'reference' => ['required', 'string', 'max:100'],
            'method' => ['nullable', 'string', 'in:upi,cash,bank_transfer,other'],
        ]);

        $this->billing->markPaidManually($order, $request->user(), $data['reference'], $data['method'] ?? null);

        return back()->with('success', __('admin.orders.marked_paid'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->billing->cancel($order, $request->user());

        return back()->with('success', __('admin.orders.cancelled'));
    }

    public function payments(Request $request): View
    {
        $payments = Payment::with('order:id,number,user_id', 'order.user:id,name,email')
            ->when($request->query('provider'), fn ($q, $p) => $q->where('provider', $p))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }
}
