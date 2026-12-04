@props(['services'])

{{--
    Carousel program musim ini: geser dengan jari, tombol, atau papan ketik.
    Tanpa JavaScript tetap bisa digulir mendatar. Tombol hanya muncul saat
    isinya tidak muat satu layar.
--}}
<div data-carousel role="region" aria-roledescription="carousel" aria-label="Program untuk musim ini">
    <div class="flex items-end justify-between gap-4">
        <p class="text-label font-semibold uppercase tracking-label text-charcoal">Program untuk musim ini</p>

        <div class="hidden gap-2" data-carousel-controls>
            <button type="button" data-carousel-prev
                    class="inline-flex h-11 w-11 items-center justify-center border-2 border-navy text-navy transition-colors duration-150 hover:bg-navy hover:text-white disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:text-navy"
                    aria-label="Program sebelumnya">
                <span aria-hidden="true">&larr;</span>
            </button>
            <button type="button" data-carousel-next
                    class="inline-flex h-11 w-11 items-center justify-center border-2 border-navy text-navy transition-colors duration-150 hover:bg-navy hover:text-white disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:text-navy"
                    aria-label="Program berikutnya">
                <span aria-hidden="true">&rarr;</span>
            </button>
        </div>
    </div>

    <ul data-carousel-track tabindex="0" aria-label="Daftar program"
        class="season-track mt-4 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-3">
        @foreach ($services as $service)
            <li class="w-[78%] shrink-0 snap-start sm:w-[44%] lg:w-[calc((100%-2.5rem)/3)]"
                aria-roledescription="slide" aria-label="{{ $loop->iteration }} dari {{ $services->count() }}">
                <a href="{{ route('services.show', $service) }}" class="group block h-full border-t-2 border-navy bg-white">
                    @if ($service->imageUrl())
                        <span class="block overflow-hidden bg-mist">
                            <img src="{{ $service->imageUrl() }}"
                                 @if ($service->imageSrcset()) srcset="{{ $service->imageSrcset() }}" sizes="(min-width: 1024px) 360px, 78vw" @endif
                                 alt="{{ $service->imageAlt() }}"
                                 width="800" height="500" loading="lazy" decoding="async"
                                 class="aspect-[16/10] w-full object-cover transition-transform duration-500 ease-editorial group-hover:scale-[1.03]">
                        </span>
                    @endif

                    <span class="flex items-baseline gap-3 px-1 pb-4 pt-4">
                        <span class="font-display text-small font-bold tabular-nums text-charcoal">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="min-w-0">
                            <span class="block text-card-lg font-semibold text-navy underline-offset-4 group-hover:underline">{{ $service->name }}</span>
                            @if ($service->excerpt)
                                <span class="mt-2 block text-small text-charcoal">{{ \Illuminate\Support\Str::limit($service->excerpt, 90) }}</span>
                            @endif
                        </span>
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</div>
