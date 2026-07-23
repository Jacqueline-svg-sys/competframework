<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TrainingReportExport implements WithMultipleSheets
{
    public function __construct(
        protected ?string $search = null,
        protected ?string $employee = null,
    ) {}

    public function sheets(): array
    {
        return [
            new TrainingReportsSummarySheet($this->search, $this->employee),
            new TrainingReportsDetailSheet($this->search, $this->employee),
        ];
    }
}