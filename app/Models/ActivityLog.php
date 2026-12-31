<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    public const ACTION_GENERATED = 'Generated';
    public const ACTION_DOWNLOADED = 'Downloaded';
    public const ACTION_PRINTED = 'Printed';

    public const ACTIONS = [
        self::ACTION_GENERATED,
        self::ACTION_DOWNLOADED,
        self::ACTION_PRINTED,
    ];

    public $timestamps = false;

    protected $fillable = [
        'employee_ref_id',
        'employee_id_snapshot',
        'employee_name_snapshot',
        'doctor_name',
        'doctor_qualification',
        'clinic_name',
        'clinic_contact',
        'doctor_pincode',
        'pharmacy_name',
        'pharmacies_details',
        'org_name',
        'action_taken',
        'image_path',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'pharmacies_details' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_ref_id');
    }

    public function getFormattedLogIdAttribute(): string
    {
        return sprintf('LOG-%04d', $this->id);
    }
}
