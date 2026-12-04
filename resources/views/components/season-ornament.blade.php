@props(['theme', 'full' => false])

{{--
    Ornamen gantung di sudut hero. Hiasan murni: disembunyikan dari pembaca layar.
    Warna lewat variabel CSS tema (resources/css/app.css); gerak hanya di intensitas
    "penuh" dan mati otomatis bila pengunjung memilih kurangi gerakan.
--}}
<div {{ $attributes->class(['season-ornament pointer-events-none absolute right-3 top-0 z-10 hidden w-28 sm:block sm:right-8 lg:w-36', 'is-animated' => $full]) }}
     aria-hidden="true">
    <svg viewBox="0 0 150 150" class="h-auto w-full" focusable="false">
        @includeIf('season.ornaments.'.\App\Support\SeasonTheme::ornament($theme))
    </svg>
</div>
