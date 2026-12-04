@use('App\Support\HeroImage')
@use('App\Support\WhatsApp')

@php
    // Beberapa banner aktif berfoto bergantian sebagai slide; teks hero memakai banner pertama.
    $slides = $banners
        ->filter(fn ($item) => $item->image_desktop || $item->image_mobile)
        ->take(6)
        ->map(fn ($item) => HeroImage::resolve($item))
        ->values();

    if ($slides->isEmpty()) {
        $slides = collect([HeroImage::resolve($banner)]);
    }

    $heroImage = $slides->first();
@endphp

<x-layout :title="$seo['title']" :description="$seo['description']">
    <x-slot name="head">
        <link rel="preload" as="image" href="{{ $heroImage['desktop'] }}"
              @if ($heroImage['desktop_srcset']) imagesrcset="{{ $heroImage['desktop_srcset'] }}" imagesizes="(min-width: 1280px) 544px, calc(50vw - 3rem)" @endif
              media="(min-width: 1024px)" fetchpriority="high">
        <link rel="preload" as="image" href="{{ $heroImage['mobile'] }}"
              @if ($heroImage['mobile_srcset']) imagesrcset="{{ $heroImage['mobile_srcset'] }}" imagesizes="calc(100vw - 2.5rem)" @endif
              media="(max-width: 1023px)" fetchpriority="high">
        @if ($isSpotlightPreview)
            <meta name="robots" content="noindex, nofollow">
        @endif
        @include('partials.json-ld-organization')
    </x-slot>

    {{-- Hero editorial: judul besar, foto sebagai bukti, area layanan sebagai penutup. --}}
    <section class="season-hero relative flex flex-col justify-center overflow-hidden bg-navy text-white focus-light sm:min-h-[calc(100svh_-_5.3125rem)]"
             aria-labelledby="judul-hero"
             @if ($spotlight) data-seasonal-campaign="{{ \Illuminate\Support\Str::slug($spotlight->name) }}" data-seasonal-placement="hero" @endif>
        @if ($spotlight?->hasTheme())
            <x-season-ornament :theme="$spotlight->theme" :full="$spotlight->hasFullTheme()" />
        @endif

        <x-container class="grid items-center gap-12 pb-14 pt-10 lg:grid-cols-12 lg:gap-10 lg:pb-20 lg:pt-16">
            <div class="lg:col-span-6">
                @if ($spotlight)
                    <x-eyebrow tone="dark" class="mb-5 animate-hero-rise" style="animation-delay: 40ms">
                        {{ $spotlight->label }}
                    </x-eyebrow>
                @endif

                <h1 id="judul-hero"
                    class="max-w-[15ch] animate-hero-slide font-display text-display font-bold tracking-display"
                    style="animation-delay: 80ms">
                    {{ config('site.headline') }}<span class="text-signal">.</span>
                </h1>

                <p class="mt-6 max-w-prose animate-hero-rise text-lead text-mist" style="animation-delay: 160ms">
                    {{ $spotlight?->hero_subheadline ?: ($banner?->subheadline ?: config('site.subheadline')) }}
                </p>

                <div class="mt-8 flex animate-hero-rise flex-col gap-3 sm:flex-row sm:gap-4" style="animation-delay: 240ms">
                    <x-button href="{{ $spotlight ? $spotlight->contactUrl() : WhatsApp::link() }}">
                        {{ $spotlight ? $spotlight->ctaLabel() : 'Konsultasi Gratis Sekarang' }}
                    </x-button>
                    <x-button href="{{ route('services.index') }}" variant="secondary">Lihat Program Kami</x-button>
                </div>

                <div class="mt-10 animate-hero-rise border-t border-white/20 pt-5" style="animation-delay: 320ms">
                    <p class="text-label font-semibold uppercase tracking-label text-mist">Area layanan</p>
                    <p class="mt-2 max-w-md text-small text-white">{{ config('site.service_area_summary') }}</p>
                </div>
            </div>

            {{-- Foto stok sementara dari Pexels; kreditnya dicatat internal, tidak ditampilkan. --}}
            <figure class="lg:col-span-6" @if ($slides->count() > 1) data-hero-slider @endif>
                <div class="relative grid overflow-hidden bg-mist">
                    @foreach ($slides as $slide)
                        <picture @class(['hero-slide [grid-area:1/1]', 'is-active' => $loop->first])
                                 @if (! $loop->first) aria-hidden="true" @endif>
                            <source media="(min-width: 1024px)"
                                    srcset="{{ $slide['desktop_srcset'] ?: $slide['desktop'] }}"
                                    sizes="(min-width: 1280px) 544px, calc(50vw - 3rem)">
                            <img src="{{ $slide['mobile'] }}"
                                 @if ($slide['mobile_srcset']) srcset="{{ $slide['mobile_srcset'] }}" sizes="calc(100vw - 2.5rem)" @endif
                                 width="{{ $slide['mobile_width'] }}"
                                 height="{{ $slide['mobile_height'] }}"
                                 alt="{{ $loop->first ? $slide['alt'] : '' }}"
                                 @if ($loop->first) fetchpriority="high" loading="eager" @else loading="lazy" @endif
                                 decoding="async"
                                 class="aspect-[7/4] h-full w-full object-cover lg:aspect-[6/5]">
                        </picture>
                    @endforeach

                    @if ($slides->count() > 1)
                        <div class="absolute bottom-3 left-3 flex gap-2" role="group" aria-label="Pilih foto">
                            @foreach ($slides as $slide)
                                <button type="button" data-hero-dot
                                        class="hero-dot"
                                        aria-label="Foto {{ $loop->iteration }}"
                                        @if ($loop->first) aria-current="true" @endif></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </figure>
        </x-container>
    </section>

    {{-- Strip audiens: satu baris berjalan, berhenti saat kursor di atasnya. --}}
    <div class="border-y border-line bg-white">
        <x-container class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:gap-8">
            <p class="shrink-0 text-label font-semibold uppercase tracking-label text-charcoal">Kami melayani</p>

            <div class="audience-marquee min-w-0 flex-1">
                <div class="audience-track items-center">
                    @foreach ([0, 1] as $copy)
                        <ul class="flex shrink-0 items-center gap-8 pr-8" @if ($copy === 1) aria-hidden="true" @endif>
                            @foreach (config('site.target_clients') as $client)
                                <li class="flex items-center gap-3 whitespace-nowrap text-small font-medium text-navy">
                                    <span class="h-1 w-1 shrink-0 bg-navy" aria-hidden="true"></span>
                                    {{ $client }}
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </x-container>
    </div>

    @if ($spotlight)
        <x-seasonal-spotlight :campaign="$spotlight" :services="$spotlightServices" />
    @endif

    {{-- Tentang singkat: heading dan paragraf pembuka di kiri, konteks dan fakta di kanan. --}}
    <x-section aria-labelledby="judul-siapa-kami">
        <x-container>
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-6" data-reveal>
                    <x-eyebrow>Tentang</x-eyebrow>
                    <h2 id="judul-siapa-kami" class="mt-5 font-display text-chapter font-bold tracking-heading text-navy">
                        Siapa Kami?
                    </h2>
                    <p class="mt-6 max-w-md text-lead text-navy">{{ config('site.about.intro.0') }}</p>
                    <div class="mt-8">
                        <x-text-link href="{{ route('about') }}" arrow>Selengkapnya tentang kami</x-text-link>
                    </div>
                </div>

                <div class="lg:col-span-6 lg:border-l lg:border-line lg:pl-10" data-reveal style="--reveal-delay: 100ms">
                    <p class="max-w-prose text-body-lg text-charcoal">{{ config('site.about.intro.1') }}</p>

                    <dl class="mt-10 border-t border-line pt-8">
                        <div>
                            <dt class="text-label font-semibold uppercase tracking-label text-charcoal">Cocok untuk</dt>
                            <dd class="mt-4">
                                <ul class="grid gap-x-6 gap-y-2 text-body text-charcoal sm:grid-cols-2">
                                    @foreach (config('site.target_clients') as $client)
                                        <li>{{ $client }}</li>
                                    @endforeach
                                </ul>
                            </dd>
                        </div>

                        <div class="mt-8">
                            <dt class="text-label font-semibold uppercase tracking-label text-charcoal">Area layanan</dt>
                            <dd class="mt-4 text-body text-charcoal">{{ config('site.service_area_summary') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </x-container>
    </x-section>

    {{-- Mengapa memilih kami: tiga pilar sebagai baris bernomor. --}}
    <x-section tone="mist" aria-labelledby="judul-pilar">
        <x-container>
            <div class="grid gap-8 lg:grid-cols-12 lg:gap-6">
                <div class="lg:col-span-6" data-reveal>
                    <x-eyebrow>Pilar</x-eyebrow>
                    <h2 id="judul-pilar" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                        Mengapa Memilih Kami
                    </h2>
                </div>

                <div class="lg:col-span-6 lg:self-end" data-reveal style="--reveal-delay: 100ms">
                    <p class="max-w-prose text-lead text-charcoal">
                        Tiga pilar yang kami jaga di setiap program.
                    </p>
                </div>
            </div>

            <div class="mt-12 border-t-2 border-navy lg:mt-16">
                @foreach (config('site.pillars') as $pillar)
                    <article class="grid gap-4 border-b border-line py-8 lg:grid-cols-12 lg:gap-6 lg:py-10">
                        <p class="font-display text-figure font-bold leading-none text-navy/[0.55] lg:col-span-2" aria-hidden="true">
                            {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                        </p>
                        <h3 class="font-display text-quote font-bold tracking-heading text-navy lg:col-span-4">
                            {{ $pillar['title'] }}
                        </h3>
                        <p class="max-w-prose text-body-lg text-charcoal lg:col-span-6">
                            {{ $pillar['text'] }}
                        </p>
                    </article>
                @endforeach
            </div>
        </x-container>
    </x-section>

    {{-- Index layanan: nomor, judul, ringkasan, foto. --}}
    <x-section aria-labelledby="judul-layanan">
        <x-container>
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                <div>
                    <x-eyebrow>Program</x-eyebrow>
                    <h2 id="judul-layanan" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                        Layanan kami
                    </h2>
                </div>

                <x-text-link href="{{ route('services.index') }}" arrow>Lihat semua layanan</x-text-link>
            </div>

            <div class="mt-10">
                <x-service-index :services="$services" />
            </div>

            <div class="mt-12 grid gap-6 border-t border-line pt-8 lg:grid-cols-12" data-reveal>
                <div class="lg:col-span-6">
                    <p class="text-label font-semibold uppercase tracking-label text-charcoal">Layanan pendukung</p>
                    <div class="mt-2">
                        <x-text-link href="{{ route('supporting-services.index') }}" arrow>Lihat layanan pendukung</x-text-link>
                    </div>
                </div>
                <div class="lg:col-span-6">
                    <p class="max-w-prose text-body-lg text-charcoal">{{ config('site.supporting_summary') }}</p>
                </div>
            </div>
        </x-container>
    </x-section>

    {{-- Strip dokumentasi: foto bertanda "Tampilkan di beranda"; tersembunyi selama kosong. --}}
    @if ($galleryPhotos->isNotEmpty())
        <x-section tone="mist" aria-labelledby="judul-dokumentasi">
            <x-container>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                    <div>
                        <x-eyebrow>Dokumentasi</x-eyebrow>
                        <h2 id="judul-dokumentasi" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                            Momen dari lapangan
                        </h2>
                    </div>
                    @if (\App\Support\PublicNavigation::gallery())
                        <x-text-link href="{{ route('gallery.index') }}" arrow>Lihat semua foto</x-text-link>
                    @endif
                </div>

                <x-photo-grid :photos="$galleryPhotos" group="beranda" :start="2" class="mt-10" data-reveal style="--reveal-delay: 100ms" />
            </x-container>
        </x-section>
    @endif

    @if ($testimonials->isNotEmpty())
        <x-section tone="mist" aria-labelledby="judul-testimoni">
            <x-container>
                <div class="grid gap-8 lg:grid-cols-12 lg:gap-6" data-reveal>
                    <div class="lg:col-span-6">
                        <x-eyebrow>Testimoni</x-eyebrow>
                        <h2 id="judul-testimoni" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                            Kata klien kami
                        </h2>
                    </div>

                    <div class="lg:col-span-6 lg:self-end">
                        <p class="max-w-prose text-lead text-charcoal">
                            Kutipan asli dari klien yang telah menyetujui namanya ditampilkan.
                        </p>
                    </div>
                </div>

                <ul class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-reveal style="--reveal-delay: 100ms">
                    @foreach ($testimonials as $testimonial)
                        <li class="flex h-full flex-col border-t-2 border-navy bg-white p-6 lg:p-8">
                            <blockquote class="flex-1">
                                <p class="font-display text-quote font-medium text-navy">&ldquo;{{ $testimonial->quote }}&rdquo;</p>
                            </blockquote>

                            <footer class="mt-6 border-t border-line pt-4">
                                <p class="font-semibold text-navy">{{ $testimonial->name }}</p>

                                @if ($testimonial->role)
                                    <p class="mt-1 text-small text-charcoal">{{ $testimonial->role }}</p>
                                @endif

                                @if ($testimonial->rating)
                                    <p class="mt-2 text-label font-semibold uppercase tracking-label text-charcoal">
                                        Penilaian {{ $testimonial->rating }}/5
                                    </p>
                                @endif
                            </footer>
                        </li>
                    @endforeach
                </ul>
            </x-container>
        </x-section>
    @endif

    {{-- Band CTA penuh, bukan kartu di tengah halaman. --}}
    <section class="bg-navy text-white focus-light" aria-labelledby="judul-cta" data-wa-hide>
        <x-container class="grid gap-10 py-16 lg:grid-cols-12 lg:py-24">
            <div class="lg:col-span-7" data-reveal>
                <x-eyebrow tone="dark">Mulai dari sini</x-eyebrow>
                <h2 id="judul-cta" class="mt-5 max-w-[18ch] font-display text-chapter font-bold tracking-heading">
                    Konsultasikan acara Anda.
                </h2>
                <p class="mt-5 max-w-prose text-lead text-mist">
                    Tim kami siap membantu merencanakan konsep acara Anda tanpa biaya tambahan.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:gap-4">
                    <x-button href="{{ WhatsApp::link() }}">Konsultasi Gratis Sekarang</x-button>
                    <x-button href="{{ route('contact') }}" variant="secondary">Isi Formulir Kontak</x-button>
                </div>
            </div>

            <div class="flex flex-col justify-end gap-6 border-t border-white/20 pt-6 lg:col-span-4 lg:col-start-9" data-reveal style="--reveal-delay: 100ms">
                <div>
                    <p class="text-label font-semibold uppercase tracking-label text-mist">WhatsApp</p>
                    <a href="{{ WhatsApp::link() }}" target="_blank" rel="noopener"
                       class="mt-1 inline-flex min-h-11 items-center text-lead font-semibold text-white underline decoration-white/40 underline-offset-4 transition-colors duration-150 hover:decoration-white">
                        {{ WhatsApp::display() }} <span class="sr-only"> (buka di tab baru)</span>
                    </a>
                </div>
                <div>
                    <p class="text-label font-semibold uppercase tracking-label text-mist">Email</p>
                    <a href="mailto:{{ config('site.email') }}"
                       class="mt-1 inline-flex min-h-11 items-center break-all text-body font-semibold text-white underline decoration-white/40 underline-offset-4 transition-colors duration-150 hover:decoration-white">
                        {{ config('site.email') }}
                    </a>
                </div>
                <div>
                    <p class="text-label font-semibold uppercase tracking-label text-mist">Basecamp</p>
                    <p class="mt-1 text-body text-white">{{ config('site.basecamp') }}</p>
                </div>
            </div>
        </x-container>
    </section>
</x-layout>
