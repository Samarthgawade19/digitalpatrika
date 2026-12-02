@if ($familyBride->isNotEmpty() || $familyGroom->isNotEmpty())
    <section class="inv-section inv-s-family pw-family reveal" id="family">
        @include('templates._shared.parts.heading')
        <div class="inv-family">
            @foreach (['bride' => $familyBride, 'groom' => $familyGroom] as $side => $members)
                @if ($members->isNotEmpty())
                    <div class="inv-family-side">
                        @include('templates.pichwai.parts.art', ['art' => 'lotus', 'class' => 'pw-family-lotus'])
                        <h3 class="inv-family-title">{{ __('invitation.family_side.'.$side) }}</h3>
                        <ul class="inv-family-list">
                            @foreach ($members as $member)
                                <li>
                                    @if ($member->relation_mr)<span class="inv-family-relation">{{ $member->relation_mr }}</span>@endif
                                    <span class="inv-family-names">{{ $member->names_mr }}</span>
                                    @if ($member->note_mr)<span class="inv-family-note">{{ $member->note_mr }}</span>@endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </div>
    </section>
@endif
