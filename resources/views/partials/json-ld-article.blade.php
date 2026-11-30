@use('Illuminate\Support\Facades\Storage')

@php
    // Article hanya berisi data yang benar-benar ada di database.
    $article = [
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $post->title,
        'description' => $post->excerpt
            ? str($post->excerpt)->squish()->limit(155)->toString()
            : str(strip_tags($post->body))->squish()->limit(155)->toString(),
        'datePublished' => $post->published_at->toIso8601String(),
        'dateModified' => $post->updated_at->toIso8601String(),
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => route('posts.show', $post->slug),
        ],
        'author' => [
            '@type' => 'Organization',
            'name' => config('site.name'),
            'url' => url('/'),
        ],
        'publisher' => [
            '@type' => 'Organization',
            'name' => config('site.name'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset('images/brand/logo-icon.svg'),
            ],
        ],
        'image' => $post->cover_image
            ? Storage::disk('media')->url($post->cover_image)
            : asset(config('site.og_image.file')),
    ];
@endphp

<script type="application/ld+json" nonce="{{ request()->attributes->get('csp_nonce') }}">{!! json_encode($article, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
