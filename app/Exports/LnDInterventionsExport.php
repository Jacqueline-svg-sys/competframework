<?php

namespace App\Exports;

use App\Models\SuccessorCompetencyScore;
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

class LnDInterventionsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(protected array $filters = []) {}

    public function title(): string
    {
        return 'L&D Interventions';
    }

    public function query()
    {
        $query = SuccessorCompetencyScore::query()
            ->whereNotNull('intervention')
            ->where('intervention', '!=', '')
            ->whereHas('successor.employee')
            ->with(['competency', 'successor.employee.subsidiary', 'successor.employee.department', 'successor.criticalRole']);

        if (! empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->whereHas('successor.employee', function ($q2) use ($search) {
                    $q2->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                        ->orWhereHas('subsidiary', fn ($q3) => $q3->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('department', fn ($q3) => $q3->where('name', 'like', "%{$search}%"));
                })->orWhereHas('competency', fn ($q2) => $q2->where('sub_competency', 'like', "%{$search}%"));
            });
        }

        if (! empty($this->filters['employee'])) {
            $employeeId = $this->filters['employee'];
            $query->whereHas('successor', fn ($q) => $q->where('employee_id', $employeeId));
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
            'Target Role',
            'Competency',
            'Intervention',
            'Target Date',
        ];
    }

    public function map($score): array
    {
        static $index = 0;
        $index++;

        $employee = $score->successor?->employee;

        return [
            $index,
            $employee?->full_name ?? '—',
            $employee?->employee_id ?? '—',
            $employee?->subsidiary?->name ?? '—',
            $employee?->department?->name ?? '—',
            $score->successor?->target_job_title ?? $score->successor?->criticalRole?->job_title ?? '—',
            $score->competency?->sub_competency ?? '—',
            $score->intervention,
            $score->target_date_label ?? '—',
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
            'F' => 22,
            'G' => 26,
            'H' => 34,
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
