@use('Illuminate\Support\Facades\Storage')

<x-layout :title="$seo['title']" :description="$seo['description']">
    <x-page-cover eyebrow="Artikel"
                  title="Artikel"
                  title-id="judul-artikel"
                  intro="Panduan dan catatan seputar perencanaan outbound, team building, gathering, dan MICE."
                  action-label="Lihat artikel"
                  action-href="#judul-daftar-artikel">
        <x-slot:meta>
            <p class="text-label font-semibold uppercase tracking-label text-mist">
                <span class="text-white">{{ str_pad((string) $posts->count(), 2, '0', STR_PAD_LEFT) }}</span> Tulisan
            </p>
        </x-slot:meta>
    </x-page-cover>

    <x-section aria-labelledby="judul-daftar-artikel">
        <x-container>
            <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal>
                <div class="lg:col-span-7">
                    <x-eyebrow>Index</x-eyebrow>
                    <h2 id="judul-daftar-artikel" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                        Semua artikel
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="max-w-prose text-lead text-charcoal">
                        Pilih topik yang paling dekat dengan kebutuhan acara Anda.
                    </p>
                </div>
            </div>

            <ul class="mt-10 grid gap-px border-y border-line bg-line md:grid-cols-2" data-reveal style="--reveal-delay: 100ms">
                @foreach ($posts as $post)
                    <li class="bg-white">
                        <article class="group relative flex h-full flex-col">
                            @if ($post->cover_image)
                                <div class="overflow-hidden bg-mist">
                                    <img src="{{ Storage::disk('media')->url($post->cover_image) }}"
                                         alt="Sampul artikel {{ $post->title }}"
                                         width="800" height="450"
                                         loading="lazy" decoding="async"
                                         class="aspect-[16/9] w-full object-cover transition-transform duration-500 ease-editorial group-hover:scale-[1.03] group-focus-within:scale-[1.03]">
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-5 lg:p-6">
                                <p class="text-label font-semibold uppercase tracking-label text-charcoal">
                                    {{ $post->published_at->translatedFormat('d F Y') }}
                                </p>

                                <h3 class="mt-3 text-pretty font-display text-card-lg font-bold tracking-heading text-navy">
                                    <a href="{{ route('posts.show', $post->slug) }}"
                                       aria-label="Baca artikel {{ $post->title }}"
                                       class="after:absolute after:inset-0 after:z-10">
                                        {{ $post->title }}
                                    </a>
                                </h3>

                                @if ($post->excerpt)
                                    <p class="mt-3 text-small text-charcoal">{{ $post->excerpt }}</p>
                                @endif

                                <span aria-hidden="true" class="mt-auto inline-flex min-h-11 items-center gap-2 pt-4 text-label font-semibold uppercase tracking-label text-navy">
                                    <span class="underline-offset-4 group-hover:underline group-focus-within:underline">Baca artikel</span>
                                    <x-site-icon name="arrow-up-right" class="h-4 w-4 transition-transform duration-300 ease-editorial group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-focus-within:-translate-y-0.5 group-focus-within:translate-x-0.5" />
                                </span>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>
        </x-container>
    </x-section>
</x-layout>
