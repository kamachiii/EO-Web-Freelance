@use('App\Support\WhatsApp')

<x-layout :title="$seo['title']" :description="$seo['description']">
    <x-page-cover eyebrow="Paket"
                  title="Paket Layanan"
                  title-id="judul-paket"
                  intro="Pilihan paket untuk memudahkan perencanaan. Harga dan cakupan final disusun setelah kebutuhan acara Anda diketahui."
                  action-label="Lihat paket"
                  action-href="#judul-daftar-paket">
        <x-slot:meta>
            <p class="text-label font-semibold uppercase tracking-label text-mist">
                <span class="text-white">{{ str_pad((string) $packages->count(), 2, '0', STR_PAD_LEFT) }}</span> Paket
            </p>
        </x-slot:meta>
    </x-page-cover>

    <x-section aria-labelledby="judul-daftar-paket">
        <x-container>
            <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal>
                <div class="lg:col-span-7">
                    <x-eyebrow>Pilihan</x-eyebrow>
                    <h2 id="judul-daftar-paket" class="mt-4 font-display text-chapter font-bold tracking-heading text-navy">
                        Paket yang tersedia
                    </h2>
                </div>
                <div class="lg:col-span-5">
                    <p class="max-w-prose text-lead text-charcoal">
                        Setiap paket bisa disesuaikan dengan jumlah peserta, lokasi, dan tujuan acara.
                    </p>
                </div>
            </div>

            <ul class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3" data-reveal style="--reveal-delay: 100ms">
                @foreach ($packages as $package)
                    <li @class([
                        'flex h-full flex-col border bg-white p-6 lg:p-8',
                        'border-signal ring-1 ring-signal' => $package->is_featured,
                        'border-line' => ! $package->is_featured,
                    ])>
                        @if ($package->is_featured)
                            <p class="text-label font-semibold uppercase tracking-label text-navy">Sorotan</p>
                        @endif

                        <h3 class="mt-2 font-display text-card-lg font-bold tracking-heading text-navy">
                            {{ $package->name }}
                        </h3>

                        <p class="mt-3 text-label font-semibold uppercase tracking-label text-charcoal">
                            {{ $package->price_label ?: 'Minta penawaran' }}
                        </p>

                        @if ($package->description)
                            <p class="mt-4 text-body text-charcoal">{{ $package->description }}</p>
                        @endif

                        @if (filled($package->features))
                            <ul class="mt-6 divide-y divide-line border-y border-line">
                                @foreach ($package->features as $feature)
                                    <li class="flex items-start gap-3 py-3 text-small text-charcoal">
                                        <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-navy" aria-hidden="true"></span>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="mt-auto pt-6">
                            <x-button :href="WhatsApp::link('Halo, saya ingin bertanya tentang paket '.$package->name.'.')">
                                Minta Penawaran
                            </x-button>
                        </div>
                    </li>
                @endforeach
            </ul>
        </x-container>
    </x-section>

    <x-section tone="mist">
        <x-container class="pb-10" data-reveal>
            <x-cta-card
                title="Belum yakin pilih paket?"
                text="Ceritakan kebutuhan acara Anda. Kami bantu memilih cakupan yang paling sesuai."
                button-label="Konsultasi Gratis" />
        </x-container>
    </x-section>
</x-layout>
