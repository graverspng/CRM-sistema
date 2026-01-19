<?php

namespace App\Http\Controllers;

use App\Models\CargoItem;
use App\Models\CaseModel;
use App\Models\User;
use App\Services\CaseQueryService;
use App\Services\CaseWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class CaseController extends Controller
{
    public function index(Request $request, CaseQueryService $caseQuery)
    {
        $casesQuery = CaseModel::query()
            ->with(['vehicle', 'declarant', 'consignee', 'assignedTo'])
            ->orderByDesc('arrival_ts');

        $caseQuery->apply($casesQuery, $request);

        $cases = $casesQuery->paginate(15)->withQueryString();

        return view('cases.index', [
            'cases' => $cases,
        ]);
    }

    public function show(CaseModel $case)
    {
        $case->load([
            'vehicle',
            'declarant',
            'consignee',
            'assignedTo',
            'cargoItems',
            'inspections.inspector',
            'documents',
            'events.creator',
        ]);

        $signedUploadUrl = URL::temporarySignedRoute(
            'documents.store',
            now()->addMinutes(15),
            ['case' => $case->id]
        );

        $assignableUsers = Gate::allows('manage-users')
            ? User::orderBy('full_name')->get()
            : collect();

        return view('cases.show', [
            'case' => $case,
            'statusOptions' => CaseModel::STATUS_TRANSITIONS[$case->status] ?? [],
            'signedUploadUrl' => $signedUploadUrl,
            'assignableUsers' => $assignableUsers,
        ]);
    }

    public function updateStatus(Request $request, CaseModel $case, CaseWorkflowService $workflow)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(CaseModel::STATUS_TRANSITIONS))],
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $message = isset($data['message']) ? trim($data['message']) : null;
            $workflow->transition($case, $data['status'], $message, $request->user());
        } catch (InvalidArgumentException $exception) {
            return back()->withErrors(['status' => $exception->getMessage()]);
        }

        return back()->with('status', 'Status updated.');
    }

    public function storeCargoItem(Request $request, CaseModel $case, CaseWorkflowService $workflow)
    {
        $data = $request->validate([
            'hs_code' => ['required', 'regex:/^\d{10}$/'],
            'description' => ['nullable', 'string', 'max:255'],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'value_amount' => ['nullable', 'numeric', 'min:0'],
            'currency' => ['nullable', 'regex:/^[A-Za-z]{3}$/'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:32'],
            'origin_country' => ['nullable', 'regex:/^[A-Za-z]{2,3}$/'],
        ]);

        $data['description'] = isset($data['description']) ? trim($data['description']) : null;
        $data['currency'] = isset($data['currency']) ? strtoupper($data['currency']) : null;
        $data['origin_country'] = isset($data['origin_country']) ? strtoupper($data['origin_country']) : null;

        CargoItem::create(array_merge($data, [
            'id' => (string) Str::uuid(),
            'case_id' => $case->id,
        ]));

        $workflow->applyRisk($case);

        return back()->with('status', 'Cargo item added.');
    }

    public function assign(Request $request, CaseModel $case, CaseWorkflowService $workflow)
    {
        $data = $request->validate([
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $case->assigned_to = $data['assigned_to'] ?: null;
        $case->save();

        $workflow->recordEvent($case, 'assignment', null, null, 'Case reassigned.', [
            'assigned_to' => $case->assigned_to,
        ], $request->user());

        return back()->with('status', 'Assignment updated.');
    }

    public function recalculateRisk(Request $request, CaseModel $case, CaseWorkflowService $workflow)
    {
        $workflow->applyRisk($case);

        return back()->with('status', 'Risks pārrēķināts.');
    }
}
