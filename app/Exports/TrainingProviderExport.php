<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TrainingProviderExport implements WithMultipleSheets
{
    public function __construct(
        protected ?string $search = null,
        protected ?string $type = null,
    ) {}

    public function sheets(): array
    {
        return [
            new TrainingProvidersSummarySheet($this->search, $this->type),
            new TrainingProvidersDetailSheet($this->search, $this->type),
        ];
    }
}