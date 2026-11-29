<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CouponType;
use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Plan;
use App\Services\ActivityLogger;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function __construct(private ActivityLogger $activity) {}

    public function index(): View
    {
        return view('admin.coupons.index', ['coupons' => Coupon::with('plan:id,name')->latest()->paginate(25)]);
    }

    public function create(): View
    {
        return view('admin.coupons.form', ['coupon' => new Coupon(['type' => CouponType::Percent, 'is_active' => true]), 'plans' => Plan::orderBy('sort_order')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $coupon = Coupon::create($this->validated($request));
        $this->activity->log('admin.coupon_created', $coupon, ['code' => $coupon->code]);

        return redirect()->route('admin.coupons.index')->with('success', __('admin.common.saved'));
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.form', ['coupon' => $coupon, 'plans' => Plan::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($this->validated($request, $coupon));
        $this->activity->log('admin.coupon_updated', $coupon, ['code' => $coupon->code]);

        return redirect()->route('admin.coupons.index')->with('success', __('admin.common.saved'));
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete(); // soft delete: redemptions/orders keep their history
        $this->activity->log('admin.coupon_deleted', $coupon, ['code' => $coupon->code]);

        return back()->with('success', __('admin.common.deleted'));
    }

    private function validated(Request $request, ?Coupon $coupon = null): array
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'code' => ['required', 'alpha_dash', 'max:40', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::enum(CouponType::class)],
            'value' => ['required', 'numeric', 'min:0.01', 'decimal:0,2', Rule::when($request->input('type') === 'percent', ['max:100'])],
            'max_discount' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'min_order_amount' => ['nullable', 'numeric', 'min:0', 'decimal:0,2'],
            'plan_id' => ['nullable', 'integer', Rule::exists('plans', 'id')],
            'max_redemptions' => ['nullable', 'integer', 'min:1'],
            'max_per_user' => ['nullable', 'integer', 'min:1'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Percent coupons store a whole percentage; fixed coupons store paise.
        $data['value'] = $data['type'] === CouponType::Percent->value ? (int) round($data['value']) : Money::toMinor($data['value']);
        $data['max_discount'] = isset($data['max_discount']) ? Money::toMinor($data['max_discount']) : null;
        $data['min_order_amount'] = isset($data['min_order_amount']) ? Money::toMinor($data['min_order_amount']) : null;
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        return $data;
    }
}
