<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuarterBreakdownSheet implements FromArray, WithHeadings, WithTitle, WithStyles
{
    public function __construct(private array $data) {}

    public function title(): string { return 'Quarter Breakdown'; }

    public function headings(): array
    {
        return ['Quarter', 'Label', 'Trainings', 'Participants', 'Hours', 'Investment (GHS)'];
    }

    public function array(): array
    {
        return $this->data['quarterBreakdown']->map(fn ($q) => [
            $q->quarter,
            $q->label,
            $q->trainings,
            $q->participants,
            $q->hours,
            number_format($q->investment, 2),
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