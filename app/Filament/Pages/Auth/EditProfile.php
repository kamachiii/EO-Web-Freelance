<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\EditProfile as BaseEditProfile;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;

class EditProfile extends BaseEditProfile
{
    public function getPageClasses(): array
    {
        return ['admin-profile-page'];
    }

    public function defaultForm(Schema $schema): Schema
    {
        return parent::defaultForm($schema)->inlineLabel(false);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            View::make('filament.pages.profile-hero'),
            Section::make('Data akun')
                ->description('Nama dan email dipakai untuk masuk. Isi kata sandi baru hanya bila ingin menggantinya.')
                ->icon(Heroicon::OutlinedUserCircle)
                ->schema([$this->getFormContentComponent()]),
            ...Arr::wrap($this->getMultiFactorAuthenticationContentComponent()),
        ]);
    }

    public function getMultiFactorAuthenticationContentComponent(): ?Component
    {
        $component = parent::getMultiFactorAuthenticationContentComponent();

        if (! $component instanceof Section) {
            return $component;
        }

        return $component
            ->label(null)
            ->heading('Keamanan login')
            ->description('Tambahkan kode dari aplikasi authenticator supaya akun tetap aman walau kata sandi bocor.')
            ->icon(Heroicon::OutlinedShieldCheck)
            ->compact(false);
    }
}
