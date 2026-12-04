@foreach ([[30, 34, 1.5], [78, 60, 2], [120, 30, 1.2], [108, 92, 1], [52, 104, .8]] as [$x, $y, $scale])
    <path d="M0 -10 L2.5 -2.5 10 0 2.5 2.5 0 10 -2.5 2.5 -10 0 -2.5 -2.5z"
          transform="translate({{ $x }} {{ $y }}) scale({{ $scale }})"
          class="{{ $loop->odd ? 's-c1' : 's-c2' }} season-twinkle" style="animation-delay: {{ $loop->index * 400 }}ms" />
@endforeach
<circle cx="12" cy="70" r="2.5" class="s-c3" />
<circle cx="95" cy="22" r="2" class="s-c1" />
<circle cx="138" cy="70" r="3" class="s-c2" />
<circle cx="66" cy="132" r="2.5" class="s-c3" />
