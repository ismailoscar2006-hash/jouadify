<?php

namespace App\Observers;

use App\Models\Flow;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Auth;

class FlowObserver
{
    public function created(Flow $flow): void
    {
        ActivityLogService::log(
            Auth::user(),
            'flow.created',
            sprintf(
                'Flow #%d created (%s → %s, %s, %s t)',
                $flow->id,
                $flow->source,
                $flow->destination,
                $flow->material?->value ?? '—',
                $flow->quantity,
            ),
            $flow,
            ['type' => $flow->type->value, 'zone_id' => $flow->zone_id, 'material' => $flow->material?->value],
        );
    }

    public function updated(Flow $flow): void
    {
        ActivityLogService::log(
            Auth::user(),
            'flow.updated',
            sprintf('Flow #%d updated', $flow->id),
            $flow,
            $flow->getChanges(),
        );
    }

    public function deleted(Flow $flow): void
    {
        ActivityLogService::log(
            Auth::user(),
            'flow.deleted',
            sprintf('Flow #%d deleted', $flow->id),
            null,
            [
                'former_source' => $flow->source,
                'former_destination' => $flow->destination,
                'former_quantity' => (string) $flow->quantity,
                'former_type' => $flow->type->value,
            ],
        );
    }
}
