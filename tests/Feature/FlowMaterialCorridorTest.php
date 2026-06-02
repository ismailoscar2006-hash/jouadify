<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlowMaterialCorridorTest extends TestCase
{
    use RefreshDatabase;

    public function test_youssoufia_to_safi_rejects_wrong_material(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $zone = Zone::query()->create(['name' => 'Test zone']);

        $response = $this->actingAs($admin)->fromRoute('flows.create')->post(route('flows.store'), [
            'source' => 'Youssoufia',
            'destination' => 'Safi',
            'material' => 'Engrais',
            'quantity' => '10.5',
            'type' => 'entry',
            'date' => now()->toDateString(),
            'zone_id' => $zone->id,
        ]);

        $response->assertSessionHasErrors('material');
        $this->assertDatabaseCount('flows', 0);
    }

    public function test_youssoufia_to_safi_accepts_phosphate_case_insensitive_route(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $zone = Zone::query()->create(['name' => 'Test zone']);

        $response = $this->actingAs($admin)->post(route('flows.store'), [
            'source' => '  YOUSSOUFIA ',
            'destination' => 'safi',
            'material' => 'Phosphate',
            'quantity' => '10.5',
            'type' => 'entry',
            'date' => now()->toDateString(),
            'zone_id' => $zone->id,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('flows.index'));
        $this->assertDatabaseHas('flows', [
            'destination' => 'safi',
            'material' => 'Phosphate',
        ]);
    }

    public function test_safi_to_youssoufia_accepts_acide_phosphorique(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $zone = Zone::query()->create(['name' => 'Test zone']);

        $response = $this->actingAs($admin)->post(route('flows.store'), [
            'source' => 'Safi',
            'destination' => 'Youssoufia',
            'material' => 'Acide phosphorique',
            'quantity' => '5',
            'type' => 'exit',
            'date' => now()->toDateString(),
            'zone_id' => $zone->id,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('flows', ['material' => 'Acide phosphorique']);
    }

    public function test_non_corridor_routes_reject_material(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $zone = Zone::query()->create(['name' => 'Test zone']);

        $response = $this->actingAs($admin)->post(route('flows.store'), [
            'source' => 'Port North',
            'destination' => 'Hub Central',
            'material' => 'Acide phosphorique',
            'quantity' => '12',
            'type' => 'entry',
            'date' => now()->toDateString(),
            'zone_id' => $zone->id,
        ]);

        $response->assertSessionHasErrors('material');
        $this->assertDatabaseCount('flows', 0);
    }
}
