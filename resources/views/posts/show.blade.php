@use('Illuminate\Support\Facades\Storage')

@php
    $paragraphs = preg_split('/\R{2,}/', trim($post->body)) ?: [];
@endphp

<x-layout :title="$seo['title']" :description="$seo['description']">
    <x-slot name="head">
        @include('partials.json-ld-breadcrumb', ['items' => [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Artikel', 'url' => route('posts.index')],
            ['name' => $post->title, 'url' => route('posts.show', $post->slug)],
        ]])
        @include('partials.json-ld-article', ['post' => $post])
    </x-slot>

    <article class="bg-white pb-12 pt-8 lg:pb-20 lg:pt-12" aria-labelledby="judul-artikel">
        <x-container>
            <nav aria-label="Breadcrumb" class="mb-8">
                <ol class="flex flex-wrap items-center gap-2 text-small text-charcoal">
                    <li><a href="{{ route('home') }}" class="inline-flex min-h-11 items-center underline decoration-line underline-offset-4 hover:text-navy hover:decoration-navy">Beranda</a></li>
                    <li aria-hidden="true" class="text-charcoal/40">/</li>
                    <li><a href="{{ route('posts.index') }}" class="inline-flex min-h-11 items-center underline decoration-line underline-offset-4 hover:text-navy hover:decoration-navy">Artikel</a></li>
                    <li aria-hidden="true" class="text-charcoal/40">/</li>
                    <li aria-current="page" class="text-navy">{{ $post->title }}</li>
                </ol>
            </nav>

            <header class="max-w-4xl">
                <x-eyebrow>Artikel</x-eyebrow>

                <h1 id="judul-artikel" class="mt-5 text-pretty font-display text-display font-bold tracking-display text-navy">
                    {{ $post->title }}
                </h1>

                <p class="mt-4 text-label font-semibold uppercase tracking-label text-charcoal">
                    {{ $post->published_at->translatedFormat('d F Y') }}
                </p>

                @if ($post->excerpt)
                    <p class="mt-6 max-w-prose text-lead text-charcoal">{{ $post->excerpt }}</p>
                @endif
            </header>

            @if ($post->cover_image)
                <figure class="mt-10">
                    <div class="overflow-hidden bg-mist">
                        <img src="{{ Storage::disk('media')->url($post->cover_image) }}"
                             alt="Sampul artikel {{ $post->title }}"
                             width="1200" height="675"
                             fetchpriority="high" loading="eager" decoding="async"
                             class="aspect-[16/9] w-full object-cover">
                    </div>
                </figure>
            @endif

            <div class="mt-10 max-w-prose">
                @foreach ($paragraphs as $paragraph)
                    <p class="mt-4 text-body-lg text-charcoal first:mt-0">{!! nl2br(e($paragraph)) !!}</p>
                @endforeach
            </div>

            <div class="mt-12 max-w-prose border-t border-line pt-8">
                <x-cta-card
                    title="Butuh bantuan merencanakan acara?"
                    text="Ceritakan kebutuhan, jumlah peserta, dan lokasi acara Anda. Konsultasi awal tidak dikenakan biaya."
                    button-label="Konsultasi Gratis" />
            </div>
        </x-container>
    </article>
</x-layout>
