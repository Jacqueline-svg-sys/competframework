<?php

namespace App\Models\Training;

use App\Models\TrainingCategory;
use App\Models\TrainingProvider;
use App\Models\Training\TrainingParticipant;
use App\Models\TrainingPayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Training extends Model
{
    use SoftDeletes;

    /**
     * Human-readable labels for the bonding/probation period options,
     * keyed by the value stored on the `bond_period` column.
     * Only relevant when sponsorship = 'Sponsored'.
     */
    public const BOND_PERIODS = [
        '3_months' => '3 Months',
        '6_months' => '6 Months',
        '1_year'   => '1 Year',
        '2_years'  => '2 Years',
        '3_years'  => '3 Years',
        '4_years'  => '4 Years',
        '5_years'  => '5 Years',
    ];

    protected $fillable = [
        'training_title',
        'training_category_id',
        'training_provider_id',
        'type',
        'mode_of_training',
        'sponsorship',
        'bond_period',
        'status',
        'training_date',
        'end_date',
        'month',
        'fiscal_year',
        'duration',
        'hours',
        'no_of_participants',
        'facilitator_cost',
        'other_direct_cost',
        'total_direct_cost',
        'venue_cost',
        'travel_cost',
        'food_water_cost',
        'other_indirect_cost',
        'total_indirect_cost',
        'total_cost',
        'cost_per_head',
        'budget_code',
        'purpose_objectives',
        'notes',
        'created_by',
        'training_place',
    ];

    protected $casts = [
        'training_date' => 'date',
        'end_date'      => 'date',
    ];

    public function getBondPeriodLabelAttribute(): ?string
    {
        return self::BOND_PERIODS[$this->bond_period] ?? null;
    }

    public function category()
    {
        return $this->belongsTo(TrainingCategory::class, 'training_category_id');
    }

    public function provider()
    {
        return $this->belongsTo(TrainingProvider::class, 'training_provider_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants()
    {
        return $this->hasMany(TrainingParticipant::class, 'training_id');
    }

    public function payments()
    {
        return $this->hasMany(TrainingPayment::class, 'training_id');
    }
}