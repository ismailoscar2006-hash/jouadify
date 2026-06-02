<?php

namespace App\Services;

use App\Enums\FlowMaterial;
use App\Enums\FlowType;
use App\Models\Flow;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardAnalyticsService
{
    /**
     * @return list<array{date: string, stock: float}>
     */
    public function stockEvolution(int $days = 30): array
    {
        $end = Carbon::today();
        $start = $end->copy()->subDays($days - 1);

        $baselineRow = Flow::query()
            ->where('date', '<', $start->toDateString())
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as entries", [FlowType::Entry->value])
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as exits", [FlowType::Exit->value])
            ->first();

        $baseline = round((float) ($baselineRow->entries ?? 0) - (float) ($baselineRow->exits ?? 0), 2);

        $daily = Flow::query()
            ->selectRaw('date')
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as entries", [FlowType::Entry->value])
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as exits", [FlowType::Exit->value])
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy(fn ($row) => $row->date->format('Y-m-d'));

        $running = $baseline;
        $out = [];
        foreach (CarbonPeriod::create($start, $end) as $day) {
            $key = $day->format('Y-m-d');
            $row = $daily->get($key);
            $net = $row ? ((float) $row->entries - (float) $row->exits) : 0.0;
            $running = round($running + $net, 2);
            $out[] = ['date' => $key, 'stock' => $running];
        }

        return $out;
    }

    /**
     * @return list<array{label: string, incoming: float, outgoing: float, transfer: float}>
     */
    public function tonnageByDay(int $days = 14): array
    {
        $end = Carbon::today();
        $start = $end->copy()->subDays($days - 1);

        $rows = Flow::query()
            ->select('date')
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as incoming", [FlowType::Entry->value])
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as outgoing", [FlowType::Exit->value])
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as transfer", [FlowType::Transfer->value])
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy(fn ($r) => $r->date->format('Y-m-d'));

        $out = [];
        foreach (CarbonPeriod::create($start, $end) as $day) {
            $key = $day->format('Y-m-d');
            $r = $rows->get($key);
            $out[] = [
                'label' => $day->format('M j'),
                'incoming' => $r ? (float) $r->incoming : 0.0,
                'outgoing' => $r ? (float) $r->outgoing : 0.0,
                'transfer' => $r ? (float) $r->transfer : 0.0,
            ];
        }

        return $out;
    }

    /**
     * @return array{incoming: float, outgoing: float, transfer: float, total_throughput: float}
     */
    public function tonnageTotals(Carbon $from, Carbon $to): array
    {
        $row = Flow::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as incoming", [FlowType::Entry->value])
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as outgoing", [FlowType::Exit->value])
            ->selectRaw("SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as transfer", [FlowType::Transfer->value])
            ->first();

        $incoming = (float) ($row->incoming ?? 0);
        $outgoing = (float) ($row->outgoing ?? 0);
        $transfer = (float) ($row->transfer ?? 0);

        return [
            'incoming' => round($incoming, 2),
            'outgoing' => round($outgoing, 2),
            'transfer' => round($transfer, 2),
            'total_throughput' => round($incoming + $outgoing + $transfer, 2),
        ];
    }

    public function flowsCount(): int
    {
        return (int) Flow::query()->count();
    }

    /**
     * Aggregated tonnage and flow count per material for a date range (catalog materials only in the main list).
     *
     * @return array{rows: list<array{material: FlowMaterial, tonnage: float, count: int}>, unassigned_tonnage: float, unassigned_count: int}
     */
    public function tonnageByMaterial(Carbon $from, Carbon $to): array
    {
        $aggregates = Flow::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->whereNotNull('material')
            ->selectRaw('material')
            ->selectRaw('COUNT(*) as flow_count')
            ->selectRaw('COALESCE(SUM(quantity), 0) as tonnage')
            ->groupBy('material')
            ->get()
            ->keyBy('material');

        $rows = [];
        foreach (FlowMaterial::cases() as $mat) {
            $row = $aggregates->get($mat->value);
            $rows[] = [
                'material' => $mat,
                'tonnage' => $row ? round((float) $row->tonnage, 2) : 0.0,
                'count' => $row ? (int) $row->flow_count : 0,
            ];
        }

        $nullRow = Flow::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->whereNull('material')
            ->selectRaw('COUNT(*) as flow_count')
            ->selectRaw('COALESCE(SUM(quantity), 0) as tonnage')
            ->first();

        return [
            'rows' => $rows,
            'unassigned_tonnage' => round((float) ($nullRow->tonnage ?? 0), 2),
            'unassigned_count' => (int) ($nullRow->flow_count ?? 0),
        ];
    }

    /**
     * @return list<array{label: string, total: float}>
     */
    public function tonnageByWeek(int $weeks = 8): array
    {
        $today = Carbon::today();
        $out = [];
        for ($i = $weeks - 1; $i >= 0; $i--) {
            $ws = $today->copy()->subWeeks($i)->startOfWeek();
            $we = $ws->copy()->endOfWeek();
            if ($we->gt($today)) {
                $we = $today;
            }
            $total = (float) Flow::query()
                ->whereBetween('date', [$ws->toDateString(), $we->toDateString()])
                ->sum('quantity');
            $out[] = [
                'label' => $ws->format('M j'),
                'total' => round($total, 2),
            ];
        }

        return $out;
    }
}
