<?php

namespace App\Support;

use App\Models\SeasonalSegment;
use Illuminate\Http\Request;

/**
 * Musim yang berlaku untuk request ini, dipakai beranda dan layout (bilah
 * pengumuman dan tema). Dihitung sekali per request. Pratinjau lewat
 * ?preview={id} hanya untuk admin atau lingkungan lokal dan selalu noindex.
 */
final class CurrentSeason
{
    private const ATTRIBUTE = '_current_season';

    /**
     * @return array{segment: ?SeasonalSegment, preview: bool}
     */
    public static function resolve(?Request $request = null): array
    {
        $request ??= request();

        if ($request->attributes->has(self::ATTRIBUTE)) {
            return $request->attributes->get(self::ATTRIBUTE);
        }

        $segment = null;
        $preview = false;
        $previewId = $request->integer('preview');

        if ($previewId > 0 && (app()->environment('local') || $request->user()?->is_admin)) {
            $segment = SeasonalSegment::find($previewId);
            $preview = $segment !== null;
        }

        if (! $segment && config('site.features.seasonal_spotlight', true)) {
            $segment = SeasonalSegment::current()->first();
        }

        $result = ['segment' => $segment, 'preview' => $preview];
        $request->attributes->set(self::ATTRIBUTE, $result);

        return $result;
    }

    public static function segment(?Request $request = null): ?SeasonalSegment
    {
        return self::resolve($request)['segment'];
    }

    /**
     * Musim yang membawa tema dekorasi (tema dipilih dan intensitas bukan "mati").
     */
    public static function themed(?Request $request = null): ?SeasonalSegment
    {
        $segment = self::segment($request);

        return $segment?->hasTheme() ? $segment : null;
    }
}
