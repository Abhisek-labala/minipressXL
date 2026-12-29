<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class InvitationMeetingType extends Model
{
    protected $fillable = [
        'name',
        'short_code',
        'hero_title',
        'requires_chairperson',
        'show_round_table',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'requires_chairperson' => 'boolean',
            'show_round_table' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
