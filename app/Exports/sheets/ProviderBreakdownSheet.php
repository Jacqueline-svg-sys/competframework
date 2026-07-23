<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProviderBreakdownSheet implements FromArray, WithHeadings, WithTitle, WithStyles
{
    public function __construct(private array $data) {}

    public function title(): string { return 'Provider Breakdown'; }

    public function headings(): array
    {
        return ['Provider', 'Total Trainings', 'Total Hours', 'Total Cost (GHS)'];
    }

    public function array(): array
    {
        return $this->data['providerBreakdown']->map(fn ($p) => [
            $p->provider_name,
            $p->total_trainings,
            $p->total_hours,
            number_format($p->total_cost, 2),
        ])->toArray();
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF8B0000']]],
        ];
    }
}