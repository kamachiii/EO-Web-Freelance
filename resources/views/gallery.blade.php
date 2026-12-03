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
            <div data-reveal>
                <x-eyebrow>Dokumentasi</x-eyebrow>
                <h2 id="judul-foto" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                    {{ $current ? $current->name : 'Semua kegiatan' }}
                </h2>
            </div>

            @if ($services->isNotEmpty())
                <nav aria-label="Filter layanan" class="mt-8 flex flex-wrap gap-2" data-reveal>
                    <a href="{{ route('gallery.index') }}#judul-foto"
                       @class([
                           'inline-flex min-h-11 items-center border px-4 text-small font-semibold transition-colors duration-150',
                           'border-navy bg-navy text-white' => ! $current,
                           'border-line text-navy hover:border-navy' => $current,
                       ])
                       @if (! $current) aria-current="page" @endif>Semua</a>

                    @foreach ($services as $service)
                        <a href="{{ route('gallery.index', ['layanan' => $service->slug]) }}#judul-foto"
                           @class([
                               'inline-flex min-h-11 items-center border px-4 text-small font-semibold transition-colors duration-150',
                               'border-navy bg-navy text-white' => $current?->is($service),
                               'border-line text-navy hover:border-navy' => ! $current?->is($service),
                           ])
                           @if ($current?->is($service)) aria-current="page" @endif>
                            <x-service-name :name="$service->name" />
                        </a>
                    @endforeach
                </nav>
            @endif

            <x-photo-grid :photos="$photos" class="mt-10" data-reveal />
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
