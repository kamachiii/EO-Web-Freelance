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
    </x-container>
</div>

@if ($season->hasFullTheme())
    <div class="season-strip" aria-hidden="true">
        <svg class="block h-5 w-full" focusable="false">
            <defs>
                @includeIf('season.strips.'.\App\Support\SeasonTheme::strip($theme))
            </defs>
            <rect width="100%" height="100%" fill="url(#season-pattern)" />
        </svg>
    </div>
@endif
