@props([
    'tone' => 'white',
    'title' => 'Konsultasikan acara Anda',
    'text' => 'Tim kami siap membantu merencanakan konsep acara Anda tanpa biaya tambahan.',
    'buttonLabel' => 'Konsultasi Gratis Sekarang',
    'href' => null,
])

{{-- Section penutup halaman: panel CTA navy di dalam wadah (docs/DESIGN.md bagian 6). --}}
<x-section :tone="$tone">
    <x-container class="pb-10" data-reveal>
        <x-cta-card :title="$title" :text="$text" :button-label="$buttonLabel" :href="$href" />
    </x-container>
</x-section>
