{{-- Reference layout: bride card | couple photo | groom card, relatives listed under each. --}}
<section class="inv-section pp-couple reveal" id="couple">
    @include('templates._shared.parts.heading')

    <div class="pp-couple-grid">
        @foreach ([['bride', $brideTitle, $bride, $invitation->bride_about_mr, $familyBride, $bridePhoto], ['groom', $groomTitle, $groom, $invitation->groom_about_mr, $familyGroom, $groomPhoto]] as $i => [$side, $title, $name, $about, $relatives, $photo])
            <div class="pp-person pp-person-{{ $side }}">
                @if ($photo)<img class="pp-person-photo" src="{{ $photo }}" alt="{{ $name }}" loading="lazy">@endif
                <h3 class="pp-person-name">{{ $title }} {{ $name }}</h3>
                @if ($about)<p class="pp-person-about">{{ $about }}</p>@endif
                @if ($relatives->isNotEmpty())
                    <ul class="pp-relatives">
                        @foreach ($relatives as $member)
                            <li>{{ $member->names_mr }}@if ($member->note_mr) {{ $member->note_mr }}@endif</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            @if ($i === 0)
                <div class="pp-couple-photo">
                    @if ($couplePhoto)
                        <img src="{{ $couplePhoto }}" alt="{{ $bride }} ❤ {{ $groom }}" loading="lazy">
                    @else
                        <div class="pp-couple-placeholder" aria-hidden="true">
                            <span>{{ \App\Support\Initial::of($bride) }}</span><span class="pp-heart">❤</span><span>{{ \App\Support\Initial::of($groom) }}</span>
                        </div>
                    @endif
                </div>
            @endif
        @endforeach
    </div>
</section>
