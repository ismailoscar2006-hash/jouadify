<?php

namespace Database\Seeders;

use App\Enums\FlowMaterial;
use App\Enums\FlowType;
use App\Models\Flow;
use App\Models\Zone;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class FlowDemoSeeder extends Seeder
{
    public function run(): void
    {
        $zones = Zone::all();
        if ($zones->isEmpty()) {
            return;
        }

        for ($i = 0; $i < 80; $i++) {
            $day = Carbon::today()->subDays(random_int(0, 45));
            $type = match (random_int(0, 10)) {
                0, 1, 2, 3, 4, 5 => FlowType::Entry,
                6, 7, 8 => FlowType::Exit,
                default => FlowType::Transfer,
            };

            if (random_int(0, 1) === 0) {
                $source = 'Youssoufia';
                $destination = 'Safi';
                $material = [FlowMaterial::Phosphate, FlowMaterial::Soufre][random_int(0, 1)];
            } else {
                $source = 'Safi';
                $destination = 'Youssoufia';
                $material = [FlowMaterial::Engrais, FlowMaterial::AcidePhosphorique][random_int(0, 1)];
            }

            Flow::withoutEvents(function () use ($zones, $source, $destination, $material, $day, $type) {
                Flow::query()->create([
                    'source' => $source,
                    'destination' => $destination,
                    'material' => $material,
                    'quantity' => random_int(20, 800) / 10,
                    'type' => $type,
                    'date' => $day->toDateString(),
                    'zone_id' => $zones->random()->id,
                ]);
            });
        }
    }
}
