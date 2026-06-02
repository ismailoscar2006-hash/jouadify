<?php

namespace App\Http\Controllers;

use App\Models\Flow;
use App\Services\DashboardAnalyticsService;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\View\View;

class AnalyticsController extends Controller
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

        $recentFlows = Flow::query()
            ->with('zone')
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->limit(12)
            ->get();

        return view('analytics.index', [
            'flowsCount' => $this->analytics->flowsCount(),
            'currentStock' => $this->stock->totalStock(),
            'tonnageMonth' => $this->analytics->tonnageTotals($monthStart, $today),
            'tonnageWeek' => $this->analytics->tonnageTotals($weekStart, $today),
            'tonnageDay' => $this->analytics->tonnageTotals($today, $today),
            'recentFlows' => $recentFlows,
        ]);
    }
}
