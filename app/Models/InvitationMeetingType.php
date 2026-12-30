<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class InvitationMeetingType extends Model
{
    public const DEFAULT_TEMPLATE = 'classic_crimson';

    public const TEMPLATES = [
        'classic_crimson' => [
            'label' => 'Classic Crimson',
            'description' => 'White canvas with navy header, red date/time/venue banner & pulse line',
            'bg' => '#FFFFFF',
            'primary' => '#AD0912',
            'secondary' => '#0A125C',
            'accent' => '#EC008C',
        ],
        'midnight_wave' => [
            'label' => 'Midnight Wave',
            'description' => 'Deep royal blue gradient with glowing magenta waves & side schedule',
            'bg' => '#091158',
            'primary' => '#EC008C',
            'secondary' => '#3B82F6',
            'accent' => '#FFFFFF',
        ],
        'minimal_navy_arc' => [
            'label' => 'Minimal Navy Arc',
            'description' => 'Clean white layout with bold navy arc, red dot accent & serif title',
            'bg' => '#FFFFFF',
            'primary' => '#141B52',
            'secondary' => '#E11D2E',
            'accent' => '#1E293B',
        ],
        'dcm_sky_pulse' => [
            'label' => 'DCM Sky Pulse',
            'description' => 'Soft pastel blush-to-blue canvas with bold DCM hero, pill headers & ECG pulse',
            'bg' => '#E8EFF7',
            'primary' => '#0B4F9E',
            'secondary' => '#C81E1E',
            'accent' => '#1E293B',
        ],
    ];

    public const DEFAULT_CARD_SIZE = 'square';

    public const CARD_SIZES = [
        'square' => [
            'label' => 'Square (1:1)',
            'width' => 1080,
            'height' => 1080,
            'hint' => '1080 × 1080 px (WhatsApp / Social)',
        ],
        'portrait_4_5' => [
            'label' => 'Portrait (4:5)',
            'width' => 1080,
            'height' => 1350,
            'hint' => '1080 × 1350 px (Social / Flyer)',
        ],
        'a4_portrait' => [
            'label' => 'A4 Portrait',
            'width' => 1240,
            'height' => 1754,
            'hint' => '210 × 297 mm @ 150 DPI',
        ],
        'a4_landscape' => [
            'label' => 'A4 Landscape',
            'width' => 1754,
            'height' => 1240,
            'hint' => '297 × 210 mm @ 150 DPI',
        ],
        'a3_portrait' => [
            'label' => 'A3 Portrait',
            'width' => 1754,
            'height' => 2480,
            'hint' => '297 × 420 mm @ 150 DPI',
        ],
        'a3_landscape' => [
            'label' => 'A3 Landscape',
            'width' => 2480,
            'height' => 1754,
            'hint' => '420 × 297 mm @ 150 DPI',
        ],
        'custom' => [
            'label' => 'Custom Size',
            'width' => null,
            'height' => null,
            'hint' => 'Set custom width & height (px)',
        ],
    ];

    protected $fillable = [
        'name',
        'short_code',
        'hero_title',
        'requires_chairperson',
        'background_template',
        'card_size',
        'card_width',
        'card_height',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'requires_chairperson' => 'boolean',
            'card_width' => 'integer',
            'card_height' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getTemplateLabelAttribute(): string
    {
        return self::TEMPLATES[$this->background_template]['label']
            ?? self::TEMPLATES[self::DEFAULT_TEMPLATE]['label'];
    }

    public function getCardSizeLabelAttribute(): string
    {
        $key = $this->card_size ?: self::DEFAULT_CARD_SIZE;
        $label = self::CARD_SIZES[$key]['label'] ?? 'Custom Size';
        $w = $this->card_width ?: 1080;
        $h = $this->card_height ?: 1080;

        return $key === 'custom'
            ? "Custom ({$w}×{$h})"
            : "{$label}";
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
