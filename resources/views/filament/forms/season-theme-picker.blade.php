@php
    use App\Support\SeasonTheme;

    $options = SeasonTheme::options();
    $palettes = SeasonTheme::palettes();
    $statePath = $getStatePath();
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{ state: $wire.$entangle('{{ $statePath }}') }" class="season-picker" role="radiogroup" aria-label="Tema tampilan musim">
        {{-- Tanpa tema --}}
        <button type="button"
                role="radio"
                x-on:click="state = null"
                x-bind:aria-checked="(state === null || state === '' || state === undefined) ? 'true' : 'false'"
                x-bind:class="{ 'is-selected': state === null || state === '' || state === undefined }"
                class="season-picker-card season-picker-none">
            <span class="season-picker-preview season-picker-preview-none" aria-hidden="true">
                <span class="season-picker-none-line"></span>
                <span class="season-picker-none-line is-short"></span>
            </span>
            <span class="season-picker-name">Tanpa tema</span>
            <span class="season-picker-hint">Situs tampil seperti biasa</span>
            <span class="season-picker-check" aria-hidden="true">&#10003;</span>
        </button>

        @foreach ($options as $key => $label)
            @php $p = $palettes[$key]; @endphp
            <button type="button"
                    role="radio"
                    x-on:click="state = '{{ $key }}'"
                    x-bind:aria-checked="state === '{{ $key }}' ? 'true' : 'false'"
                    x-bind:class="{ 'is-selected': state === '{{ $key }}' }"
                    class="season-picker-card">
                <span class="season-picker-preview" aria-hidden="true">
                    <span class="season-picker-bar" style="background: {{ $p['bar'] }}">
                        <i style="background: {{ $p['gold'] }}"></i>
                        <b style="background: {{ $p['gold'] }}"></b>
                    </span>
                    <span class="season-picker-hero">
                        <span class="season-picker-ornaments">
                            <i style="background: {{ $p['c1'] }}"></i>
                            <i style="background: {{ $p['c2'] }}"></i>
                            <i style="background: {{ $p['c3'] }}"></i>
                        </span>
                        <span class="season-picker-text"></span>
                        <span class="season-picker-text is-short"></span>
                    </span>
                    <span class="season-picker-trim" style="background: {{ $p['gold'] }}"></span>
                </span>
                <span class="season-picker-name">{{ $label }}</span>
                <span class="season-picker-hint">{{ $p['hint'] }}</span>
                <span class="season-picker-check" aria-hidden="true">&#10003;</span>
            </button>
        @endforeach
    </div>
</x-dynamic-component>
