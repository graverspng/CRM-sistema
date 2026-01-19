<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseEvent extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $fillable = [
        'case_id',
        'event_type',
        'from_status',
        'to_status',
        'message',
        'meta',
        'created_by',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function case()
    {
        return $this->belongsTo(CaseModel::class, 'case_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
