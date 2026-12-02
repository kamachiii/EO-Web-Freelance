@props([
    'href' => null,
    'type' => 'submit', // hanya dipakai saat merender <button> (tanpa href)
    'variant' => 'primary', // primary | secondary | outline
    'wrap' => false, // teks CTA panjang boleh turun baris
])

@php
    $variants = [
        // Tombol utama: latar signal, teks navy, hover signal-hover (docs/DESIGN.md bagian 7).
        'primary' => 'bg-signal text-navy hover:bg-signal-hover',
        // Tombol sekunder untuk latar navy: garis putih 2 px, teks putih.
        'secondary' => 'border-2 border-white text-white hover:bg-white/10',
        // Tombol sekunder untuk latar terang: garis dan teks navy.
        'outline' => 'border-2 border-navy text-navy hover:bg-mist',
    ];

    $classes = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-button px-[22px] py-3.5 text-center text-body font-semibold tracking-ui no-underline transition-colors duration-150 disabled:opacity-60 '.($wrap ? 'whitespace-normal' : 'whitespace-nowrap').' '.($variants[$variant] ?? $variants['primary']);
    $opensNewTab = $href && str_starts_with($href, 'https://wa.me/');
@endphp

@if ($href)
    {{-- Tautan wa.me selalu dibuka di tab baru supaya pengunjung tidak meninggalkan situs. --}}
    <a {{ $attributes->merge(['class' => $classes]) }}
       @if ($opensNewTab) target="_blank" rel="noopener" @endif
       href="{{ $href }}">
        {{ $slot }}
        @if ($opensNewTab)
            <span class="sr-only">(buka di tab baru)</span>
        @endif
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }} type="{{ $type }}">
        {{ $slot }}
    </button>
@endif
