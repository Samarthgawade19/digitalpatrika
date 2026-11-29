<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Services\ActivityLogger;
use App\Support\Money;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlanController extends Controller
{
    private const FLAGS = ['allows_music', 'allows_video', 'allows_background_video', 'allows_premium_templates', 'removes_branding', 'is_active', 'is_featured'];

    public function __construct(private ActivityLogger $activity) {}

    public function index(): View
    {
        return view('admin.plans.index', [
            'plans' => Plan::withTrashed()->withCount(['invitations', 'orders'])->orderBy('sort_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.plans.form', ['plan' => new Plan(['currency' => 'INR', 'is_active' => true, 'max_events' => 3, 'max_gallery_images' => 10])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $plan = Plan::create($this->validated($request));
        $this->activity->log('admin.plan_created', $plan, ['code' => $plan->code, 'price' => $plan->price]);

        return redirect()->route('admin.plans.index')->with('success', __('admin.common.saved'));
    }

    public function edit(Plan $plan): View
    {
        return view('admin.plans.form', compact('plan'));
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $before = $plan->only(['price', 'is_active', 'validity_days']);
        $plan->update($this->validated($request, $plan));
        $this->activity->log('admin.plan_updated', $plan, ['code' => $plan->code, 'before' => $before, 'after' => $plan->only(['price', 'is_active', 'validity_days'])]);

        return redirect()->route('admin.plans.index')->with('success', __('admin.common.saved'));
    }

    /** Plans with history are deactivated instead of deleted (orders keep their snapshot). */
    public function destroy(Plan $plan): RedirectResponse
    {
        if ($plan->orders()->exists() || $plan->invitations()->exists()) {
            $plan->update(['is_active' => false]);
            $this->activity->log('admin.plan_deactivated', $plan, ['code' => $plan->code]);

            return back()->with('success', __('admin.plans.in_use'));
        }

        $plan->delete();
        $this->activity->log('admin.plan_deleted', $plan, ['code' => $plan->code]);

        return back()->with('success', __('admin.common.deleted'));
    }

    private function validated(Request $request, ?Plan $plan = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'alpha_dash', 'max:40', Rule::unique('plans', 'code')->ignore($plan?->id)],
            'name' => ['required', 'string', 'max:100'],
            'name_mr' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'description_mr' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000', 'decimal:0,2'],
            'validity_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'max_gallery_images' => ['required', 'integer', 'min:0', 'max:500'],
            'max_events' => ['required', 'integer', 'min:0', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:1000'],
            ...array_fill_keys(self::FLAGS, ['nullable', 'boolean']),
        ]);

        $data['price'] = Money::toMinor($data['price']);
        $data['currency'] = 'INR';
        foreach (self::FLAGS as $flag) {
            $data[$flag] = (bool) ($data[$flag] ?? false);
        }

        return $data;
    }
}
