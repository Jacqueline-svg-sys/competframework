<?php

namespace App\Exports;

use App\Models\CriticalityDimension;
use App\Models\CriticalRole;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class CriticalRolesExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected ?int $scarcityDimensionId;

    public function __construct(protected ?string $search = null)
    {
        $this->scarcityDimensionId = CriticalityDimension::where('is_scarcity_dimension', true)->value('id');
    }

    public function title(): string
    {
        return 'Critical Roles';
    }

    public function query()
    {
        $query = CriticalRole::with(['department', 'company', 'subsidiary', 'dimensionScores'])
            ->orderByDesc('criticality_score');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('job_title', 'like', "%{$search}%")
                    ->orWhere('job_grade', 'like', "%{$search}%")
                    ->orWhereHas('department', fn ($q2) => $q2->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('company', fn ($q2) => $q2->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('subsidiary', fn ($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            '#',
            'Job Title',
            'Subsidiary',
            'Company',
            'Department',
            'Job Grade',
            'Weighted Score',
            'Criticality',
            'Talent Scarcity',
        ];
    }

    public function map($role): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $role->job_title,
            $role->subsidiary?->name ?? '—',
            $role->company?->name ?? '—',
            $role->department?->name ?? '—',
            $role->job_grade ?? '—',
            number_format((float) $role->criticality_score, 2),
            $role->risk_label,
            $role->scarcityLabel($this->scarcityDimensionId) ?? '—',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 28,
            'C' => 20,
            'D' => 20,
            'E' => 22,
            'F' => 14,
            'G' => 16,
            'H' => 16,
            'I' => 16,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'name' => 'Arial',
                'size' => 10,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '8B0000'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        for ($row = 2; $row <= $lastRow; $row++) {
            $bg = $row % 2 === 0 ? 'FFFFFF' : 'FDF4F4';
            $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $bg],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        if ($lastRow >= 1) {
            $sheet->getStyle("A1:I{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'DDDDDD'],
                    ],
                ],
            ]);
        }

        $sheet->setAutoFilter('A1:I1');
        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}
