<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Rewrites all flows to the industrial Youssoufia ↔ Safi corridor with valid materials.
 * Preserves id, quantity, date, zone_id, type, timestamps (except updated_at).
 */
return new class extends Migration
{
    private const PATTERNS = [
        ['source' => 'Youssoufia', 'destination' => 'Safi', 'material' => 'Phosphate'],
        ['source' => 'Youssoufia', 'destination' => 'Safi', 'material' => 'Soufre'],
        ['source' => 'Safi', 'destination' => 'Youssoufia', 'material' => 'Engrais'],
        ['source' => 'Safi', 'destination' => 'Youssoufia', 'material' => 'Acide phosphorique'],
    ];

    public function up(): void
    {
        if (! Schema::hasTable('flows')) {
            return;
        }

        $ids = DB::table('flows')->orderBy('id')->pluck('id');

        foreach ($ids as $index => $id) {
            $pattern = self::PATTERNS[$index % count(self::PATTERNS)];

            $update = [
                'source' => $pattern['source'],
                'destination' => $pattern['destination'],
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('flows', 'material')) {
                $update['material'] = $pattern['material'];
            }

            DB::table('flows')->where('id', $id)->update($update);
        }
    }

    public function down(): void
    {
        // Irreversible data migration: previous sources/destinations/materials are not stored.
    }
};
