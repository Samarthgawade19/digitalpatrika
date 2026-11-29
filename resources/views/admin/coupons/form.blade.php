<x-layouts.admin :title="__('admin.coupons.title').' — '.($coupon->exists ? $coupon->code : __('admin.common.create'))">
    @php($isPercent = old('type', $coupon->type?->value ?? 'percent') === 'percent')
    <form method="POST" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}" class="max-w-3xl space-y-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        @csrf
        @if ($coupon->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="code" :label="__('admin.coupons.code')" :value="$coupon->code" required maxlength="40" class="font-mono uppercase" />
            <x-input name="description" :label="__('admin.coupons.description')" :value="$coupon->description" maxlength="255" />
            <div>
                <label for="type" class="mb-1 block text-sm font-medium text-gray-700">{{ __('admin.coupons.type') }}</label>
                <select id="type" name="type" class="block w-full rounded-lg border-gray-300">
                    <option value="percent" @selected($isPercent)>{{ __('admin.coupons.percent') }}</option>
                    <option value="fixed" @selected(! $isPercent)>{{ __('admin.coupons.fixed') }}</option>
                </select>
            </div>
            <x-input name="value" type="number" step="0.01" min="0.01" :label="__('admin.coupons.value')" required
                :value="$coupon->exists ? ($coupon->type === \App\Enums\CouponType::Percent ? $coupon->value : number_format($coupon->value / 100, 2, '.', '')) : null" />
            <x-input name="max_discount" type="number" step="0.01" min="0" :label="__('admin.coupons.max_discount')" :value="$coupon->max_discount ? number_format($coupon->max_discount / 100, 2, '.', '') : null" />
            <x-input name="min_order_amount" type="number" step="0.01" min="0" :label="__('admin.coupons.min_order_amount')" :value="$coupon->min_order_amount ? number_format($coupon->min_order_amount / 100, 2, '.', '') : null" />
            <div>
                <label for="plan_id" class="mb-1 block text-sm font-medium text-gray-700">{{ __('admin.coupons.plan') }}</label>
                <select id="plan_id" name="plan_id" class="block w-full rounded-lg border-gray-300">
                    <option value="">{{ __('admin.coupons.any_plan') }}</option>
                    @foreach ($plans as $plan)
                        <option value="{{ $plan->id }}" @selected((int) old('plan_id', $coupon->plan_id) === $plan->id)>{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <x-input name="max_redemptions" type="number" min="1" :label="__('admin.coupons.max_redemptions')" :value="$coupon->max_redemptions" />
            <x-input name="max_per_user" type="number" min="1" :label="__('admin.coupons.max_per_user')" :value="$coupon->max_per_user" />
            <x-input name="starts_at" type="datetime-local" :label="__('admin.coupons.starts_at')" :value="$coupon->starts_at?->format('Y-m-d\TH:i')" />
            <x-input name="ends_at" type="datetime-local" :label="__('admin.coupons.ends_at')" :value="$coupon->ends_at?->format('Y-m-d\TH:i')" />
        </div>
        <label class="flex items-center gap-2 text-sm">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-brand-700" @checked(old('is_active', $coupon->is_active))>
            {{ __('admin.common.active') }}
        </label>
        <div class="flex gap-3">
            <x-button>{{ __('admin.common.save') }}</x-button>
            <x-button variant="secondary" :href="route('admin.coupons.index')">{{ __('admin.common.back') }}</x-button>
        </div>
    </form>
</x-layouts.admin>
