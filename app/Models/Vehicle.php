<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory, Auditable;

    protected $keyType = 'string'; // Set PK as string
    public $incrementing = false;  // Disable auto-increment

    protected $fillable = [
        'id',
        'plate_no',
        'country',
        'make',
        'model',
        'vin',
    ];

    public function cases() { return $this->hasMany(CaseModel::class, 'vehicle_id'); }
}
