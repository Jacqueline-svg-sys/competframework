<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TrainingsExport implements WithMultipleSheets
{
    public function __construct(
        protected ?string $search = null,
        protected ?string $status = null,
        protected ?string $type = null,
        protected ?string $sponsorship = null,
        protected ?int    $companyId = null,
    ) {}

    public function sheets(): array
    {
        return [
            new TrainingsSummarySheet($this->search, $this->status, $this->type, $this->sponsorship, $this->companyId),
            new TrainingsDetailSheet($this->search, $this->status, $this->type, $this->sponsorship, $this->companyId),
        ];
    }
}