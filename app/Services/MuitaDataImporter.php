<?php

namespace App\Services;

use App\Models\CargoItem;
use App\Models\CaseModel;
use App\Models\Document;
use App\Models\Inspection;
use App\Models\Party;
use App\Models\Total;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class MuitaDataImporter
{
    public function __construct(protected RiskScoringService $riskScoring) {}

    public function fetchData(): ?array
    {
        $data = null;
        $url = config('muita.data_url', 'https://deskplan.lv/muita/app.json');

        try {
            $response = Http::timeout(10)->get($url);
            if ($response->successful()) {
                $data = $response->json();
            }
        } catch (\Throwable $e) {
            $data = null;
        }

        if (!$data) {
            $localPath = database_path('data/export.json');
            if (is_file($localPath)) {
                $data = json_decode(file_get_contents($localPath), true);
            }
        }

        return $data;
    }

    public function sync(array $data): array
    {
        $stats = [
            'totals' => 0,
            'users' => 0,
            'vehicles' => 0,
            'parties' => 0,
            'cases' => 0,
            'inspections' => 0,
            'documents' => 0,
        ];
        $caseIds = [];

        foreach ($data['total'] ?? [] as $key => $count) {
            Total::updateOrCreate(['key' => $key], ['count' => $count, 'calculated_at' => now()]);
            $stats['totals']++;
        }

        foreach ($data['users'] ?? [] as $user) {
            User::updateOrCreate(['id' => $user['id']], [
                'username' => $user['username'],
                'full_name' => $user['full_name'] ?? $user['username'],
                'role' => $user['role'] ?? User::ROLE_BROKER,
                'active' => $user['active'] ?? true,
                'email' => $user['email'] ?? null,
                'password' => Hash::make('password'),
            ]);
            $stats['users']++;
        }

        foreach ($data['vehicles'] ?? [] as $vehicle) {
            Vehicle::updateOrCreate(['id' => $vehicle['id']], $vehicle);
            $stats['vehicles']++;
        }

        foreach ($data['parties'] ?? [] as $party) {
            Party::updateOrCreate(['id' => $party['id']], $party);
            $stats['parties']++;
        }

        foreach ($data['cases'] ?? [] as $case) {
            CaseModel::updateOrCreate(['id' => $case['id']], [
                'external_ref' => $case['external_ref'],
                'status' => $case['status'],
                'priority' => $case['priority'],
                'arrival_ts' => $case['arrival_ts'] ?? null,
                'checkpoint_id' => $case['checkpoint_id'],
                'origin_country' => $case['origin_country'],
                'destination_country' => $case['destination_country'],
                'summary' => $case['summary'] ?? ("Reference: " . $case['external_ref']),
                'risk_flags' => $case['risk_flags'] ?? [],
                'risk_score' => 0,
                'risk_level' => 'low',
                'vehicle_id' => $case['vehicle_id'],
                'declarant_id' => $case['declarant_id'],
                'consignee_id' => $case['consignee_id'],
                'assigned_to' => $case['assigned_to'] ?? null,
                'metadata' => $case['metadata'] ?? [],
            ]);

            $caseIds[] = $case['id'];
            $stats['cases']++;
        }

        foreach ($data['cargo_items'] ?? [] as $item) {
            CargoItem::updateOrCreate(['id' => $item['id']], [
                'case_id' => $item['case_id'],
                'hs_code' => $item['hs_code'],
                'description' => $item['description'] ?? null,
                'weight_kg' => $item['weight_kg'] ?? null,
                'value_amount' => $item['value_amount'] ?? null,
                'currency' => $item['currency'] ?? null,
                'quantity' => $item['quantity'] ?? null,
                'unit' => $item['unit'] ?? null,
                'origin_country' => $item['origin_country'] ?? null,
            ]);
        }

        foreach ($caseIds as $caseId) {
            $caseModel = CaseModel::find($caseId);
            if ($caseModel) {
                $this->riskScoring->applyToCase($caseModel);
            }
        }

        foreach ($data['inspections'] ?? [] as $insp) {
            Inspection::updateOrCreate(['id' => $insp['id']], [
                'case_id' => $insp['case_id'],
                'type' => $insp['type'],
                'requested_by' => $insp['requested_by'] ?? 'system',
                'start_ts' => $insp['start_ts'] ?? null,
                'location' => $insp['location'] ?? 'unknown',
                'checks' => $insp['checks'] ?? [],
                'status' => 'pending',
            ]);
            $stats['inspections']++;
        }

        foreach ($data['documents'] ?? [] as $doc) {
            Document::updateOrCreate(['id' => $doc['id']], [
                'case_id' => $doc['case_id'],
                'filename' => $doc['filename'],
                'original_name' => $doc['filename'],
                'mime_type' => $doc['mime_type'],
                'category' => $doc['category'],
                'pages' => $doc['pages'],
                'size' => 0,
                'uploaded_by' => $doc['uploaded_by'],
                'meta' => ['pages' => $doc['pages']],
            ]);
            $stats['documents']++;
        }

        return $stats;
    }
}
