@props([
    'campaign',
    'services',
])

@php
    // Musim bertema dengan minimal dua program menampilkannya sebagai carousel;
    // selain itu tetap daftar bernomor.
    $asCarousel = $campaign->hasTheme() && $services->count() >= 2;
@endphp

{{-- Band sorotan musim: hanya muncul saat ada kampanye aktif. --}}
<section id="sorotan-musim"
         aria-labelledby="judul-sorotan-musim"
         class="border-y border-line bg-mist"
         data-seasonal-campaign="{{ \Illuminate\Support\Str::slug($campaign->name) }}"
         data-seasonal-placement="spotlight">
    <x-container class="grid gap-8 py-10 lg:grid-cols-12 lg:gap-10 lg:py-14">
        <div @class(['lg:col-span-5' => ! $asCarousel, 'lg:col-span-7' => $asCarousel]) data-reveal>
            <x-eyebrow>Sedang dicari saat ini</x-eyebrow>

            <h2 id="judul-sorotan-musim" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                {{ $campaign->spotlightTitle() }}
            </h2>

            <p class="mt-3 text-label font-semibold uppercase tracking-label text-charcoal">
                {{ $campaign->periodLabel() }}
            </p>

            @if ($campaign->spotlightDescription())
                <p class="mt-5 max-w-prose text-body-lg text-charcoal">
                    {{ $campaign->spotlightDescription() }}
                </p>
            @endif

            @if ($campaign->audienceList())
                <div class="mt-6">
                    <p class="text-label font-semibold uppercase tracking-label text-charcoal">Cocok untuk</p>
                    <ul class="mt-3 flex flex-wrap gap-2">
                        @foreach ($campaign->audienceList() as $audience)
                            <li class="border border-navy/60 bg-white px-3 py-1.5 text-small font-semibold text-navy">{{ $audience }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        @if ($asCarousel)
            <div class="flex flex-col justify-end gap-3 sm:flex-row sm:items-end lg:col-span-5 lg:col-start-8 lg:flex-col lg:items-stretch" data-reveal style="--reveal-delay: 100ms">
                <x-button href="{{ $campaign->contactUrl() }}" :wrap="true">
                    {{ $campaign->ctaLabel() }}
                </x-button>
                <x-button href="{{ route('services.index') }}" variant="outline">
                    Lihat Program Kami
                </x-button>
            </div>

            <div class="min-w-0 lg:col-span-12" data-reveal style="--reveal-delay: 150ms">
                <x-season-programs :services="$services" />
            </div>
        @else
            <div class="lg:col-span-7" data-reveal style="--reveal-delay: 100ms">
                @if ($services->isNotEmpty())
                    <ol class="border-t border-line">
                        @foreach ($services as $index => $service)
                            <li class="border-b border-line">
                                <a href="{{ route('services.show', $service) }}"
                                   class="group flex min-h-11 items-center justify-between gap-4 py-4">
                                    <span class="flex min-w-0 items-baseline gap-4">
                                        <span class="font-display text-small font-bold tabular-nums text-charcoal">
                                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="text-card font-semibold text-navy underline-offset-4 group-hover:underline group-focus-visible:underline">
                                            {{ $service->name }}
                                        </span>
                                    </span>

                                    <x-site-icon name="arrow-right" class="h-5 w-5 shrink-0 text-navy transition-transform duration-150 group-hover:translate-x-1" />
                                </a>
                            </li>
                        @endforeach
                    </ol>
                @endif

                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <x-button href="{{ $campaign->contactUrl() }}"
                              :wrap="true">
                        {{ $campaign->ctaLabel() }}
                    </x-button>
                    <x-button href="{{ route('services.index') }}" variant="outline">
                        Lihat Program Kami
                    </x-button>
                </div>
            </div>
        @endif
    </x-container>
</section>
