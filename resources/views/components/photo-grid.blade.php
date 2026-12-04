@props(['photos', 'group' => 'galeri', 'start' => 3])

@php
    $photos = collect($photos)->values();
    $rows = [];
    $starts = [];
    $offset = 0;

    foreach (\App\Support\PhotoRows::sizes($photos->count(), (int) $start) as $size) {
        $starts[] = $offset;
        $rows[] = $photos->slice($offset, $size)->values();
        $offset += $size;
    }

    $wideRows = 0;
@endphp

{{--
    Kumpulan foto dokumentasi dalam baris editorial: tiga foto, dua foto (7/5 lalu 5/7),
    dan seterusnya (lihat PhotoRows). Tiap foto adalah tombol yang membuka lightbox
    (resources/js/app.js); tanpa JavaScript foto tetap tampil. Keterangan ada di bawah
    foto, bukan di atasnya.
--}}
<div {{ $attributes->merge(['class' => 'space-y-8 lg:space-y-12']) }}>
    @foreach ($rows as $row)
        @php
            $size = $row->count();
            $flip = $size === 2 && ($wideRows++ % 2 === 1);
        @endphp

        <ul @class([
            'grid grid-cols-2 gap-x-3 gap-y-6 md:grid-cols-12 md:gap-x-6',
        ]) data-reveal>
            @foreach ($row as $i => $photo)
                @php
                    $number = str_pad((string) ($starts[$loop->parent->index] + $i + 1), 2, '0', STR_PAD_LEFT);

                    $item = match ($size) {
                        1 => 'col-span-2 md:col-span-12',
                        2 => 'col-span-2 md:col-span-6 '.(($i === 0) === ! $flip ? 'lg:col-span-7' : 'lg:col-span-5'),
                        default => ($i === 0 ? 'col-span-2' : 'col-span-1').' md:col-span-4',
                    };

                    $frame = match ($size) {
                        1 => 'aspect-[4/3] md:aspect-[21/9]',
                        2 => 'aspect-[4/3] lg:aspect-auto lg:h-[26rem]',
                        default => ($i === 0 ? 'aspect-[4/3]' : 'aspect-square').' md:aspect-[4/5] lg:aspect-auto lg:h-[22rem]',
                    };
                @endphp

                <li class="{{ $item }}">
                    <figure class="group">
                        <button type="button"
                                data-lightbox="{{ $group }}"
                                data-full="{{ $photo->url() }}"
                                data-alt="{{ $photo->altText() }}"
                                data-caption="{{ $photo->caption }}"
                                data-service="{{ $photo->service?->name }}"
                                class="block w-full cursor-zoom-in overflow-hidden bg-mist"
                                aria-label="Perbesar foto {{ $number }}: {{ $photo->caption ?: $photo->altText() }}">
                            <img src="{{ $photo->url() }}"
                                 alt="{{ $photo->altText() }}"
                                 width="800" height="600"
                                 loading="lazy" decoding="async"
                                 class="{{ $frame }} w-full object-cover transition-transform duration-500 ease-editorial group-hover:scale-[1.03]">
                        </button>

                        <figcaption class="mt-3 flex items-baseline gap-3 border-t border-line pt-3">
                            <span class="text-label font-semibold tracking-label text-navy/55" aria-hidden="true">{{ $number }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-small text-charcoal group-hover:underline group-hover:underline-offset-4">{{ $photo->caption ?: $photo->altText() }}</span>
                                @if ($photo->service)
                                    <span class="mt-1 block text-label font-semibold uppercase tracking-label text-charcoal/70">
                                        <x-service-name :name="$photo->service->name" />
                                    </span>
                                @endif
                            </span>
                        </figcaption>
                    </figure>
                </li>
            @endforeach
        </ul>
    @endforeach
</div>

@once
    {{-- Lightbox: navy solid, bilah atas (nomor + tutup), foto, bilah bawah (navigasi + keterangan). --}}
    <dialog data-lightbox-dialog autofocus tabindex="-1"
            class="outline-none m-0 h-full max-h-none w-full max-w-none bg-navy p-0 text-white backdrop:bg-navy open:flex open:flex-col focus-light"
            aria-label="Penampil foto">
        <div class="flex items-center justify-between gap-4 border-b border-white/20 px-5 py-3 lg:px-12">
            <p class="min-w-0 truncate text-label font-semibold uppercase tracking-label text-mist" aria-live="polite">
                <span data-lightbox-count class="text-white"></span>
                <span data-lightbox-service></span>
            </p>
            <button type="button" data-lightbox-close class="inline-flex min-h-11 shrink-0 items-center gap-2 border-2 border-white px-4 text-small font-semibold text-white hover:bg-white/10">
                Tutup <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <div data-lightbox-stage class="flex min-h-0 flex-1 items-center justify-center px-5 py-6 lg:px-12">
            <img data-lightbox-image src="" alt="" class="max-h-[calc(100svh-15rem)] w-auto max-w-full object-contain lg:max-h-[calc(100svh-11rem)]">
        </div>

        <div class="border-t border-white/20 px-5 py-4 lg:px-12">
            <div class="grid items-center gap-4 lg:grid-cols-[auto_1fr_auto]">
                <p data-lightbox-caption class="min-h-6 text-body-lg text-white lg:order-2 lg:text-center"></p>
                <div class="flex items-center justify-between gap-3 lg:contents">
                    <button type="button" data-lightbox-prev class="inline-flex min-h-11 items-center gap-2 border-2 border-white/60 px-4 text-small font-semibold text-white hover:bg-white/10 lg:order-1">
                        <span aria-hidden="true">&larr;</span> Sebelumnya
                    </button>
                    <button type="button" data-lightbox-next class="inline-flex min-h-11 items-center gap-2 border-2 border-white/60 px-4 text-small font-semibold text-white hover:bg-white/10 lg:order-3">
                        Berikutnya <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>
            </div>
        </div>
    </dialog>
@endonce
