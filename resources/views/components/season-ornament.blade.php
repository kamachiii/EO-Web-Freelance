@props(['theme', 'full' => false])

{{--
    Ornamen gantung di sudut hero. Hiasan murni: disembunyikan dari pembaca layar.
    Warna lewat variabel CSS tema (resources/css/app.css); gerak hanya di intensitas
    "penuh" dan mati otomatis bila pengunjung memilih kurangi gerakan.
--}}
<div {{ $attributes->class(['season-ornament pointer-events-none absolute right-3 top-0 z-10 hidden w-28 sm:block sm:right-8 lg:w-36', 'is-animated' => $full]) }}
     aria-hidden="true">
    <svg viewBox="0 0 150 150" class="h-auto w-full" focusable="false">
        @switch($theme)
            @case('natal')
                <g class="season-sway">
                    <line x1="35" y1="0" x2="35" y2="52" class="s-stroke" />
                    <rect x="30" y="50" width="10" height="6" class="s-gold" />
                    <circle cx="35" cy="72" r="16" class="s-c1" />
                    <ellipse cx="29" cy="66" rx="4" ry="6" fill="#fff" opacity=".35" />
                </g>
                <g class="season-sway season-sway-b">
                    <line x1="80" y1="0" x2="80" y2="88" class="s-stroke" />
                    <rect x="75" y="86" width="10" height="6" class="s-gold" />
                    <circle cx="80" cy="108" r="18" class="s-c2" />
                    <ellipse cx="73" cy="101" rx="4.5" ry="7" fill="#fff" opacity=".3" />
                </g>
                <g class="season-sway season-sway-c">
                    <line x1="122" y1="0" x2="122" y2="40" class="s-stroke" />
                    <rect x="117" y="38" width="10" height="6" class="s-gold" />
                    <circle cx="122" cy="56" r="14" class="s-c3" />
                    <ellipse cx="117" cy="51" rx="3.5" ry="5" fill="#fff" opacity=".4" />
                </g>
                @break

            @case('ramadan')
                <g class="season-sway">
                    <line x1="38" y1="0" x2="38" y2="34" class="s-stroke" />
                    <polygon points="28,34 48,34 44,43 32,43" class="s-c2" />
                    <rect x="30" y="43" width="16" height="42" rx="7" class="s-c1" />
                    <rect x="35" y="48" width="6" height="32" rx="3" class="s-c2" opacity=".55" />
                    <polygon points="32,85 44,85 41,92 35,92" class="s-c2" />
                    <line x1="38" y1="92" x2="38" y2="106" class="s-stroke" />
                </g>
                <g class="season-sway season-sway-b">
                    <line x1="86" y1="0" x2="86" y2="66" class="s-stroke" />
                    <polygon points="78,66 94,66 91,73 81,73" class="s-c2" />
                    <rect x="79" y="73" width="14" height="34" rx="6" class="s-c3" />
                    <rect x="83" y="77" width="6" height="26" rx="3" class="s-c2" opacity=".6" />
                    <polygon points="81,107 91,107 89,113 83,113" class="s-c2" />
                    <line x1="86" y1="113" x2="86" y2="125" class="s-stroke" />
                </g>
                <g class="season-sway season-sway-c">
                    <line x1="126" y1="0" x2="126" y2="22" class="s-stroke" />
                    <mask id="season-crescent">
                        <rect width="150" height="150" fill="#fff" />
                        <circle cx="134" cy="42" r="12" fill="#000" />
                    </mask>
                    <circle cx="126" cy="46" r="15" class="s-gold" mask="url(#season-crescent)" />
                    <path d="M139 56 l1.8 4.2 4.2 1.8 -4.2 1.8 -1.8 4.2 -1.8 -4.2 -4.2 -1.8 4.2 -1.8z" class="s-gold" />
                </g>
                @break

            @case('agustus')
                <path d="M0 4 Q75 34 150 10" fill="none" class="s-stroke" />
                <g class="season-sway">
                    <polygon points="6,9 24,9 15,31" class="s-c1" />
                    <polygon points="31,15 49,15 40,37" class="s-c2" />
                    <polygon points="56,19 74,19 65,41" class="s-c1" />
                    <polygon points="81,20 99,20 90,42" class="s-c2" />
                    <polygon points="106,18 124,18 115,40" class="s-c1" />
                    <polygon points="131,13 149,13 140,35" class="s-c2" />
                </g>
                @break

            @case('tahun-baru')
                @foreach ([[30, 34, 1.5], [78, 60, 2], [120, 30, 1.2], [108, 92, 1], [52, 104, .8]] as [$x, $y, $scale])
                    <path d="M0 -10 L2.5 -2.5 10 0 2.5 2.5 0 10 -2.5 2.5 -10 0 -2.5 -2.5z"
                          transform="translate({{ $x }} {{ $y }}) scale({{ $scale }})"
                          class="{{ $loop->odd ? 's-c1' : 's-c2' }} season-twinkle" style="animation-delay: {{ $loop->index * 400 }}ms" />
                @endforeach
                <circle cx="12" cy="70" r="2.5" class="s-c3" />
                <circle cx="95" cy="22" r="2" class="s-c1" />
                <circle cx="138" cy="70" r="3" class="s-c2" />
                <circle cx="66" cy="132" r="2.5" class="s-c3" />
                @break

            @case('imlek')
                <g class="season-sway">
                    <line x1="45" y1="0" x2="45" y2="34" class="s-stroke" />
                    <rect x="36" y="33" width="18" height="5" class="s-gold" />
                    <ellipse cx="45" cy="54" rx="19" ry="16" class="s-c1" />
                    <rect x="37" y="68" width="16" height="4" class="s-gold" />
                    <line x1="45" y1="72" x2="45" y2="96" class="s-stroke" />
                    <line x1="40" y1="72" x2="40" y2="90" class="s-stroke" />
                    <line x1="50" y1="72" x2="50" y2="90" class="s-stroke" />
                    <ellipse cx="45" cy="54" rx="6" ry="16" fill="none" class="s-stroke" opacity=".6" />
                </g>
                <g class="season-sway season-sway-b">
                    <line x1="108" y1="0" x2="108" y2="56" class="s-stroke" />
                    <rect x="100" y="55" width="16" height="5" class="s-gold" />
                    <ellipse cx="108" cy="74" rx="17" ry="14" class="s-c3" />
                    <rect x="101" y="86" width="14" height="4" class="s-gold" />
                    <line x1="108" y1="90" x2="108" y2="112" class="s-stroke" />
                    <line x1="104" y1="90" x2="104" y2="106" class="s-stroke" />
                    <line x1="112" y1="90" x2="112" y2="106" class="s-stroke" />
                    <ellipse cx="108" cy="74" rx="5" ry="14" fill="none" class="s-stroke" opacity=".6" />
                </g>
                @break
        @endswitch
    </svg>
</div>
