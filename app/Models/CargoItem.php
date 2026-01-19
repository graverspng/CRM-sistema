<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CargoItem extends Model
{
    use HasFactory, Auditable;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'case_id',
        'hs_code',
        'description',
        'weight_kg',
        'value_amount',
        'currency',
        'quantity',
        'unit',
        'origin_country',
    ];

    protected $casts = [
        'weight_kg' => 'decimal:2',
        'value_amount' => 'decimal:2',
        'quantity' => 'decimal:2',
    ];

    public function case()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }
}
