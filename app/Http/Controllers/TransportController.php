<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class TransportController extends Controller
{
    private const TONS_PER_WAGON = 60;

    private const WAGONS_PER_TRAIN = 40;

    public function index(): View
    {
        return view('transport.index', [
            'calculated' => false,
            'tonnage' => null,
            'wagons' => null,
            'trains' => null,
        ]);
    }

    public function calculate(Request $request): View
    {
        $validated = $request->validate([
            'tonnage' => ['required', 'numeric', 'gt:0'],
        ], [], [
            'tonnage' => __('Tonnage'),
        ]);

        $tonnage = (float) $validated['tonnage'];
        $wagons = (int) ceil($tonnage / self::TONS_PER_WAGON);
        $trains = (int) ceil($wagons / self::WAGONS_PER_TRAIN);

        return view('transport.index', [
            'calculated' => true,
            'tonnage' => $tonnage,
            'wagons' => $wagons,
            'trains' => $trains,
        ]);
    }
}
