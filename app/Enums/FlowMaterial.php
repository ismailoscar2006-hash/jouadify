<?php

namespace App\Enums;

enum FlowMaterial: string
{
    case Phosphate = 'Phosphate';
    case Soufre = 'Soufre';
    case Engrais = 'Engrais';
    case AcidePhosphorique = 'Acide phosphorique';

    public function label(): string
    {
        return match ($this) {
            self::Phosphate => __('Phosphate'),
            self::Soufre => __('Soufre'),
            self::Engrais => __('Engrais'),
            self::AcidePhosphorique => __('Acide phosphorique'),
        };
    }

    /**
     * Tailwind classes for badge (light + dark).
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Phosphate => 'bg-blue-500/15 text-blue-800 ring-blue-500/25 dark:bg-blue-500/20 dark:text-blue-100 dark:ring-blue-400/30',
            self::Soufre => 'bg-amber-400/25 text-amber-950 ring-amber-400/35 dark:bg-amber-400/15 dark:text-amber-100 dark:ring-amber-300/35',
            self::Engrais => 'bg-emerald-500/15 text-emerald-900 ring-emerald-500/25 dark:bg-emerald-500/20 dark:text-emerald-100 dark:ring-emerald-400/30',
            self::AcidePhosphorique => 'bg-violet-500/15 text-violet-900 ring-violet-500/25 dark:bg-violet-500/20 dark:text-violet-100 dark:ring-violet-400/30',
        };
    }
}
