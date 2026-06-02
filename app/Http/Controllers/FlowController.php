<?php

namespace App\Http\Controllers;

use App\Enums\FlowMaterial;
use App\Enums\FlowType;
use App\Http\Requests\StoreFlowRequest;
use App\Http\Requests\UpdateFlowRequest;
use App\Models\Flow;
use App\Models\Zone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FlowController extends Controller implements HasMiddleware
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

    public function index(Request $request): View
    {
        $query = Flow::query()->with('zone')->orderByDesc('date')->orderByDesc('id');

        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->string('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->string('to'));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->integer('zone_id'));
        }
        if ($request->filled('material')) {
            $query->where('material', $request->string('material'));
        }
        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(function ($sub) use ($q) {
                $sub->where('source', 'like', $q)
                    ->orWhere('destination', 'like', $q);
            });
        }

        $flows = $query->paginate(12)->withQueryString();
        $zones = Zone::orderBy('name')->get();

        return view('flows.index', compact('flows', 'zones'));
    }

    public function create(): View
    {
        return view('flows.create', [
            'zones' => Zone::orderBy('name')->get(),
            'types' => FlowType::cases(),
        ]);
    }

    public function store(StoreFlowRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $validated['material'] = FlowMaterial::from($request->string('material')->trim()->toString())->value;

        $flow = Flow::create($validated);
        $flow->refresh();
        $flow->load('zone');

        if ($request->expectsJson()) {
            $flowPayload = $flow->toArray();
            $flowPayload['material'] = $flow->material?->value ?? $flow->getRawOriginal('material');

            return response()->json([
                'message' => __('Flow created successfully.'),
                'flow' => $flowPayload,
                'row_html' => view('flows.partials.flow-row', ['flow' => $flow])->render(),
            ]);
        }

        return redirect()->route('flows.index')->with('toast', __('Flow created successfully.'));
    }

    public function show(Flow $flow): View
    {
        $flow->load('zone');

        return view('flows.show', compact('flow'));
    }

    public function showData(Flow $flow): JsonResponse
    {
        $flow->load('zone');

        $payload = $flow->toArray();
        $payload['material'] = $flow->material?->value ?? $flow->getRawOriginal('material');

        return response()->json([
            'flow' => $payload,
        ]);
    }

    public function edit(Flow $flow): View
    {
        return view('flows.edit', [
            'flow' => $flow,
            'zones' => Zone::orderBy('name')->get(),
            'types' => FlowType::cases(),
        ]);
    }

    public function update(UpdateFlowRequest $request, Flow $flow): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();
        $validated['material'] = FlowMaterial::from($request->string('material')->trim()->toString())->value;

        $flow->update($validated);
        $flow->refresh();
        $flow->load('zone');

        if ($request->expectsJson()) {
            $flowPayload = $flow->toArray();
            $flowPayload['material'] = $flow->material?->value ?? $flow->getRawOriginal('material');

            return response()->json([
                'message' => __('Flow updated successfully.'),
                'flow' => $flowPayload,
                'row_html' => view('flows.partials.flow-row', ['flow' => $flow])->render(),
            ]);
        }

        return redirect()->route('flows.show', $flow)->with('toast', __('Flow updated successfully.'));
    }

    public function destroy(Flow $flow, Request $request): RedirectResponse|JsonResponse
    {
        $id = $flow->id;
        $flow->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('Flow deleted.'),
                'id' => $id,
            ]);
        }

        return redirect()->route('flows.index')->with('toast', __('Flow deleted.'));
    }

    public function export(Request $request): StreamedResponse
    {
        $query = Flow::query()
            ->with('zone')
            ->orderByDesc('date')
            ->orderByDesc('id');

        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->string('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->string('to'));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }
        if ($request->filled('zone_id')) {
            $query->where('zone_id', $request->integer('zone_id'));
        }
        if ($request->filled('material')) {
            $query->where('material', $request->string('material'));
        }
        if ($request->filled('q')) {
            $q = '%'.$request->string('q').'%';
            $query->where(function ($sub) use ($q) {
                $sub->where('source', 'like', $q)
                    ->orWhere('destination', 'like', $q);
            });
        }

        $filename = 'flows-export-'.now()->format('Y-m-d_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['ID', 'Source', 'Destination', 'Material', 'Quantity (t)', 'Type', 'Date', 'Zone']);

            $query->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $flow) {
                    fputcsv($handle, [
                        $flow->id,
                        $flow->source,
                        $flow->destination,
                        $flow->material?->value ?? '',
                        $flow->quantity,
                        $flow->type->value,
                        $flow->date->format('Y-m-d'),
                        $flow->zone?->name,
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
