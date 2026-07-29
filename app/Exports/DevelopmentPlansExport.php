<?php

namespace App\Exports;

use App\Models\Employee;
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

class DevelopmentPlansExport implements FromQuery, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(
        protected array $filters = []
    ) {}

    public function title(): string
    {
        return 'Development Plans';
    }

    public function query()
    {
        $hasRecommendation = function ($q) {
            $q->where('assessor_type', 'manager')
                ->whereNotNull('recommended_activity')
                ->where('recommended_activity', '!=', '');
        };

        $query = Employee::query()
            ->with(['department', 'subsidiary', 'successorIdentification'])
            ->withCount(['competencyAssessments as recommendation_count' => $hasRecommendation]);

        if (! empty($this->filters['plan_search'])) {
            $search = $this->filters['plan_search'];
            $query->where(function ($q) use ($search) {
                $q->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
                    ->orWhereHas('subsidiary', fn ($q2) => $q2->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('department', fn ($q2) => $q2->where('name', 'like', "%{$search}%"));
            });
        }

        return $query->orderBy('first_name')->orderBy('last_name');
    }

    public function headings(): array
    {
        return [
            '#',
            'Employee',
            'Employee ID',
            'Job Title',
            'Subsidiary',
            'Department',
            '9-Box Classification',
            'Recommended Development Action',
            'Recommendations',
        ];
    }

    public function map($employee): array
    {
        static $index = 0;
        $index++;

        $identification = $employee->successorIdentification;
        $box = $identification?->nineBox();

        return [
            $index,
            $employee->full_name,
            $employee->employee_id,
            $employee->job_title ?? '—',
            $employee->subsidiary?->name ?? '—',
            $employee->department?->name ?? '—',
            $box['classification'] ?? 'Not Classified',
            $box['action'] ?? '—',
            $employee->recommendation_count,
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 26,
            'C' => 16,
            'D' => 24,
            'E' => 20,
            'F' => 20,
            'G' => 26,
            'H' => 50,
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
