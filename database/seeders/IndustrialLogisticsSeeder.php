<?php

namespace Database\Seeders;

use App\Enums\FlowMaterial;
use App\Enums\FlowType;
use App\Models\Flow;
use App\Models\Zone;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

/**
 * Realistic Youssoufia ↔ Safi corridor flows (OCP-style logistics).
 */
class IndustrialLogisticsSeeder extends Seeder
{
    public function run(): void
    {
        $zone = Zone::query()->orderBy('id')->first();
        if ($zone === null) {
            $this->command?->warn('IndustrialLogisticsSeeder skipped: no zones. Run ZoneSeeder first.');

            return;
        }

        $today = Carbon::today();

        $canonical = [
            ['Youssoufia', 'Safi', FlowMaterial::Phosphate, 60.0],
            ['Youssoufia', 'Safi', FlowMaterial::Soufre, 70.0],
            ['Safi', 'Youssoufia', FlowMaterial::Engrais, 55.0],
            ['Safi', 'Youssoufia', FlowMaterial::AcidePhosphorique, 65.0],
        ];

        foreach ($canonical as $i => [$source, $destination, $material, $quantity]) {
            Flow::withoutEvents(function () use ($zone, $source, $destination, $material, $quantity, $today, $i) {
                Flow::query()->create([
                    'source' => $source,
                    'destination' => $destination,
                    'material' => $material,
                    'quantity' => $quantity,
                    'type' => FlowType::Entry,
                    'date' => $today->copy()->subDays(7 - $i)->toDateString(),
                    'zone_id' => $zone->id,
                ]);
            });
        }

        $patterns = [
            ['Youssoufia', 'Safi', FlowMaterial::Phosphate],
            ['Youssoufia', 'Safi', FlowMaterial::Soufre],
            ['Safi', 'Youssoufia', FlowMaterial::Engrais],
            ['Safi', 'Youssoufia', FlowMaterial::AcidePhosphorique],
        ];

        for ($n = 0; $n < 40; $n++) {
            $p = $patterns[$n % 4];
            $type = match ($n % 11) {
                0, 1, 2, 3, 4, 5 => FlowType::Entry,
                6, 7, 8 => FlowType::Exit,
                default => FlowType::Transfer,
            };

            Flow::withoutEvents(function () use ($zone, $p, $type, $today) {
                Flow::query()->create([
                    'source' => $p[0],
                    'destination' => $p[1],
                    'material' => $p[2],
                    'quantity' => round(random_int(150, 9500) / 100, 2),
                    'type' => $type,
                    'date' => $today->copy()->subDays(random_int(0, 90))->toDateString(),
                    'zone_id' => $zone->id,
                ]);
            });
        }
    }
}
