<?php

namespace App\Models;

use App\Support\SeasonTheme;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Preset tema musiman: warna, set ornamen, dan pola untaian. Admin bisa
 * mengubah preset bawaan atau membuat yang baru; musim memilihnya lewat key.
 */
#[Fillable(['key', 'name', 'hint', 'bar', 'gold', 'c1', 'c2', 'c3', 'ornament', 'strip', 'sort_order'])]
class ThemePreset extends Model
{
    protected static function booted(): void
    {
        static::saved(fn () => SeasonTheme::flush());
        static::deleted(fn () => SeasonTheme::flush());
    }

    /**
     * Jumlah musim yang memakai preset ini.
     */
    public function usageCount(): int
    {
        return SeasonalSegment::query()->where('theme', $this->key)->count();
    }
}
