<?php

namespace App\Exports\Sheets;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeeIdentificationSheet implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(private Employee $employee) {}

    public function title(): string
    {
        return 'Successor Identification';
    }

    public function headings(): array
    {
        return ['Status', 'Job Title / Grade', 'Performance', 'Potential', '9-Box Classification', 'Readiness'];
    }

    public function array(): array
    {
        $identification = $this->employee->successorIdentification;

        if (! $identification) {
            return [];
        }

        $box = $identification->nineBox();

        return [[
            $identification->isFinalized() ? 'Finalized' : 'Draft',
            trim($this->employee->job_title . ' (Grade ' . ($this->employee->job_grade ?? '—') . ')'),
            $identification->performance_rating ?? 'Not Assessed',
            $identification->potential_rating ?? 'Not Assessed',
            $box['classification'] ?? 'Pending',
            $identification->readiness_label,
        ]];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 14,
            'B' => 28,
            'C' => 20,
            'D' => 20,
            'E' => 28,
            'F' => 20,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF8B0000']],
            ],
        ];
    }
}
