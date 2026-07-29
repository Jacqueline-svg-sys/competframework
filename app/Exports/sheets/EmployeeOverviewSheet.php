<?php

namespace App\Exports\Sheets;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeeOverviewSheet implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(private Employee $employee) {}

    public function title(): string
    {
        return 'Overview';
    }

    public function headings(): array
    {
        return ['Field', 'Value'];
    }

    public function array(): array
    {
        $identification = $this->employee->successorIdentification;
        $box = $identification?->nineBox();

        return [
            ['Employee', $this->employee->full_name],
            ['Employee ID', $this->employee->employee_id ?? '—'],
            ['Job Title', $this->employee->job_title ?? '—'],
            ['Subsidiary', $this->employee->subsidiary?->name ?? '—'],
            ['Department', $this->employee->department?->name ?? '—'],
            ['Potential / Performance Rating', $identification
                ? trim(($identification->potential_rating ?? '—') . ' / ' . ($identification->performance_rating ?? '—'))
                : 'Not Assessed'],
            ['9-Box Classification', $box['classification'] ?? 'Not Classified'],
            ['Classification Description', $box['description'] ?? '—'],
            ['Recommended Development Action', $box['action'] ?? '—'],
            ['Additional Notes', $this->employee->development_plan_notes ?? '—'],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 70,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF8B0000']],
            ],
            'A' => ['font' => ['bold' => true]],
        ];
    }
}
