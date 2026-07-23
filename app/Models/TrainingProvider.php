<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'area_of_expertise',
        'contact_person',
        'email',
        'phone',
        'website',
        'country',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

   public const TYPES = [
    'Internal'        => 'internal',
    'External'        => 'external',
    'Online Platform' => 'online_platform',
];

    public static function typeBadgeClass(string $type): string
    {
        return match ($type) {
            'internal'        => 'bg-emerald-500/15 text-emerald-400 ring-1 ring-emerald-500/30',
            'external'        => 'bg-sky-500/15 text-sky-400 ring-1 ring-sky-500/30',
            'online_platform' => 'bg-violet-500/15 text-violet-400 ring-1 ring-violet-500/30',
            default           => 'bg-white/10 text-white/60',
        };
    }
}