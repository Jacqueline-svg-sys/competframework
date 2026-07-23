<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RoiByQuarterSheet implements FromArray, WithHeadings, WithTitle, WithStyles
{
    public function __construct(private array $data) {}

    public function title(): string { return 'ROI by Quarter'; }

    public function headings(): array
    {
        return ['Quarter', 'Label', 'Total Cost (GHS)', 'Total Revenue (GHS)', 'ROI (%)'];
    }

    public function array(): array
    {
        return $this->data['roiByQuarter']->map(fn ($q) => [
            $q->quarter,
            $q->label,
            number_format($q->total_cost, 2),
            number_format($q->total_revenue, 2),
            $q->roi_percentage !== null ? $q->roi_percentage . '%' : 'N/A',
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