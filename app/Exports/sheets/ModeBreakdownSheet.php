<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ModeBreakdownSheet implements FromArray, WithHeadings, WithTitle, WithStyles
{
    public function __construct(private array $data) {}

    public function title(): string { return 'Mode of Training'; }

    public function headings(): array
    {
        return ['Mode', 'Total Trainings', 'Total Cost (GHS)'];
    }

    public function array(): array
    {
        return $this->data['modeBreakdown']->map(fn ($m) => [
            $m->mode,
            $m->total_trainings,
            number_format($m->total_cost, 2),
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