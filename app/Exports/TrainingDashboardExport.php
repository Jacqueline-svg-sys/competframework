<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TrainingDashboardExport implements WithMultipleSheets
{
    public function __construct(private array $data) {}

    public function sheets(): array
    {
        return [
            'Quarter Breakdown'    => new Sheets\QuarterBreakdownSheet($this->data),
            'ROI by Quarter'       => new Sheets\RoiByQuarterSheet($this->data),
            'Provider Breakdown'   => new Sheets\ProviderBreakdownSheet($this->data),
            'Classification'       => new Sheets\ClassificationSheet($this->data),
            'Mode of Training'     => new Sheets\ModeBreakdownSheet($this->data),
            'Payments'             => new Sheets\PaymentSummarySheet($this->data),
        ];
    }
}