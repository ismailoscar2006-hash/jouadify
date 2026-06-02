<?php

namespace App\Http\Controllers;

use App\Services\StockService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class StockController extends Controller
{
    public function __construct(
        protected StockService $stock,
    ) {}

    public function index(): View
    {
        return view('stock.index', [
            'rows' => $this->stock->stockPerZone(),
            'total' => $this->stock->totalStock(),
        ]);
    }

    public function data(): JsonResponse
    {
        return response()->json([
            'total' => $this->stock->totalStock(),
            'zones' => $this->stock->stockPerZone()->map(fn (array $r) => [
                'zone_id' => $r['zone']->id,
                'name' => $r['zone']->name,
                'stock' => $r['stock'],
                'status' => $r['status'],
            ])->values(),
        ]);
    }
}
