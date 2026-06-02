<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreZoneRequest;
use App\Http\Requests\UpdateZoneRequest;
use App\Models\Zone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class ZoneController extends Controller implements HasMiddleware
{
    /**
     * @return array<int, Middleware>
     */
    public static function middleware(): array
    {
        return [
            new Middleware('admin', except: ['index', 'show']),
        ];
    }

    public function index(): View
    {
        $zones = Zone::query()->withCount('flows')->orderBy('name')->paginate(15);

        return view('zones.index', compact('zones'));
    }

    public function create(): View
    {
        return view('zones.create');
    }

    public function store(StoreZoneRequest $request): RedirectResponse
    {
        Zone::create($request->validated());

        return redirect()->route('zones.index')->with('toast', __('Zone created.'));
    }

    public function show(Zone $zone): View
    {
        $zone->loadCount('flows');

        return view('zones.show', compact('zone'));
    }

    public function edit(Zone $zone): View
    {
        return view('zones.edit', compact('zone'));
    }

    public function update(UpdateZoneRequest $request, Zone $zone): RedirectResponse
    {
        $zone->update($request->validated());

        return redirect()->route('zones.index')->with('toast', __('Zone updated.'));
    }

    public function destroy(Zone $zone): RedirectResponse
    {
        if ($zone->flows()->exists()) {
            return redirect()->route('zones.index')->with('toast', __('Cannot delete a zone that still has flows.'));
        }

        $zone->delete();

        return redirect()->route('zones.index')->with('toast', __('Zone deleted.'));
    }
}
