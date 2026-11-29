<x-layouts.admin :title="$invitation->brideDisplayName().' ❤ '.$invitation->groomDisplayName()">
    <div class="grid gap-6 lg:grid-cols-3">
        <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-display text-xl text-brand-800">{{ $invitation->brideDisplayName() }} ❤ {{ $invitation->groomDisplayName() }}</h2>
                    <p class="text-sm text-gray-500" dir="ltr">{{ $invitation->publicUrl() }}</p>
                </div>
                <x-status-badge :status="$invitation->status" />
            </div>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-gray-500">{{ __('admin.invitations.owner') }}</dt><dd><a class="text-brand-700 hover:underline" href="{{ route('admin.users.show', $invitation->user) }}">{{ $invitation->user->name }}</a> · {{ $invitation->user->email }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.common.template') }}</dt><dd>{{ $invitation->template->displayName() }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.common.plan') }}</dt><dd>{{ $invitation->plan?->displayName() ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.invitations.expires') }}</dt><dd>{{ $invitation->expires_at?->format('d-m-Y H:i') ?? '—' }} @if ($invitation->isExpired())<x-badge color="red">⌛</x-badge>@endif</dd></div>
                <div><dt class="text-gray-500">{{ __('builder.fields.wedding_date') }}</dt><dd>{{ $invitation->wedding_at?->format('d-m-Y H:i') ?? '—' }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.invitations.views') }}</dt><dd>{{ number_format($invitation->views_count) }}</dd></div>
                <div><dt class="text-gray-500">{{ __('builder.steps.events') }} / {{ __('builder.steps.gallery') }}</dt><dd>{{ $invitation->events->count() }} / {{ $invitation->gallery_images_count }}</dd></div>
                <div><dt class="text-gray-500">{{ __('admin.common.created') }}</dt><dd>{{ $invitation->created_at->format('d-m-Y') }}</dd></div>
                @if ($invitation->isSuspended())
                    <div class="sm:col-span-2"><dt class="text-gray-500">{{ __('admin.invitations.reason') }}</dt><dd class="text-red-700">{{ $invitation->suspension_reason ?: '—' }} ({{ $invitation->suspended_at?->format('d-m-Y') }})</dd></div>
                @endif
            </dl>
            <div class="mt-5 flex flex-wrap gap-2 text-sm">
                @if ($invitation->isLive())
                    <x-button variant="secondary" :href="$invitation->publicUrl()" target="_blank" rel="noopener">{{ __('admin.invitations.open_public') }} ↗</x-button>
                @endif
                <x-button variant="secondary" :href="route('invitations.preview', $invitation)" target="_blank" rel="noopener">{{ __('admin.invitations.preview') }} ↗</x-button>
                <x-button variant="secondary" :href="route('invitations.builder', [$invitation, \App\Enums\BuilderStep::Couple])">{{ __('admin.invitations.edit_content') }}</x-button>
            </div>
        </section>

        <div class="space-y-6">
            {{-- Client (managed service: the person who ordered on WhatsApp) --}}
            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="mb-3 font-semibold">{{ __('admin.invitations.client') }}</h3>
                @if ($clientWhatsapp)
                    <a href="{{ $clientWhatsapp }}" target="_blank" rel="noopener" class="mb-3 flex items-center justify-center gap-2 rounded-lg bg-[#25d366] px-4 py-2.5 text-sm font-semibold text-white">{{ __('admin.invitations.send_client') }}</a>
                @endif
                <form method="POST" action="{{ route('admin.invitations.client', $invitation) }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <x-input name="client_name" :label="__('admin.invitations.client_name')" :value="$invitation->client_name" maxlength="150" />
                    <x-input name="client_phone" type="tel" :label="__('admin.invitations.client_phone')" :value="$invitation->client_phone" inputmode="tel" maxlength="15" />
                    <x-textarea name="client_notes" :label="__('admin.invitations.client_notes')" :value="$invitation->client_notes" rows="2" maxlength="1000" />
                    <x-button variant="secondary" class="w-full">{{ __('admin.common.save') }}</x-button>
                </form>
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                @if ($invitation->isSuspended())
                    <form method="POST" action="{{ route('admin.invitations.unsuspend', $invitation) }}">
                        @csrf
                        <x-button class="w-full">{{ __('admin.invitations.unsuspend') }}</x-button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.invitations.suspend', $invitation) }}" class="space-y-3" x-data @submit="if (! confirm(@js(__('admin.common.confirm')))) $event.preventDefault()">
                        @csrf
                        <x-input name="reason" :label="__('admin.invitations.reason')" maxlength="255" />
                        <x-button variant="danger" class="w-full">{{ __('admin.invitations.suspend') }}</x-button>
                    </form>
                @endif
            </section>

            <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <h3 class="mb-3 font-semibold">{{ __('admin.invitations.change_plan') }}</h3>
                <form method="POST" action="{{ route('admin.invitations.plan', $invitation) }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <select name="plan_id" class="block w-full rounded-lg border-gray-300 text-sm" aria-label="{{ __('admin.common.plan') }}">
                        @unless (\App\Support\Features::planLimits())
                            <option value="" @selected($invitation->plan_id === null)>—</option>
                        @endunless
                        @foreach ($plans as $plan)
                            <option value="{{ $plan->id }}" @selected($invitation->plan_id === $plan->id)>{{ $plan->displayName() }} ({{ $plan->formattedPrice() }})</option>
                        @endforeach
                    </select>
                    <x-input name="expires_at" type="datetime-local" :label="__('admin.invitations.expires')" :value="$invitation->expires_at?->format('Y-m-d\TH:i')" />
                    <x-button class="w-full">{{ __('admin.common.save') }}</x-button>
                </form>
            </section>
        </div>
    </div>

    @if (\App\Support\Features::onlinePayments() || $invitation->orders->isNotEmpty())
        <h3 class="mb-2 mt-8 font-semibold">{{ __('admin.users.orders') }}</h3>
        @include('admin.orders.partials.table', ['orders' => $invitation->orders, 'showCustomer' => false])
    @endif
</x-layouts.admin>
