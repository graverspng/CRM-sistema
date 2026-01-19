<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    use HasFactory, Auditable;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'case_id',
        'type',
        'requested_by',
        'start_ts',
        'location',
        'checks',
        'status',
        'inspector_id',
        'decision',
        'decision_reason',
        'completed_at',
    ];

    protected $casts = [
        'checks' => 'array',
        'start_ts' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function case() { return $this->belongsTo(CaseModel::class, 'case_id'); }
    public function inspector() { return $this->belongsTo(User::class, 'inspector_id'); }
}
