<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CaseQueryService
{
    public function apply(Builder $query, Request $request): Builder
    {
        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function (Builder $sub) use ($term) {
                $sub->where('external_ref', 'like', "%{$term}%")
                    ->orWhere('id', 'like', "%{$term}%")
                    ->orWhere('summary', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('risk')) {
            $query->where('risk_level', $request->string('risk')->toString());
        }

        if ($request->filled('plate')) {
            $plate = $request->string('plate')->toString();
            $query->whereHas('vehicle', function (Builder $sub) use ($plate) {
                $sub->where('plate_no', 'like', "%{$plate}%");
            });
        }

        if ($request->filled('hs_code')) {
            $hs = $request->string('hs_code')->toString();
            $query->whereHas('cargoItems', function (Builder $sub) use ($hs) {
                $sub->where('hs_code', 'like', "%{$hs}%");
            });
        }

        if ($request->filled('party')) {
            $party = $request->string('party')->toString();
            $query->where(function (Builder $sub) use ($party) {
                $sub->whereHas('declarant', function (Builder $q) use ($party) {
                    $q->where('name', 'like', "%{$party}%")
                        ->orWhere('reg_code', 'like', "%{$party}%")
                        ->orWhere('vat', 'like', "%{$party}%");
                })->orWhereHas('consignee', function (Builder $q) use ($party) {
                    $q->where('name', 'like', "%{$party}%")
                        ->orWhere('reg_code', 'like', "%{$party}%")
                        ->orWhere('vat', 'like', "%{$party}%");
                });
            });
        }

        if ($request->filled('assigned')) {
            $query->where('assigned_to', $request->string('assigned')->toString());
        }

        return $query;
    }
}
