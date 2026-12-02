<?php

namespace App\Console\Commands;

use App\Models\Inquiry;
use Illuminate\Console\Command;

class PruneInquiries extends Command
{
    protected $signature = 'inquiries:prune
                            {--days= : Jumlah hari retensi; kosongkan untuk memakai config}
                            {--dry-run : Tampilkan jumlah yang akan dihapus tanpa menghapus}';

    protected $description = 'Menghapus inquiry selesai yang melewati masa retensi';

    public function handle(): int
    {
        $days = $this->option('days') ?: config('site.inquiry_retention_days');

        if (blank($days) || (int) $days < 1) {
            $this->warn('Retensi inquiry belum ditetapkan. Isi INQUIRY_RETENTION_DAYS setelah klien menyetujui durasinya.');

            return self::SUCCESS;
        }

        $cutoff = now()->subDays((int) $days);

        $query = Inquiry::query()
            ->where('status', Inquiry::STATUS_CLOSED)
            ->where('updated_at', '<', $cutoff);

        $count = (clone $query)->count();

        if ($this->option('dry-run')) {
            $this->info($count.' inquiry selesai akan dihapus (tanpa perubahan lebih dari '.$days.' hari).');

            return self::SUCCESS;
        }

        $query->delete();

        $this->info($count.' inquiry selesai dihapus (tanpa perubahan lebih dari '.$days.' hari).');

        return self::SUCCESS;
    }
}
