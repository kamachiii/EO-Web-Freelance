@use('App\Support\WhatsApp')

@php
    $serviceDescription = $service->description ?: $service->excerpt;
    $whatsappMessage = 'Halo, saya ingin minta penawaran untuk '.$service->name.'.';
    $imageUrl = $service->imageUrl();
    $imageAlt = $service->imageAlt();
    $imageSrcset = $service->imageSrcset();
    $contactLink = route('contact', ['service' => $service->slug]);
@endphp

<x-layout :title="$seo['title']" :description="$seo['description']">
    <x-slot name="head">
        @include('partials.json-ld-breadcrumb', ['items' => [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Layanan', 'url' => route('services.index')],
            ['name' => $service->name, 'url' => route('services.show', $service)],
        ]])
    </x-slot>

    <section class="bg-white pb-12 pt-8 lg:pb-20 lg:pt-12" aria-labelledby="judul-layanan">
        <x-container>
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-2 text-small text-charcoal">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 items-center underline decoration-line underline-offset-4 hover:text-navy hover:decoration-navy">Beranda</a></li>
                    <li aria-hidden="true" class="text-charcoal/40">/</li>
                    <li><a href="{{ route('services.index') }}" class="inline-flex min-h-11 items-center underline decoration-line underline-offset-4 hover:text-navy hover:decoration-navy">Layanan</a></li>
                    <li aria-hidden="true" class="text-charcoal/40">/</li>
                    <li aria-current="page" class="text-navy"><x-service-name :name="$service->name" /></li>
                </ol>
            </nav>

            <div class="grid gap-12 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-6">
                    <x-eyebrow>Program</x-eyebrow>

                    <h1 id="judul-layanan" class="mt-5 max-w-[15ch] font-display text-display font-bold tracking-display text-navy">
                        <x-service-name :name="$service->name" />
                    </h1>

                    <p class="mt-6 max-w-prose text-lead text-charcoal">{{ $serviceDescription }}</p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:gap-4">
                        <x-button :href="WhatsApp::link($whatsappMessage)">Minta Penawaran</x-button>
                        <x-button :href="$contactLink" variant="outline">Isi Formulir Kontak</x-button>
                    </div>

                    <p class="mt-6 max-w-prose text-small text-charcoal">
                        Ceritakan jumlah peserta, lokasi, dan tanggal acara. Kami bantu susun konsepnya tanpa biaya konsultasi.
                    </p>
                </div>

                <div class="lg:col-span-6">
                    @if ($imageUrl)
                        {{-- Foto stok sementara dari Pexels; kreditnya dicatat internal, tidak ditampilkan. --}}
                        <figure>
                            <div class="overflow-hidden bg-mist">
                                <img src="{{ $imageUrl }}"
                                     @if ($imageSrcset) srcset="{{ $imageSrcset }}" sizes="(min-width: 1280px) 524px, (min-width: 1024px) calc(50vw - 3rem), calc(100vw - 2.5rem)" @endif
                                     alt="{{ $imageAlt }}"
                                     width="800" height="500"
                                     fetchpriority="high" loading="eager" decoding="async"
                                     class="aspect-[16/10] w-full object-cover">
                            </div>
                        </figure>
                    @else
                        <div class="flex aspect-[16/10] items-center justify-center bg-mist">
                            <img src="{{ asset('images/brand/logo-icon.svg') }}" width="320" height="320" alt="" class="w-32">
                        </div>
                    @endif

                    <div class="mt-8 bg-mist p-6 lg:p-8">
                        <h2 class="font-display text-card-lg font-bold text-navy">Konsultasi gratis</h2>

                        <p class="mt-3 max-w-prose text-body text-charcoal">
                            Tim kami siap membantu merencanakan konsep acara Anda tanpa biaya tambahan.
                        </p>

                        <ul class="mt-4 space-y-1 text-body">
                            <li>
                                <a href="{{ WhatsApp::link($whatsappMessage) }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="inline-flex min-h-11 items-center font-semibold text-navy underline decoration-navy/30 underline-offset-4 transition-colors duration-150 hover:decoration-navy">
                                    WhatsApp: {{ WhatsApp::display() }} <span class="sr-only"> (buka di tab baru)</span>
                                </a>
                            </li>
                            <li>
                                <a href="mailto:{{ config('site.email') }}"
                                   class="inline-flex min-h-11 items-center break-all font-semibold text-navy underline decoration-navy/30 underline-offset-4 transition-colors duration-150 hover:decoration-navy">
                                    {{ config('site.email') }}
                                </a>
                            </li>
                        </ul>

                        <p class="mt-5 text-label font-semibold uppercase tracking-label text-charcoal">Area layanan</p>
                        <p class="mt-2 text-small text-charcoal">{{ config('site.service_area_summary') }}</p>
                    </div>
                </div>
            </div>
        </x-container>
    </section>

    {{-- Rincian program: bidang yang belum dipastikan klien tidak ditampilkan. --}}
    @php
        $hasDetails = $service->hasProgramDetails();
        $facts = $service->programFacts();
    @endphp

    <x-section tone="mist" aria-labelledby="judul-rincian">
        <x-container class="grid gap-12 lg:grid-cols-12 lg:gap-10">
            @if ($hasDetails)
                <div class="lg:col-span-6" data-reveal>
                    <x-eyebrow>Rincian</x-eyebrow>
                    <h2 id="judul-rincian" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                        Isi program
                    </h2>

                    @if (filled($service->activities))
                        <ol class="mt-8 border-t-2 border-navy">
                            @foreach ($service->activities as $activity)
                                <li class="flex items-baseline gap-4 border-b border-line py-4 text-body-lg text-charcoal">
                                    <span class="font-display text-small font-bold tabular-nums text-charcoal" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span>{{ $activity }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    @if ($facts !== [])
                        <dl class="mt-8 grid gap-x-6 gap-y-5 sm:grid-cols-2">
                            @foreach ($facts as $label => $value)
                                <div @class(['sm:col-span-2' => $label === 'Lokasi'])>
                                    <dt class="text-label font-semibold uppercase tracking-label text-charcoal">{{ $label }}</dt>
                                    <dd class="mt-1 text-body-lg text-navy">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    @endif
                </div>
            @endif

            <div @class(['lg:col-span-6', 'lg:col-start-7' => $hasDetails]) data-reveal style="--reveal-delay: 100ms">
                @unless ($hasDetails)
                    <x-eyebrow>Penawaran</x-eyebrow>
                @endunless

                <h2 @if (! $hasDetails) id="judul-rincian" @endif class="{{ $hasDetails ? 'font-display text-card-lg font-bold tracking-heading text-navy' : 'mt-4 font-display text-chapter font-bold tracking-heading text-navy' }}">
                    Menyusun penawaran
                </h2>

                <p class="mt-4 max-w-prose text-body-lg text-charcoal">
                    Estimasi biaya disusun transparan mengikuti kebutuhan Anda. Agar penawaran tepat, sampaikan:
                </p>

                <ul class="mt-4 space-y-2 text-body-lg text-charcoal">
                    @foreach (['Jumlah peserta', 'Lokasi dan tanggal acara', 'Fasilitas yang diinginkan', 'Perkiraan anggaran'] as $need)
                        <li class="flex items-baseline gap-3">
                            <span class="h-1.5 w-1.5 shrink-0 translate-y-[-0.2em] bg-navy" aria-hidden="true"></span>
                            <span>{{ $need }}</span>
                        </li>
                    @endforeach
                </ul>

                <p class="mt-6 max-w-prose text-body text-charcoal">
                    Butuh konsumsi, dokumentasi, merchandise, atau perlengkapan acara?
                    <a href="{{ route('supporting-services.index') }}" class="font-semibold text-navy underline underline-offset-4 hover:decoration-2">Lihat layanan pendukung</a>.
                </p>
            </div>
        </x-container>
    </x-section>

    @if ($galleryPhotos->isNotEmpty())
        <x-section aria-labelledby="judul-foto-layanan">
            <x-container>
                <div data-reveal>
                    <x-eyebrow>Dokumentasi</x-eyebrow>
                    <h2 id="judul-foto-layanan" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                        Foto kegiatan
                    </h2>
                </div>

                <x-photo-grid :photos="$galleryPhotos" :group="'layanan'" class="mt-10" data-reveal style="--reveal-delay: 100ms" />
            </x-container>
        </x-section>
    @endif

    @if ($otherServices->isNotEmpty())
        <x-section aria-labelledby="judul-layanan-lain">
            <x-container>
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between" data-reveal>
                    <div>
                        <x-eyebrow>Jelajahi</x-eyebrow>
                        <h2 id="judul-layanan-lain" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                            Layanan lainnya
                        </h2>
                    </div>
                    <x-text-link href="{{ route('services.index') }}" arrow>Lihat semua layanan</x-text-link>
                </div>

                <div class="mt-10 grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3" data-reveal style="--reveal-delay: 100ms">
                    @foreach ($otherServices as $otherService)
                        <x-service-card :service="$otherService" :position="$loop->iteration" />
                    @endforeach
                </div>
            </x-container>
        </x-section>
    @endif

    <x-cta-section tone="mist" />
</x-layout>
