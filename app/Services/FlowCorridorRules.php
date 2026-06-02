<?php

namespace App\Services;

use App\Enums\FlowMaterial;

final class FlowCorridorRules
{
    private const CITY_YOUSSOUFIA = 'youssoufia';

    private const CITY_SAFI = 'safi';

    public static function normalizeCity(string $name): string
    {
        return mb_strtolower(trim($name));
    }

    /**
     * Only Youssoufia → Safi and Safi → Youssoufia may carry material; material must match the corridor catalog.
     */
    public static function isMaterialAllowedForItinerary(string $source, string $destination, FlowMaterial $material): bool
    {
        $src = self::normalizeCity($source);
        $dst = self::normalizeCity($destination);

        if ($src === self::CITY_YOUSSOUFIA && $dst === self::CITY_SAFI) {
            return in_array($material, [FlowMaterial::Phosphate, FlowMaterial::Soufre], true);
        }

        if ($src === self::CITY_SAFI && $dst === self::CITY_YOUSSOUFIA) {
            return in_array($material, [FlowMaterial::Engrais, FlowMaterial::AcidePhosphorique], true);
        }

        return false;
    }
}
