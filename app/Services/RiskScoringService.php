<?php

namespace App\Services;

use App\Models\CaseModel;
use Illuminate\Support\Arr;

class RiskScoringService
{
    public function assess(CaseModel $case): array
    {
        $case->loadMissing('cargoItems');

        $score = 0;
        $flags = [];

        $highRiskCountries = config('muita.risk.high_risk_countries', []);
        if (in_array($case->origin_country, $highRiskCountries, true)) {
            $score += 25;
            $flags[] = 'ORIGIN_HIGH_RISK';
        }

        if (in_array($case->destination_country, $highRiskCountries, true)) {
            $score += 15;
            $flags[] = 'DESTINATION_HIGH_RISK';
        }

        $highRiskHs = config('muita.risk.high_risk_hs', []);
        $caseHs = $case->cargoItems->pluck('hs_code')->filter()->unique()->all();
        if (array_intersect($caseHs, $highRiskHs)) {
            $score += 35;
            $flags[] = 'HS_HIGH_RISK';
        }

        $totalValue = $case->cargoItems->sum(function ($item) {
            return (float) $item->value_amount;
        });
        $valueThreshold = (float) config('muita.risk.value_threshold', 100000);
        if ($totalValue >= $valueThreshold) {
            $score += 20;
            $flags[] = 'VALUE_ANOMALY';
        }

        $violations = (int) Arr::get($case->metadata ?? [], 'previous_violations', 0);
        if ($violations > 0) {
            $score += 15;
            $flags[] = 'HISTORICAL_VIOLATIONS';
        }

        $level = $score >= 70 ? 'high' : ($score >= 40 ? 'medium' : 'low');
        $requiresInspection = $score >= (int) config('muita.risk.inspection_threshold', 50);

        return [
            'score' => $score,
            'level' => $level,
            'flags' => array_values(array_unique($flags)),
            'requires_inspection' => $requiresInspection,
        ];
    }

    public function applyToCase(CaseModel $case): array
    {
        $assessment = $this->assess($case);

        $case->risk_score = $assessment['score'];
        $case->risk_level = $assessment['level'];
        $case->risk_flags = $assessment['flags'];
        $case->risk_last_calculated_at = now();
        $case->save();

        return $assessment;
    }
}
