<?php

namespace App\Models;

use App\Models\Company;
use App\Models\Subsidiary;
use App\Models\User;
use App\Models\Training\Training;
use Illuminate\Database\Eloquent\Model;

class TrainingPayment extends Model
{
    protected $fillable = [
        'training_id',
        'company_id',
        'subsidiary_id',
        'fiscal_year',
        'month',
        'amount_due',
        'amount_paid',
        'outstanding',
        'payment_date',
        'status',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount_due'   => 'decimal:2',
        'amount_paid'  => 'decimal:2',
        'outstanding'  => 'decimal:2',
    ];

    // ── Constants ─────────────────────────────────────────────────────

    public static function fiscalYears(): array
    {
        return range(2023, 2030);
    }

    // ── Relationships ─────────────────────────────────────────────────

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function subsidiary()
    {
        return $this->belongsTo(Subsidiary::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Helpers ───────────────────────────────────────────────────────

    public static function computeFields(array $data): array
    {
        $due  = (float) ($data['amount_due']  ?? 0);
        $paid = (float) ($data['amount_paid'] ?? 0);

        $diff = $due - $paid;

        // Positive = still owed, zero = settled, negative = overpayment/credit
        $data['outstanding'] = $diff;

        $data['status'] = match (true) {
            $paid <= 0    => 'Pending',
            $diff < 0     => 'Overpaid',
            $diff === 0.0 => 'Paid',
            default       => 'Partial',
        };

        return $data;
    }
}