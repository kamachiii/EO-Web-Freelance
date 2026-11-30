@use('Illuminate\Support\Facades\Storage')

<x-layout :title="$seo['title']" :description="$seo['description']">
    <x-page-cover eyebrow="Portofolio"
                  title="Portofolio"
                  title-id="judul-portofolio"
                  intro="Dokumentasi event yang sudah kami tangani. Setiap cerita di bawah hanya ditampilkan setelah klien mengizinkan."
                  action-label="Lihat galeri"
                  action-href="#judul-galeri">
        <x-slot:meta>
            <p class="text-label font-semibold uppercase tracking-label text-mist">
                <span class="text-white">{{ str_pad((string) $items->count(), 2, '0', STR_PAD_LEFT) }}</span> Event
            </p>
        </x-slot:meta>
    </x-page-cover>

    <x-section aria-labelledby="judul-galeri">
        <x-container>
            <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal>
                <div class="lg:col-span-7">
                    <x-eyebrow>Galeri</x-eyebrow>
                    <h2 id="judul-galeri" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                        Cerita event
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="max-w-prose text-lead text-charcoal">
                        Pilih salah satu event untuk melihat kebutuhan, lokasi, dan cerita singkatnya.
                    </p>
                </div>
            </div>

            <ul class="mt-10 grid gap-px border-y border-line bg-line sm:grid-cols-2 lg:grid-cols-3" data-reveal style="--reveal-delay: 100ms">
                @foreach ($items as $item)
                    <li class="bg-white">
                        <article class="group relative flex h-full flex-col">
                            @if ($item->image)
                                <div class="overflow-hidden bg-mist">
                                    <img src="{{ Storage::disk('media')->url($item->image) }}"
                                         alt="Foto event {{ $item->title }}"
                                         width="800" height="450"
                                         loading="lazy" decoding="async"
                                         class="aspect-[16/9] w-full object-cover transition-transform duration-500 ease-editorial group-hover:scale-[1.03] group-focus-within:scale-[1.03]">
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-5 lg:p-6">
                                <p class="text-label font-semibold uppercase tracking-label text-charcoal">
                                    {{ $item->event_date?->translatedFormat('d M Y') ?? 'Tanpa tanggal' }}
                                </p>

                                <h3 class="mt-3 text-pretty font-display text-card-lg font-bold tracking-heading text-navy">
                                    <a href="{{ route('portfolio.show', $item->slug) }}"
                                       aria-label="Lihat cerita {{ $item->title }}"
                                       class="after:absolute after:inset-0 after:z-10">
                                        {{ $item->title }}
                                    </a>
                                </h3>

                                @if ($item->client_name || $item->location)
                                    <p class="mt-2 text-small text-charcoal">
                                        {{ collect([$item->client_name, $item->location])->filter()->implode(' · ') }}
                                    </p>
                                @endif

                                @if ($item->description)
                                    <p class="mt-3 text-small text-charcoal">
                                        {{ str($item->description)->limit(140) }}
                                    </p>
                                @endif

                                <span aria-hidden="true" class="mt-auto inline-flex min-h-11 items-center gap-2 pt-4 text-label font-semibold uppercase tracking-label text-navy">
                                    <span class="underline-offset-4 group-hover:underline group-focus-within:underline">Lihat cerita</span>
                                    <x-site-icon name="arrow-up-right" class="h-4 w-4 transition-transform duration-300 ease-editorial group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-focus-within:-translate-y-0.5 group-focus-within:translate-x-0.5" />
                                </span>
                            </div>
                        </article>
                    </li>
                @endforeach
            </ul>
        </x-container>
    </x-section>

    <x-section tone="mist">
        <x-container class="pb-10" data-reveal>
            <x-cta-card
                title="Ingin acara seperti ini?"
                text="Ceritakan kebutuhan, jumlah peserta, dan lokasi acara Anda. Kami bantu susun konsepnya."
                button-label="Diskusikan Acara" />
        </x-container>
    </x-section>
</x-layout>
