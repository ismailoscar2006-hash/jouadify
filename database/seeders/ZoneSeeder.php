<?php

namespace Database\Seeders;

use App\Models\Zone;
use Illuminate\Database\Seeder;

class ZoneSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Zone A', 'Zone B', 'Zone C'] as $name) {
            Zone::query()->firstOrCreate(['name' => $name]);
        }
    }
}
