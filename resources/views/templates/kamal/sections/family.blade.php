@if ($familyBride->isNotEmpty() || $familyGroom->isNotEmpty())
    <section class="inv-section km-section km-family-section reveal" id="family">
        @include('templates.kamal.parts.heading')
        <div class="km-family">
            @foreach (['bride' => $familyBride, 'groom' => $familyGroom] as $side => $members)
                @if ($members->isNotEmpty())
                    <div class="km-family-side km-family-side--{{ $side }}">
                        <h3 class="km-family-title">{{ __('invitation.family_side.'.$side) }}</h3>
                        <ul class="km-family-list">
                            @foreach ($members as $member)
                                <li>
                                    @if ($member->relation_mr)<span class="km-family-relation">{{ $member->relation_mr }}</span>@endif
                                    <span class="km-family-names">{{ $member->names_mr }}</span>
                                    @if ($member->note_mr)<span class="km-family-note">{{ $member->note_mr }}</span>@endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </div>
    </section>
@endif
