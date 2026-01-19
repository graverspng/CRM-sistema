<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseModel extends Model
{
    use HasFactory, Auditable;

    protected $table = 'cases';
    protected $keyType = 'string';
    public $incrementing = false;

    public const STATUS_NEW = 'new';
    public const STATUS_SCREENING = 'screening';
    public const STATUS_IN_INSPECTION = 'in_inspection';
    public const STATUS_ON_HOLD = 'on_hold';
    public const STATUS_RELEASED = 'released';
    public const STATUS_CLOSED = 'closed';

    public const STATUS_TRANSITIONS = [
        self::STATUS_NEW => [self::STATUS_SCREENING],
        self::STATUS_SCREENING => [self::STATUS_IN_INSPECTION],
        self::STATUS_IN_INSPECTION => [self::STATUS_ON_HOLD, self::STATUS_RELEASED],
        self::STATUS_ON_HOLD => [self::STATUS_RELEASED, self::STATUS_CLOSED],
        self::STATUS_RELEASED => [self::STATUS_CLOSED],
        self::STATUS_CLOSED => [],
    ];

    protected $fillable = [
        'id',
        'external_ref',
        'status',
        'priority',
        'arrival_ts',
        'checkpoint_id',
        'origin_country',
        'destination_country',
        'summary',
        'risk_score',
        'risk_level',
        'risk_last_calculated_at',
        'risk_flags',
        'vehicle_id',
        'declarant_id',
        'consignee_id',
        'assigned_to',
        'metadata',
        'closed_at',
    ];

    protected $casts = [
        'arrival_ts' => 'datetime',
        'risk_last_calculated_at' => 'datetime',
        'closed_at' => 'datetime',
        'risk_flags' => 'array',
        'metadata' => 'array',
    ];

    public function vehicle() { return $this->belongsTo(Vehicle::class, 'vehicle_id'); }
    public function declarant() { return $this->belongsTo(Party::class, 'declarant_id'); }
    public function consignee() { return $this->belongsTo(Party::class, 'consignee_id'); }
    public function assignedTo() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function cargoItems() { return $this->hasMany(CargoItem::class, 'case_id'); }
    public function inspections() { return $this->hasMany(Inspection::class, 'case_id'); }
    public function documents() { return $this->hasMany(Document::class, 'case_id'); }
    public function events() { return $this->hasMany(CaseEvent::class, 'case_id'); }
}
