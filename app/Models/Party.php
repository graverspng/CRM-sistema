<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    use HasFactory, Auditable;

    public $incrementing = false; // Add this
    protected $keyType = 'string'; // Add this

    protected $fillable = [
        'id',
        'type',
        'name',
        'reg_code',
        'vat',
        'country',
        'email',
        'phone',
    ];

    public function casesAsDeclarant()
    {
        return $this->hasMany(CaseModel::class, 'declarant_id');
    }

    public function casesAsConsignee()
    {
        return $this->hasMany(CaseModel::class, 'consignee_id');
    }
}
