@use('App\Support\WhatsApp')

<x-layout :title="'Halaman kedaluwarsa | '.config('site.name')"
          description="Sesi Anda berakhir sebelum formulir terkirim. Buka halaman kontak MR Global Events & Solutions lalu kirim ulang.">
    <section class="bg-white" aria-labelledby="judul-419">
        <x-container class="py-16 lg:py-28">
            <div class="max-w-3xl" data-reveal>
                <x-eyebrow>419</x-eyebrow>
                <h1 id="judul-419" class="mt-5 font-display text-display font-bold tracking-display text-navy">
                    Halaman kedaluwarsa
                </h1>
                <p class="mt-5 max-w-prose text-lead text-charcoal">
                    Sesi Anda berakhir sebelum formulir terkirim, jadi pesan Anda belum kami terima. Buka lagi halaman kontak, isi ulang, lalu kirim.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:gap-4">
                    <x-button href="{{ route('contact') }}">Buka Halaman Kontak</x-button>
                    <x-button href="{{ route('home') }}" variant="outline">Kembali ke Beranda</x-button>
                </div>

                <div class="mt-10 border-t border-line pt-6">
                    <p class="text-label font-semibold uppercase tracking-label text-charcoal">Atau langsung</p>
                    <p class="mt-3 text-body">
                        <a href="{{ WhatsApp::link() }}" class="inline-flex min-h-11 items-center font-semibold text-navy underline decoration-navy/30 underline-offset-4 hover:decoration-navy">
                            Chat WhatsApp
                        </a>
                    </p>
                </div>
            </div>
        </x-container>
    </section>
</x-layout>
