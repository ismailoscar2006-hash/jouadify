<?php

namespace App\Services;

use App\Enums\FlowType;
use App\Models\Flow;
use App\Models\Zone;
use Illuminate\Support\Collection;

class StockService
{
    public function totalStock(): float
    {
        $entries = (float) Flow::query()->where('type', FlowType::Entry)->sum('quantity');
        $exits = (float) Flow::query()->where('type', FlowType::Exit)->sum('quantity');

        return round($entries - $exits, 2);
    }

    /**
     * @return Collection<int, array{zone: Zone, stock: float, status: string}>
     */
    public function stockPerZone(): Collection
    {
        $low = (float) config('logistics.low_stock_threshold', 100);
        $high = (float) config('logistics.overstock_threshold', 5000);

        return Zone::query()
            ->withSum(['flows as entry_sum' => fn ($q) => $q->where('type', FlowType::Entry)], 'quantity')
            ->withSum(['flows as exit_sum' => fn ($q) => $q->where('type', FlowType::Exit)], 'quantity')
            ->orderBy('name')
            ->get()
            ->map(function (Zone $zone) use ($low, $high) {
                $entry = (float) ($zone->entry_sum ?? 0);
                $exit = (float) ($zone->exit_sum ?? 0);
                $stock = round($entry - $exit, 2);
                $status = 'ok';
                if ($stock < $low) {
                    $status = 'low';
                } elseif ($stock > $high) {
                    $status = 'over';
                }

                return [
                    'zone' => $zone,
                    'stock' => $stock,
                    'status' => $status,
                ];
            });
    }

    /**
     * @return array{low: Collection<int, array>, over: Collection<int, array>}
     */
    public function alerts(): array
    {
        $rows = $this->stockPerZone();
        $low = $rows->filter(fn (array $r) => $r['status'] === 'low')->values();
        $over = $rows->filter(fn (array $r) => $r['status'] === 'over')->values();

        return compact('low', 'over');
    }
}
