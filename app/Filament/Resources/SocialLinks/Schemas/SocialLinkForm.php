<?php

namespace App\Filament\Resources\SocialLinks\Schemas;

use App\Filament\Support\FormFields;
use App\Models\SocialLink;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SocialLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Akun sosial media')
                    ->description('Isi hanya akun resmi yang sudah aktif. Tautan tampil di footer dan dipakai Google untuk mengenali merek.')
                    ->schema([
                        Select::make('platform')
                            ->label('Platform')
                            ->options(SocialLink::PLATFORMS)
                            ->required()
                            ->native(false),
                        TextInput::make('url')
                            ->label('Tautan akun')
                            ->url()
                            ->required()
                            ->maxLength(300)
                            ->placeholder('https://www.instagram.com/nama-akun')
                            ->helperText('Salin alamat lengkap dari browser, diawali https://.'),
                        Toggle::make('is_active')
                            ->label('Tampilkan di situs')
                            ->default(true),
                        FormFields::sortOrder(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
