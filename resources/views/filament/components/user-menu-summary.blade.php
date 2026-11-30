@php
    $user = filament()->auth()->user();
@endphp

<div class="admin-user-summary">
    <span class="admin-user-summary-label">Masuk sebagai</span>
    <span class="admin-user-summary-name">{{ filament()->getUserName($user) }}</span>
    <span class="admin-user-summary-email">{{ $user->email }}</span>
</div>
