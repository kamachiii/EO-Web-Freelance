@use('App\Support\WhatsApp')
@use('App\Support\PublicNavigation')

@php
    $menu = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
        ['label' => 'Tentang', 'route' => 'about', 'active' => request()->routeIs('about')],
        ['label' => 'Layanan', 'route' => 'services.index', 'active' => request()->routeIs('services.*')],
    ];

    if (PublicNavigation::portfolio()) {
        $menu[] = ['label' => 'Portofolio', 'route' => 'portfolio.index', 'active' => request()->routeIs('portfolio.*')];
    }

    if (PublicNavigation::posts()) {
        $menu[] = ['label' => 'Artikel', 'route' => 'posts.index', 'active' => request()->routeIs('posts.*')];
    }

    $menu[] = ['label' => 'Kontak', 'route' => 'contact', 'active' => request()->routeIs('contact*')];
@endphp

{{--
    Header sticky: putih, border bawah. Padding menyusut dan bayangan muncul
    saat halaman digulir (docs/DESIGN.md bagian 6). Menu mobile memakai
    <details> supaya tetap bisa dibuka tanpa JavaScript.
--}}
<header class="site-header relative sticky top-0 z-40 border-b border-line bg-white transition-shadow duration-300 ease-editorial">
    <x-container class="site-header-inner flex items-center justify-between gap-4 py-4 transition-[padding] duration-300 ease-editorial">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 shrink-0 items-center gap-3 rounded-button">
            <img src="{{ asset('images/brand/logo-icon.svg') }}" width="40" height="40" alt="" class="h-10 w-10">
            <span class="font-display leading-tight">
                <span class="block text-lg font-bold text-navy">MR Global</span>
                <span class="block text-[0.6875rem] font-medium uppercase tracking-label text-charcoal">Events &amp; Solutions</span>
            </span>
        </a>

        <nav class="hidden lg:block" aria-label="Menu utama">
            <ul class="flex items-center gap-6 xl:gap-8">
                @foreach ($menu as $item)
                    <li>
                        <a href="{{ route($item['route']) }}"
                           @if ($item['active']) aria-current="page" @endif
                           class="inline-flex min-h-11 items-center border-b-2 text-body font-medium underline-offset-4 transition-colors duration-150 {{ $item['active'] ? 'border-navy text-navy' : 'border-transparent text-charcoal hover:border-line hover:text-navy' }}">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <div class="hidden sm:block">
                <x-button href="{{ WhatsApp::link() }}">
                    Konsultasi Gratis
                </x-button>
            </div>

            <details class="mobile-menu lg:hidden" data-mobile-menu>
                <summary class="inline-flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-button text-navy transition-colors duration-150 hover:bg-mist [&::-webkit-details-marker]:hidden"
                         aria-label="Menu">
                    <x-site-icon name="bars-3" class="h-6 w-6" data-menu-icon-open />
                    <x-site-icon name="x-mark" class="hidden h-6 w-6" data-menu-icon-close />
                </summary>

                <nav id="menu-mobile"
                     class="absolute left-0 right-0 top-full border-t border-line bg-white shadow-lg"
                     aria-label="Menu utama">
                    <x-container class="flex flex-col gap-1 py-4">
                        @foreach ($menu as $item)
                            <a href="{{ route($item['route']) }}"
                               @if ($item['active']) aria-current="page" @endif
                               class="flex min-h-11 items-center rounded-button px-3 text-body font-medium {{ $item['active'] ? 'bg-mist text-navy' : 'text-charcoal hover:bg-mist hover:text-navy' }}">
                                {{ $item['label'] }}
                            </a>
                        @endforeach

                        <div class="mt-3 sm:hidden">
                            <x-button href="{{ WhatsApp::link() }}">Konsultasi Gratis</x-button>
                        </div>
                    </x-container>
                </nav>
            </details>
        </div>
    </x-container>
</header>
