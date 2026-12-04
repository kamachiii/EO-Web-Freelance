<?php

namespace App\Support;

use App\Models\Banner;

final class HeroImage
{
    /**
     * Foto hero beranda: unggahan banner dulu, lalu foto bawaan dari
     * config('site.hero_image'). Varian 720 px hanya ada untuk foto bawaan;
     * foto unggahan admin dipakai apa adanya.
     *
     * @return array{desktop: string, mobile: string, desktop_srcset: ?string, mobile_srcset: ?string, alt: string, mobile_width: int, mobile_height: int}
     */
    public static function resolve(?Banner $banner): array
    {
        $hero = config('site.hero_image');
        $desktopFile = $banner?->image_desktop;
        $mobileFile = $banner?->image_mobile;
        $isCustom = $desktopFile || $mobileFile;

        $desktop = $desktopFile ? asset('images/hero/'.$desktopFile) : Versioned::asset($hero['desktop']);

        return [
            'desktop' => $desktop,
            'mobile' => $mobileFile
                ? asset('images/hero/'.$mobileFile)
                : ($desktopFile ? $desktop : Versioned::asset($hero['mobile'])),
            'desktop_srcset' => $isCustom ? null : Versioned::asset('images/hero/hero-desktop-720.webp').' 720w, '.Versioned::asset($hero['desktop']).' 960w',
            'mobile_srcset' => $isCustom ? null : Versioned::asset('images/hero/hero-mobile-720.webp').' 720w, '.Versioned::asset($hero['mobile']).' 900w',
            'alt' => $banner?->image_alt ?: $hero['alt'],
            'mobile_width' => $mobileFile ? 1050 : ($desktopFile ? 1200 : $hero['mobile_width']),
            'mobile_height' => $mobileFile ? 600 : ($desktopFile ? 1000 : $hero['mobile_height']),
        ];
    }
}
