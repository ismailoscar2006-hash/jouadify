<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Services\DashboardAnalyticsService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardAnalyticsService $analytics,
        protected StockService $stock,
    ) {}

    public function index(): View
    {
        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $weekStart = $today->copy()->startOfWeek();
        $tonnageMonth = $this->analytics->tonnageTotals($monthStart, $today);
        $tonnageWeek = $this->analytics->tonnageTotals($weekStart, $today);
        $tonnageDay = $this->analytics->tonnageTotals($today, $today);

        return view('dashboard', [
            'flowsCount' => $this->analytics->flowsCount(),
            'currentStock' => $this->stock->totalStock(),
            'totalTonnageThroughput' => $tonnageMonth['total_throughput'],
            'tonnageDay' => $tonnageDay,
            'tonnageWeek' => $tonnageWeek,
            'tonnageMonth' => $tonnageMonth,
            'materialStatsMonth' => $this->analytics->tonnageByMaterial($monthStart, $today),
            'recentActivities' => ActivityLog::query()->with('user')->latest()->limit(10)->get(),
            'stockAlerts' => $this->stock->alerts(),
        ]);
    }

    public function charts(Request $request): JsonResponse
    {
        $days = (int) $request->query('days', 30);
        $days = max(7, min(90, $days));

        $barDays = (int) $request->query('bar_days', 14);
        $barDays = max(7, min(31, $barDays));

        $today = Carbon::today();
        $monthStart = $today->copy()->startOfMonth();
        $weekStart = $today->copy()->startOfWeek();

        return response()->json([
            'stock_evolution' => $this->analytics->stockEvolution($days),
            'tonnage_by_day' => $this->analytics->tonnageByDay($barDays),
            'tonnage_by_week' => $this->analytics->tonnageByWeek(8),
            'tonnage' => [
                'daily' => $this->analytics->tonnageTotals($today, $today),
                'weekly' => $this->analytics->tonnageTotals($weekStart, $today),
                'monthly' => $this->analytics->tonnageTotals($monthStart, $today),
            ],
        ]);
    }
}
