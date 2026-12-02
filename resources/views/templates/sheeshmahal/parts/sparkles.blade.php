{{-- Reflections glinting off the mirrors. $spots = [[x%, y%, size px, delay s], ...]. --}}
<div class="shm-sparkles" aria-hidden="true">
    @foreach ($spots as [$x, $y, $s, $d])
        <i style="left: {{ $x }}%; top: {{ $y }}%; --s: {{ $s }}px; --d: {{ $d }}s"></i>
    @endforeach
</div>
