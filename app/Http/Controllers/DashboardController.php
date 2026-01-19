<?php

namespace App\Http\Controllers;

use App\Models\CargoItem;
use App\Models\CaseModel;
use App\Models\Inspection;
use App\Models\User;
use App\Services\CaseQueryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request, CaseQueryService $caseQuery)
    {
        $caseList = CaseModel::query()
            ->with(['vehicle', 'declarant', 'consignee', 'assignedTo'])
            ->orderByDesc('arrival_ts');

        $caseQuery->apply($caseList, $request);

        $cases = $caseList->paginate(8)->withQueryString();

        $statusCounts = CaseModel::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $riskCounts = CaseModel::select('risk_level', DB::raw('count(*) as total'))
            ->groupBy('risk_level')
            ->pluck('total', 'risk_level')
            ->toArray();

        $inspectionCounts = Inspection::select('type', DB::raw('count(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type')
            ->toArray();

        $cargoStats = CargoItem::select('hs_code', DB::raw('count(*) as total'))
            ->groupBy('hs_code')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        $inspectorStats = Inspection::whereNotNull('inspector_id')
            ->select('inspector_id', DB::raw('count(*) as total'))
            ->groupBy('inspector_id')
            ->orderByDesc('total')
            ->limit(6)
            ->get()
            ->map(function ($row) {
                $row->inspector = User::find($row->inspector_id);
                return $row;
            });

        $statuses = [
            CaseModel::STATUS_NEW,
            CaseModel::STATUS_SCREENING,
            CaseModel::STATUS_IN_INSPECTION,
            CaseModel::STATUS_ON_HOLD,
            CaseModel::STATUS_RELEASED,
            CaseModel::STATUS_CLOSED,
        ];

        $orderedStatusCounts = [];
        foreach ($statuses as $status) {
            $orderedStatusCounts[$status] = $statusCounts[$status] ?? 0;
        }
        $statusCounts = $orderedStatusCounts;

        $riskCounts = array_merge([
            'low' => 0,
            'medium' => 0,
            'high' => 0,
        ], $riskCounts);

        $inspectionCounts = array_merge([
            'document' => 0,
            'xray' => 0,
            'physical' => 0,
        ], $inspectionCounts);

        return view('dashboard', [
            'cases' => $cases,
            'statusCounts' => $statusCounts,
            'riskCounts' => $riskCounts,
            'inspectionCounts' => $inspectionCounts,
            'cargoStats' => $cargoStats,
            'inspectorStats' => $inspectorStats,
        ]);
    }
}
