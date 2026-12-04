@props(['season'])

@php
    $theme = $season->theme;
@endphp

{{--
    Bilah pengumuman musiman di atas header. Hanya tampil untuk musim bertema.
    Pada intensitas "penuh" ada untaian ornamen di bawahnya.
--}}
<div class="season-bar" data-season-bar>
    <x-container class="flex flex-wrap items-center justify-between gap-x-6 gap-y-1 py-2.5">
        <p class="flex min-w-0 items-center gap-3 text-small font-semibold">
            <span class="season-bar-dot h-2 w-2 shrink-0" aria-hidden="true"></span>
            <span class="min-w-0">{{ $season->label }}</span>
        </p>

        <a href="{{ $season->contactUrl() }}"
           class="inline-flex min-h-11 items-center gap-2 text-small font-semibold underline decoration-white/50 underline-offset-4 transition-colors duration-150 hover:decoration-white sm:min-h-0">
            {{ $season->ctaLabel() }}
            <span aria-hidden="true">&rarr;</span>
        </a>
    </x-container>
</div>

@if ($season->hasFullTheme())
    <div class="season-strip" aria-hidden="true">
        <svg class="block h-5 w-full" focusable="false">
            <defs>
                @switch($theme)
                    @case('natal')
                        <pattern id="season-pattern" width="44" height="20" patternUnits="userSpaceOnUse">
                            <path d="M0 3 Q22 13 44 3" fill="none" class="s-stroke" />
                            <circle cx="22" cy="12" r="3.4" class="s-c1" />
                            <circle cx="0" cy="3" r="2.6" class="s-c3" />
                            <circle cx="44" cy="3" r="2.6" class="s-c3" />
                            <circle cx="11" cy="9" r="2.4" class="s-c2" />
                            <circle cx="33" cy="9" r="2.4" class="s-c2" />
                        </pattern>
                        @break

                    @case('ramadan')
                        <pattern id="season-pattern" width="30" height="20" patternUnits="userSpaceOnUse">
                            <path d="M15 2 L22 10 15 18 8 10z" class="s-c1" />
                            <path d="M15 6 L18.5 10 15 14 11.5 10z" class="s-gold" />
                            <circle cx="0" cy="10" r="1.6" class="s-gold" />
                            <circle cx="30" cy="10" r="1.6" class="s-gold" />
                        </pattern>
                        @break

                    @case('agustus')
                        <pattern id="season-pattern" width="48" height="20" patternUnits="userSpaceOnUse">
                            <polygon points="0,0 24,0 12,18" class="s-c1" />
                            <polygon points="24,0 48,0 36,18" class="s-c2" stroke="#D3DEEC" stroke-width="1" />
                        </pattern>
                        @break

                    @case('tahun-baru')
                        <pattern id="season-pattern" width="64" height="20" patternUnits="userSpaceOnUse">
                            <path d="M0 -6 L1.5 -1.5 6 0 1.5 1.5 0 6 -1.5 1.5 -6 0 -1.5 -1.5z" transform="translate(12 10)" class="s-gold" />
                            <circle cx="30" cy="5" r="1.8" class="s-c3" />
                            <path d="M0 -4 L1 -1 4 0 1 1 0 4 -1 1 -4 0 -1 -1z" transform="translate(44 12)" class="s-c3" />
                            <circle cx="58" cy="7" r="1.6" class="s-gold" />
                        </pattern>
                        @break

                    @case('imlek')
                        <pattern id="season-pattern" width="40" height="20" patternUnits="userSpaceOnUse">
                            <line x1="20" y1="0" x2="20" y2="3" class="s-stroke" />
                            <ellipse cx="20" cy="8" rx="6" ry="5" class="s-c1" />
                            <rect x="17" y="12.5" width="6" height="1.8" class="s-gold" />
                            <line x1="20" y1="14.3" x2="20" y2="19" class="s-stroke" />
                        </pattern>
                        @break
                @endswitch
            </defs>
            <rect width="100%" height="100%" fill="url(#season-pattern)" />
        </svg>
    </div>
@endif
