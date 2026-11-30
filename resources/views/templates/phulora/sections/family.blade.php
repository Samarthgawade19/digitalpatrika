@if ($familyBride->isNotEmpty() || $familyGroom->isNotEmpty())
    <section class="inv-section pf-section pf-family-section reveal" id="family">
        @include('templates.phulora.parts.bunch', ['pos' => 'bl', 'class' => 'pf-family-bunch'])
        @include('templates.phulora.parts.heading')
        <div class="pf-family">
            @foreach (['bride' => $familyBride, 'groom' => $familyGroom] as $side => $members)
                @if ($members->isNotEmpty())
                    <div class="pf-family-side">
                        <h3 class="pf-family-title">{{ __('invitation.family_side.'.$side) }}</h3>
                        <ul class="pf-family-list">
                            @foreach ($members as $member)
                                <li>
                                    @if ($member->relation_mr)<span class="pf-family-relation">{{ $member->relation_mr }}</span>@endif
                                    <span class="pf-family-names">{{ $member->names_mr }}</span>
                                    @if ($member->note_mr)<span class="pf-family-note">{{ $member->note_mr }}</span>@endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </div>
    </section>
@endif
