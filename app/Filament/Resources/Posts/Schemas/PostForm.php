<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\FormFields;
use App\Filament\Support\FormLayout;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FormLayout::tabs([
                    FormLayout::tab('Judul', Heroicon::OutlinedIdentification, [
                        TextInput::make('title')
                            ->label('Judul artikel')
                            ->required()
                            ->maxLength(180)
                            ->live(onBlur: true)
                            ->afterStateUpdated(FormFields::autoSlug()),
                        FormFields::slug(200, 'Dipakai di /artikel/{slug}.'),
                        Textarea::make('excerpt')
                            ->label('Ringkasan')
                            ->rows(2)
                            ->maxLength(300)
                            ->columnSpanFull()
                            ->helperText('Tampil di daftar artikel dan hasil pencarian.'),
                    ]),

                    FormLayout::tab('Isi artikel', Heroicon::OutlinedDocumentText, [
                        MarkdownEditor::make('body')
                            ->label('Isi artikel')
                            ->toolbarButtons([
                                ['bold', 'italic', 'link'],
                                ['heading'],
                                ['bulletList', 'orderedList', 'blockquote'],
                                ['undo', 'redo'],
                            ])
                            ->minHeight('18rem')
                            ->columnSpanFull()
                            ->helperText('Mendukung subjudul (## Judul), daftar, tautan, dan huruf tebal. HTML mentah dibuang. Jangan mengarang data atau kutipan.'),
                    ], null, 1),

                    FormLayout::tab('Sampul', Heroicon::OutlinedPhoto, [
                        FormFields::imageUpload('cover_image', 'Gambar sampul', 'media', '16:9', 1200, 675, directory: 'posts')
                            ->columnSpanFull(),
                    ]),

                    FormLayout::tab('Publikasi', Heroicon::OutlinedPaperAirplane, [
                        Toggle::make('is_published')
                            ->label('Terbitkan')
                            ->default(false)
                            ->helperText('Biarkan nonaktif selama artikel masih draf.'),
                        DateTimePicker::make('published_at')
                            ->label('Tanggal terbit')
                            ->native(false)
                            ->displayFormat('d M Y H:i')
                            ->seconds(false)
                            ->placeholder('Pilih tanggal dan jam')
                            ->helperText('Artikel tampil setelah tanggal ini lewat. Kosongkan untuk memakai waktu saat diterbitkan.'),
                    ]),
                ]),
            ]);
    }
}
