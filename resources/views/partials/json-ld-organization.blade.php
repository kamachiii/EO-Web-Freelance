@php
    // Structured data hanya berisi data yang sudah dikonfirmasi.
    // Email mrayaglobal@gmail.com sudah dikonfirmasi klien.
    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('site.name'),
        'url' => url('/'),
        'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('images/brand/logo-icon.svg'),
        ],
        'image' => asset(config('site.og_image.file')),
        'description' => config('site.subheadline'),
        'telephone' => '+'.\App\Support\WhatsApp::number(),
        'areaServed' => config('site.service_areas'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Bogor',
            'addressCountry' => 'ID',
        ],
    ];

    // Akun sosial media resmi yang diisi admin; tanpa baris aktif, sameAs tidak dikirim.
    $sameAs = \App\Models\SocialLink::query()->active()->pluck('url')->all();

    if ($sameAs !== []) {
        $organization['sameAs'] = $sameAs;
    }

    if (config('site.features.schema_email', true)) {
        $organization['email'] = config('site.email');
    }
@endphp

<script type="application/ld+json" nonce="{{ request()->attributes->get('csp_nonce') }}">{!! json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
