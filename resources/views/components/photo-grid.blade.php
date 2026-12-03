@props(['photos', 'group' => 'galeri', 'columns' => 'sm:grid-cols-2 lg:grid-cols-3'])

{{--
    Kumpulan foto dokumentasi. Tiap foto adalah tombol yang membuka lightbox
    (lihat resources/js/app.js); tanpa JavaScript foto tetap tampil sebagai gambar.
--}}
<ul {{ $attributes->merge(['class' => "grid gap-3 {$columns}"]) }}>
    @foreach ($photos as $photo)
        <li>
            <figure class="group relative overflow-hidden bg-mist">
                <button type="button"
                        data-lightbox="{{ $group }}"
                        data-full="{{ $photo->url() }}"
                        data-alt="{{ $photo->altText() }}"
                        data-caption="{{ $photo->caption }}"
                        class="block w-full cursor-zoom-in"
                        aria-label="Perbesar foto: {{ $photo->caption ?: $photo->altText() }}">
                    <img src="{{ $photo->url() }}"
                         alt="{{ $photo->altText() }}"
                         width="800" height="600"
                         loading="lazy" decoding="async"
                         class="aspect-[4/3] w-full object-cover transition-transform duration-500 ease-editorial group-hover:scale-[1.04]">
                </button>

                @if ($photo->caption)
                    <figcaption class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy/85 to-transparent px-4 pb-3 pt-10 text-small font-medium text-white">
                        {{ $photo->caption }}
                    </figcaption>
                @endif
            </figure>
        </li>
    @endforeach
</ul>

@once
    <dialog data-lightbox-dialog
            class="m-auto h-full max-h-none w-full max-w-none bg-transparent p-0 backdrop:bg-navy/90 open:flex open:items-center open:justify-center"
            aria-label="Penampil foto">
        <div class="relative flex max-h-full w-full max-w-5xl flex-col items-center px-4 py-6">
            <img data-lightbox-image src="" alt="" class="max-h-[78svh] w-auto max-w-full object-contain">
            <p data-lightbox-caption class="mt-4 min-h-6 text-center text-body text-white"></p>

            <div class="mt-3 flex items-center gap-3">
                <button type="button" data-lightbox-prev class="inline-flex min-h-11 min-w-11 items-center justify-center border border-white/40 px-4 text-small font-semibold text-white hover:bg-white/10" aria-label="Foto sebelumnya">&larr;</button>
                <span data-lightbox-count class="min-w-16 text-center text-small text-mist" aria-live="polite"></span>
                <button type="button" data-lightbox-next class="inline-flex min-h-11 min-w-11 items-center justify-center border border-white/40 px-4 text-small font-semibold text-white hover:bg-white/10" aria-label="Foto berikutnya">&rarr;</button>
            </div>

            <button type="button" data-lightbox-close class="absolute right-4 top-4 inline-flex min-h-11 min-w-11 items-center justify-center border border-white/40 text-white hover:bg-white/10" aria-label="Tutup">&times;</button>
        </div>
    </dialog>
@endonce
