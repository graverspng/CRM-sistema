<?php

namespace App\Http\Controllers;

use App\Models\CaseModel;
use App\Models\Inspection;
use App\Services\CaseWorkflowService;
use App\Services\WebhookNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class InspectionController extends Controller
{
    public function store(Request $request, CaseModel $case, CaseWorkflowService $workflow)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['document', 'xray', 'physical'])],
            'location' => ['required', 'string', 'max:255'],
            'start_ts' => ['nullable', 'date_format:Y-m-d\\TH:i:s\\Z'],
            'requested_by' => ['nullable', 'string', 'max:255'],
        ]);

        $location = trim($data['location']);
        $type = strtolower($data['type']);

        $inspection = Inspection::create([
            'id' => (string) Str::uuid(),
            'case_id' => $case->id,
            'type' => $type,
            'requested_by' => $data['requested_by'] ?? $request->user()->username,
            'start_ts' => isset($data['start_ts']) ? Carbon::parse($data['start_ts']) : now(),
            'location' => $location,
            'checks' => [],
            'status' => 'pending',
        ]);

        $workflow->recordEvent($case, 'inspection_created', null, null, 'Inspection created.', [
            'inspection_id' => $inspection->id,
            'type' => $inspection->type,
        ], $request->user());

        if ($case->status === CaseModel::STATUS_SCREENING) {
            try {
                $workflow->transition($case, CaseModel::STATUS_IN_INSPECTION, 'Inspection started.', $request->user());
            } catch (InvalidArgumentException $exception) {
                // Keep status unchanged if transition is not allowed.
            }
        }

        return back()->with('status', 'Inspection created.');
    }

    public function updateDecision(
        Request $request,
        Inspection $inspection,
        CaseWorkflowService $workflow,
        WebhookNotifier $webhookNotifier
    ) {
        $data = $request->validate([
            'decision' => ['required', Rule::in(['release', 'hold', 'reject'])],
            'decision_reason' => ['required', 'string', 'max:500'],
        ]);

        $decisionReason = trim($data['decision_reason']);

        $inspection->update([
            'decision' => $data['decision'],
            'decision_reason' => $decisionReason,
            'status' => 'completed',
            'completed_at' => now(),
            'inspector_id' => $request->user()->id,
        ]);

        $case = $inspection->case;
        $targetStatus = match ($data['decision']) {
            'release' => CaseModel::STATUS_RELEASED,
            'hold' => CaseModel::STATUS_ON_HOLD,
            'reject' => CaseModel::STATUS_ON_HOLD,
        };

        try {
            if (in_array($targetStatus, CaseModel::STATUS_TRANSITIONS[$case->status] ?? [], true)) {
                $workflow->transition($case, $targetStatus, $decisionReason, $request->user());
            }
        } catch (InvalidArgumentException $exception) {
            // Transition not allowed; keep case status.
        }

        $workflow->recordEvent($case, 'inspection_decision', null, null, $decisionReason, [
            'inspection_id' => $inspection->id,
            'decision' => $data['decision'],
        ], $request->user());

        $webhookNotifier->notify('inspection.decision', [
            'case_id' => $case->id,
            'inspection_id' => $inspection->id,
            'decision' => $data['decision'],
        ]);

        return back()->with('status', 'Inspection decision saved.');
    }
}
