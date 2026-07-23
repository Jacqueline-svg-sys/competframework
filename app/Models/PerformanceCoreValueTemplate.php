<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerformanceCoreValueTemplate extends Model
{
    /**
     * Default template per FRS Section 6.1 — 5 core values, 2% each (10% total).
     */
    const DEFAULT_VALUES = [
        [
            'core_value' => 'Legacy & Ownership',
            'target' => 'Always demonstrate proactive ownership of projects by identifying potential issues and solutions before they escalate.',
            'weight' => 2,
        ],
        [
            'core_value' => 'Integrity & Respect',
            'target' => 'Always communicate transparently and treat colleagues, clients, and partners with fairness and respect.',
            'weight' => 2,
        ],
        [
            'core_value' => 'Hard Work & Perseverance',
            'target' => 'Always follow through on commitments and persist through setbacks to deliver results.',
            'weight' => 2,
        ],
        [
            'core_value' => 'Passion',
            'target' => 'Always approach assigned work with visible enthusiasm and a drive to deliver quality outcomes.',
            'weight' => 2,
        ],
        [
            'core_value' => 'Leadership',
            'target' => 'Always set a positive example and support the development of colleagues around them.',
            'weight' => 2,
        ],
    ];

    protected $fillable = [
        'core_value',
        'target',
        'weight',
        'sort_order',
    ];

    protected $casts = [
        'weight' => 'integer',
    ];

    public static function seedIfEmpty(): void
    {
        if (self::query()->exists()) {
            return;
        }

        foreach (self::DEFAULT_VALUES as $order => $value) {
            self::create($value + ['sort_order' => $order]);
        }
    }
}
