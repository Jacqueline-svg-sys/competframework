<?php

namespace App\Exports;

use App\Models\CompetencyAssessment;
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

class ManagerRecommendationsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(
        protected array $teamEmployeeIds,
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Development Plans';
    }

    public function query()
    {
        $query = CompetencyAssessment::query()
            ->where('assessor_type', 'manager')
            ->whereNotNull('recommended_activity')
            ->where('recommended_activity', '!=', '')
            ->whereIn('employee_id', $this->teamEmployeeIds)
            ->with(['competency', 'employee.subsidiary', 'employee.department']);

        if (! empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->whereHas('employee', function ($q2) use ($search) {
                    $q2->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                        ->orWhereHas('subsidiary', fn ($q3) => $q3->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('department', fn ($q3) => $q3->where('name', 'like', "%{$search}%"));
                })->orWhereHas('competency', fn ($q2) => $q2->where('sub_competency', 'like', "%{$search}%"));
            });
        }

        if (! empty($this->filters['employee'])) {
            $query->where('employee_id', $this->filters['employee']);
        }

        return $query->latest();
    }

    public function headings(): array
    {
        return [
            '#',
            'Employee',
            'Employee ID',
            'Subsidiary',
            'Department',
            'Competency',
            'Recommended Activity',
            'Target Date',
        ];
    }

    public function map($assessment): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $assessment->employee?->full_name ?? '—',
            $assessment->employee?->employee_id ?? '—',
            $assessment->employee?->subsidiary?->name ?? '—',
            $assessment->employee?->department?->name ?? '—',
            $assessment->competency?->sub_competency ?? '—',
            $assessment->recommended_activity,
            $assessment->target_date_label ?? '—',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 26,
            'C' => 16,
            'D' => 20,
            'E' => 20,
            'F' => 26,
            'G' => 34,
            'H' => 16,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:H1')->applyFromArray([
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
            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $bg],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        if ($lastRow >= 1) {
            $sheet->getStyle("A1:H{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'DDDDDD'],
                    ],
                ],
            ]);
        }

        $sheet->setAutoFilter('A1:H1');
        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}
