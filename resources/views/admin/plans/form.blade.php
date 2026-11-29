<x-layouts.admin :title="__('admin.plans.title').' — '.($plan->exists ? $plan->name : __('admin.common.create'))">
    <form method="POST" action="{{ $plan->exists ? route('admin.plans.update', $plan) : route('admin.plans.store') }}" class="max-w-3xl space-y-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        @csrf
        @if ($plan->exists) @method('PUT') @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <x-input name="code" :label="__('admin.plans.code')" :value="$plan->code" required maxlength="40" pattern="[A-Za-z0-9_\-]+" />
            <x-input name="price" type="number" step="0.01" min="0" :label="__('admin.plans.price')" :value="$plan->exists ? number_format($plan->price / 100, 2, '.', '') : null" required />
            <x-input name="name" :label="__('admin.common.name')" :value="$plan->name" required maxlength="100" />
            <x-input name="name_mr" :label="__('admin.templates.name_mr')" :value="$plan->name_mr" maxlength="150" lang="mr" />
            <x-textarea name="description" :label="__('admin.templates.description')" :value="$plan->description" rows="2" maxlength="1000" />
            <x-textarea name="description_mr" :label="__('admin.templates.description_mr')" :value="$plan->description_mr" rows="2" maxlength="1000" lang="mr" />
            <x-input name="validity_days" type="number" min="1" :label="__('admin.plans.validity_days')" :hint="__('admin.plans.validity_hint')" :value="$plan->validity_days" />
            <x-input name="sort_order" type="number" min="0" :label="__('admin.common.sort_order')" :value="$plan->sort_order ?? 0" required />
            <x-input name="max_gallery_images" type="number" min="0" :label="__('admin.plans.max_gallery_images')" :value="$plan->max_gallery_images" required />
            <x-input name="max_events" type="number" min="0" :label="__('admin.plans.max_events')" :value="$plan->max_events" required />
        </div>

        <fieldset class="grid gap-2 sm:grid-cols-2">
            @foreach (['allows_music', 'allows_video', 'allows_background_video', 'allows_premium_templates', 'removes_branding', 'is_featured', 'is_active'] as $flag)
                <label class="flex items-center gap-2 text-sm">
                    <input type="hidden" name="{{ $flag }}" value="0">
                    <input type="checkbox" name="{{ $flag }}" value="1" class="rounded border-gray-300 text-brand-700" @checked(old($flag, $plan->{$flag}))>
                    {{ $flag === 'is_active' ? __('admin.common.active') : __('admin.plans.'.$flag) }}
                </label>
            @endforeach
        </fieldset>

        <div class="flex gap-3">
            <x-button>{{ __('admin.common.save') }}</x-button>
            <x-button variant="secondary" :href="route('admin.plans.index')">{{ __('admin.common.back') }}</x-button>
        </div>
    </form>
</x-layouts.admin>
