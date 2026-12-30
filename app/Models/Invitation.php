<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invitation extends Model
{
    public const ACTION_GENERATED = 'Generated';
    public const ACTION_DOWNLOADED = 'Downloaded';
    public const ACTION_PRINTED = 'Printed';
    public const ACTION_COPIED = 'Copied';

    public const ACTIONS = [
        self::ACTION_GENERATED,
        self::ACTION_DOWNLOADED,
        self::ACTION_PRINTED,
        self::ACTION_COPIED,
    ];

    public $timestamps = false;

    protected $fillable = [
        'employee_ref_id',
        'employee_id_snapshot',
        'employee_name_snapshot',
        'meeting_type_id',
        'meeting_type_name',
        'background_template',
        'card_size',
        'card_width',
        'card_height',
        'event_title',
        'speaker_name',
        'speaker_designation',
        'speaker_topic',
        'chairperson_name',
        'chairperson_designation',
        'venue_name',
        'venue_address',
        'event_date',
        'event_time',
        'recipient_name',
        'caption_text',
        'action_taken',
        'image_path',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'card_width' => 'integer',
            'card_height' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(InvitationEmployee::class, 'employee_ref_id');
    }

    public function meetingType(): BelongsTo
    {
        return $this->belongsTo(InvitationMeetingType::class, 'meeting_type_id');
    }

    public function getFormattedInvitationIdAttribute(): string
    {
        return sprintf('INV-%04d', $this->id);
    }
}
