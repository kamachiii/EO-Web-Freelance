<?php

namespace App\Filament\Resources\Inquiries\Pages;

use App\Filament\Resources\Inquiries\InquiryResource;
use App\Models\Inquiry;
use App\Support\InquiryCsv;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListInquiries extends ListRecords
{
    protected static string $resource = InquiryResource::class;

    /**
     * Ekspor langsung ke CSV tanpa queue, supaya tetap berjalan di shared
     * hosting yang tidak memiliki worker. Hanya admin yang bisa membuka halaman
     * ini, dan file berisi data pribadi sehingga tidak boleh dibagikan bebas.
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Ekspor CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->requiresConfirmation()
                ->modalHeading('Ekspor semua inquiry?')
                ->modalDescription('File berisi nama, nomor WhatsApp, email, dan pesan semua pengirim. Simpan seperlunya dan jangan bagikan tanpa kebutuhan.')
                ->modalSubmitActionLabel('Ekspor CSV')
                ->disabled(fn (): bool => ! Inquiry::query()->exists())
                ->action(function (): StreamedResponse {
                    $inquiries = Inquiry::query()
                        ->with('service')
                        ->orderBy('created_at')
                        ->lazy(200);

                    return response()->streamDownload(function () use ($inquiries): void {
                        $handle = fopen('php://output', 'w');

                        if ($handle === false) {
                            return;
                        }

                        // BOM agar Excel membaca UTF-8 dengan benar.
                        fwrite($handle, "\xEF\xBB\xBF");

                        foreach (InquiryCsv::rows($inquiries) as $row) {
                            fputcsv($handle, $row, ',', '"', '');
                        }

                        fclose($handle);
                    }, InquiryCsv::filename(), ['Content-Type' => 'text/csv; charset=UTF-8']);
                }),
        ];
    }
}
