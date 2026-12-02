{{-- Chandelier sparkles: tiny twinkling stars. $spots = [[x%, y%, size px, delay s], ...]. --}}
<div class="mk-sparkles" aria-hidden="true">
    @foreach ($spots as [$x, $y, $s, $d])
        <i style="left: {{ $x }}%; top: {{ $y }}%; --s: {{ $s }}px; --d: {{ $d }}s"></i>
    @endforeach
</div>
