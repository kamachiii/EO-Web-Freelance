@use('App\Support\WhatsApp')

{{--
    Halaman galat yang tidak menyentuh database (500, 503). Layout situs
    membaca database untuk menu dan footer, jadi tidak boleh dipakai saat
    database atau aplikasi sedang bermasalah.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#14305B">
    <title>{{ $title }} | {{ config('site.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen flex-col bg-white font-sans text-body text-charcoal lg:text-body-lg">
    <main class="flex-1">
        <x-container class="py-16 lg:py-28">
            <div class="max-w-3xl">
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-3 rounded-button">
                    <img src="{{ asset('images/brand/logo-icon.svg') }}" width="40" height="40" alt="" class="h-10 w-10">
                    <span class="font-display text-lg font-bold leading-tight text-navy">MR Global</span>
                </a>

                <x-eyebrow class="mt-12">{{ $code }}</x-eyebrow>
                <h1 class="mt-5 font-display text-display font-bold tracking-display text-navy">{{ $title }}</h1>
                <p class="mt-5 max-w-prose text-lead text-charcoal">{{ $message }}</p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:gap-4">
                    <x-button href="{{ route('home') }}">Kembali ke Beranda</x-button>
                    <x-button href="{{ WhatsApp::link() }}" variant="outline">Chat WhatsApp</x-button>
                </div>
            </div>
        </x-container>
    </main>
</body>
</html>
