@use('App\Support\WhatsApp')
@use('Illuminate\Support\Facades\Storage')

@php
    $paragraphs = $item->description
        ? preg_split('/\R{2,}/', trim($item->description)) ?: []
        : [];
    $whatsappMessage = 'Halo, saya ingin bertanya tentang event '.$item->title.'.';
@endphp

<x-layout :title="$seo['title']" :description="$seo['description']">
    <x-slot name="head">
        @include('partials.json-ld-breadcrumb', ['items' => [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Portofolio', 'url' => route('portfolio.index')],
            ['name' => $item->title, 'url' => route('portfolio.show', $item->slug)],
        ]])
    </x-slot>

    <section class="bg-white pb-12 pt-8 lg:pb-20 lg:pt-12" aria-labelledby="judul-portofolio">
        <x-container>
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-2 text-small text-charcoal">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 items-center underline decoration-line underline-offset-4 hover:text-navy hover:decoration-navy">Beranda</a></li>
                    <li aria-hidden="true" class="text-charcoal/40">/</li>
                    <li><a href="{{ route('portfolio.index') }}" class="inline-flex min-h-11 items-center underline decoration-line underline-offset-4 hover:text-navy hover:decoration-navy">Portofolio</a></li>
                    <li aria-hidden="true" class="text-charcoal/40">/</li>
                    <li aria-current="page" class="text-navy">{{ $item->title }}</li>
                </ol>
            </nav>

            <div class="grid gap-12 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-6">
                    <x-eyebrow>Portofolio</x-eyebrow>

                    <h1 id="judul-portofolio" class="mt-5 max-w-[18ch] font-display text-display font-bold tracking-display text-navy">
                        {{ $item->title }}
                    </h1>

                    <dl class="mt-8 divide-y divide-line border-y border-line">
                        @if ($item->event_date)
                            <div class="grid gap-1 py-3 sm:grid-cols-[8rem_1fr] sm:items-center sm:gap-3">
                                <dt class="text-label font-semibold uppercase tracking-label text-charcoal">Tanggal</dt>
                                <dd class="text-body text-navy">{{ $item->event_date->translatedFormat('d F Y') }}</dd>
                            </div>
                        @endif

                        @if ($item->client_name)
                            <div class="grid gap-1 py-3 sm:grid-cols-[8rem_1fr] sm:items-center sm:gap-3">
                                <dt class="text-label font-semibold uppercase tracking-label text-charcoal">Klien</dt>
                                <dd class="text-body text-navy">{{ $item->client_name }}</dd>
                            </div>
                        @endif

                        @if ($item->location)
                            <div class="grid gap-1 py-3 sm:grid-cols-[8rem_1fr] sm:items-center sm:gap-3">
                                <dt class="text-label font-semibold uppercase tracking-label text-charcoal">Lokasi</dt>
                                <dd class="text-body text-navy">{{ $item->location }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:gap-4">
                        <x-button :href="WhatsApp::link($whatsappMessage)">Diskusikan Acara Serupa</x-button>
                        <x-button href="{{ route('portfolio.index') }}" variant="outline">Lihat Portofolio Lain</x-button>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    @if ($item->image)
                        <figure>
                            <div class="overflow-hidden bg-mist">
                                <img src="{{ Storage::disk('media')->url($item->image) }}"
                                     alt="Foto event {{ $item->title }}"
                                     width="800" height="500"
                                     fetchpriority="high" loading="eager" decoding="async"
                                     class="aspect-[16/10] w-full object-cover">
                            </div>
                        </figure>
                    @endif
                </div>
            </div>

            @if ($paragraphs !== [])
                <div class="mt-12 max-w-prose border-t border-line pt-8 lg:mt-16">
                    @foreach ($paragraphs as $paragraph)
                        <p class="mt-4 text-body-lg text-charcoal first:mt-0">{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                </div>
            @endif
        </x-container>
    </section>
</x-layout>
