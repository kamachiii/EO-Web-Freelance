@php
    use App\Support\SeasonTheme;

    $color = fn ($value, string $fallback): string => SeasonTheme::isHex($value) ? $value : $fallback;

    $vars = '--season-bar:'.$color($bar ?? null, '#7a1426')
        .';--season-gold:'.$color($gold ?? null, '#f2c14e')
        .';--season-c1:'.$color($c1 ?? null, '#c8102e')
        .';--season-c2:'.$color($c2 ?? null, '#1f7a4d')
        .';--season-c3:'.$color($c3 ?? null, '#f2c14e');

    $ornamentView = array_key_exists((string) ($ornament ?? ''), SeasonTheme::ornamentChoices()) ? 'season.ornaments.'.$ornament : null;
    $stripView = array_key_exists((string) ($strip ?? ''), SeasonTheme::stripChoices()) ? 'season.strips.'.$strip : null;
@endphp

{{-- Pratinjau langsung: bilah, untaian, dan hero dengan ornamen asli situs. --}}
<div class="theme-preview" style="{{ $vars }}" role="img" aria-label="Pratinjau tema {{ $name ?: 'baru' }}">
    <div class="theme-preview-bar">
        <i></i>
        <span>{{ $name ?: 'Nama tema' }}</span>
    </div>

    @if ($stripView)
        <svg class="theme-preview-strip" focusable="false" aria-hidden="true">
            <defs>
                @include($stripView)
            </defs>
            <rect width="100%" height="100%" fill="url(#season-pattern)" />
        </svg>
    @endif

    <div class="theme-preview-hero">
        <div class="theme-preview-copy">
            <b></b>
            <b class="is-wide"></b>
            <b class="is-short"></b>
        </div>

        @if ($ornamentView)
            <svg viewBox="0 0 150 150" class="theme-preview-ornament" focusable="false" aria-hidden="true">
                @include($ornamentView)
            </svg>
        @endif
    </div>
</div>
