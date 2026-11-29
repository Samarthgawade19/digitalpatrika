@php($autosaveMessages = ['saving' => __('builder.saving'), 'saved' => __('builder.autosaved'), 'failed' => __('builder.save_failed'), 'network' => __('builder.network_error'), 'unsaved' => __('builder.unsaved_warning')])
@php($members = $invitation->familyMembers)
<datalist id="relation-suggestions">
    @foreach (__('content.family.relations') as $relation)
        <option value="{{ $relation }}"></option>
    @endforeach
</datalist>

<div class="space-y-6">
    <p class="text-sm text-gray-600">{{ __('content.family.intro') }}</p>

    <div class="grid gap-6 lg:grid-cols-2">
        @foreach (\App\Enums\FamilySide::cases() as $side)
            @php($list = $members->where('side', $side)->values())
            <section class="rounded-xl border border-gray-200 p-4">
                <h2 class="mb-3 font-display text-lg text-brand-800">{{ $side->label() }}</h2>

                @forelse ($list as $member)
                    <div class="mb-3 rounded-lg bg-gray-50 p-3">
                        <form method="POST" action="{{ route('invitations.family.update', [$invitation, $member]) }}" x-data="autosaveForm(@js($autosaveMessages))" class="space-y-2">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="side" value="{{ $side->value }}">
                            <div class="grid gap-2 sm:grid-cols-3">
                                <x-input name="relation_mr" :id="'f'.$member->id.'_relation'" :label="__('content.family.relation_mr')" :value="$member->relation_mr" :use-old="false" list="relation-suggestions" maxlength="100" lang="mr" />
                                <div class="sm:col-span-2">
                                    <x-input name="names_mr" :id="'f'.$member->id.'_names'" :label="__('content.family.names_mr')" :value="$member->names_mr" :use-old="false" required maxlength="500" lang="mr" />
                                </div>
                            </div>
                            <x-input name="note_mr" :id="'f'.$member->id.'_note'" :label="__('content.family.note_mr')" :value="$member->note_mr" :use-old="false" maxlength="255" lang="mr" />
                            <p class="text-xs" role="status" aria-live="polite" :class="{ 'text-green-700': state === 'saved', 'text-red-600': state === 'error', 'text-gray-500': state === 'saving' }" x-text="message"></p>
                        </form>
                        <div class="mt-2 flex justify-end">
                            @include('customer.invitations.partials.move-delete', [
                                'moveRoute' => route('invitations.family.move', [$invitation, $member]),
                                'deleteRoute' => route('invitations.family.destroy', [$invitation, $member]),
                                'first' => $loop->first, 'last' => $loop->last,
                            ])
                        </div>
                    </div>
                @empty
                    <p class="mb-3 text-sm text-gray-500">{{ __('content.family.empty') }}</p>
                @endforelse

                {{-- Add to this side --}}
                <form method="POST" action="{{ route('invitations.family.store', $invitation) }}" class="space-y-2 rounded-lg border border-dashed border-brand-200 p-3">
                    @csrf
                    <input type="hidden" name="side" value="{{ $side->value }}">
                    <div class="grid gap-2 sm:grid-cols-3">
                        <x-input name="relation_mr" :id="'new_'.$side->value.'_relation'" :label="__('content.family.relation_mr')" :use-old="old('side') === $side->value" list="relation-suggestions" maxlength="100" lang="mr" />
                        <div class="sm:col-span-2">
                            <x-input name="names_mr" :id="'new_'.$side->value.'_names'" :label="__('content.family.names_mr')" :use-old="old('side') === $side->value" :placeholder="__('content.family.names_placeholder')" required maxlength="500" lang="mr" />
                        </div>
                    </div>
                    <x-input name="note_mr" :id="'new_'.$side->value.'_note'" :label="__('content.family.note_mr')" :use-old="old('side') === $side->value" :placeholder="__('content.family.note_placeholder')" maxlength="255" lang="mr" />
                    <x-button class="px-3 py-1.5">+ {{ __('content.family.add') }}</x-button>
                </form>
            </section>
        @endforeach
    </div>

    @include('customer.invitations.partials.step-nav')
</div>
