<x-layout :title="$seo['title']" :description="$seo['description']">
    <x-page-cover eyebrow="Galeri"
                  title="Galeri foto"
                  title-id="judul-galeri-foto"
                  intro="Dokumentasi kegiatan outbound, team building, adventure, dan MICE. Klik foto untuk memperbesar."
                  action-label="Lihat foto"
                  action-href="#judul-foto">
        <x-slot:meta>
            <p class="text-label font-semibold uppercase tracking-label text-mist">
                <span class="text-white">{{ str_pad((string) $photos->count(), 2, '0', STR_PAD_LEFT) }}</span> Foto
            </p>
        </x-slot:meta>
    </x-page-cover>

    <x-section aria-labelledby="judul-foto">
        <x-container>
            <div class="grid gap-6 lg:grid-cols-12 lg:gap-8" data-reveal>
                <div class="lg:col-span-6">
                    <x-eyebrow>Dokumentasi</x-eyebrow>
                    <h2 id="judul-foto" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                        {{ $current ? $current->name : 'Semua kegiatan' }}
                    </h2>
                </div>

                <p class="max-w-prose text-body-lg text-charcoal lg:col-span-5 lg:col-start-8 lg:self-end">
                    @if ($current)
                        {{ $photos->count() }} foto dari kegiatan {{ $current->name }}.
                    @else
                        Momen asli dari kegiatan kami di lapangan, dikelompokkan per jenis layanan.
                    @endif
                </p>
            </div>

            @if ($services->isNotEmpty())
                {{-- HP: satu dropdown, karena nama layanan panjang dan jumlahnya banyak. --}}
                <form method="get" action="{{ route('gallery.index') }}#judul-foto" class="mt-8 flex gap-3 lg:hidden" data-reveal>
                    <label for="filter-layanan" class="sr-only">Filter layanan</label>
                    <select id="filter-layanan" name="layanan" data-gallery-filter
                            class="min-h-12 w-full border border-navy/60 bg-white px-4 text-small font-semibold text-navy focus:border-navy">
                        <option value="">Semua kegiatan ({{ str_pad((string) $services->sum('photos_count'), 2, '0', STR_PAD_LEFT) }})</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->slug }}" @selected($current?->is($service))>
                                {{ $service->name }} ({{ str_pad((string) $service->photos_count, 2, '0', STR_PAD_LEFT) }})
                            </option>
                        @endforeach
                    </select>
                    <noscript>
                        <button type="submit" class="inline-flex min-h-12 items-center border-2 border-navy px-4 text-small font-semibold text-navy">Tampilkan</button>
                    </noscript>
                </form>

                {{-- Desktop: tab teks bergaris bawah. --}}
                <nav aria-label="Filter layanan" class="mt-10 hidden border-b border-line lg:block" data-reveal>
                    <ul class="flex flex-wrap gap-x-6">
                        @php
                            $tabs = collect([['href' => route('gallery.index').'#judul-foto', 'label' => 'Semua', 'count' => $services->sum('photos_count'), 'active' => ! $current]])
                                ->concat($services->map(fn ($service) => [
                                    'href' => route('gallery.index', ['layanan' => $service->slug]).'#judul-foto',
                                    'label' => $service->name,
                                    'count' => $service->photos_count,
                                    'active' => (bool) $current?->is($service),
                                ]));
                        @endphp

                        @foreach ($tabs as $tab)
                            <li>
                                <a href="{{ $tab['href'] }}"
                                   @class([
                                       '-mb-px inline-flex min-h-11 items-center gap-2 border-b-2 text-small font-semibold transition-colors duration-150',
                                       'border-navy text-navy' => $tab['active'],
                                       'border-transparent text-charcoal/80 hover:border-navy hover:text-navy' => ! $tab['active'],
                                   ])
                                   @if ($tab['active']) aria-current="page" @endif>
                                    <x-service-name :name="$tab['label']" />
                                    <span class="text-label font-semibold text-navy/55">{{ str_pad((string) $tab['count'], 2, '0', STR_PAD_LEFT) }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <x-photo-grid :photos="$photos" class="mt-10 lg:mt-12" />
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
