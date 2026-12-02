@php
    $user = \Filament\Facades\Filament::auth()->user();
    $initials = collect(preg_split('/\s+/', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $mfaOn = collect(\Filament\Facades\Filament::getMultiFactorAuthenticationProviders())
        ->contains(fn ($provider) => $provider->isEnabled($user));
@endphp

<div class="admin-profile-hero">
    <span class="admin-profile-avatar" aria-hidden="true">{{ $initials }}</span>

    <div class="min-w-0 flex-1">
        <p class="admin-eyebrow">Akun admin</p>
        <h2 class="admin-profile-name">{{ $user->name }}</h2>
        <p class="admin-profile-email">{{ $user->email }}</p>

        <div class="admin-profile-chips">
            <span class="admin-profile-chip">
                <x-filament::icon icon="heroicon-m-key" class="h-4 w-4" />
                Administrator
            </span>
            <span class="admin-profile-chip {{ $mfaOn ? 'is-good' : 'is-warn' }}">
                <x-filament::icon :icon="$mfaOn ? 'heroicon-m-shield-check' : 'heroicon-m-shield-exclamation'" class="h-4 w-4" />
                {{ $mfaOn ? '2FA aktif' : '2FA belum aktif' }}
            </span>
            @if ($user->created_at)
                <span class="admin-profile-chip">
                    <x-filament::icon icon="heroicon-m-calendar-days" class="h-4 w-4" />
                    Sejak {{ $user->created_at->locale('id')->translatedFormat('M Y') }}
                </span>
            @endif
        </div>
    </div>
</div>
