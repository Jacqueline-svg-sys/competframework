<?php

namespace App\Exports\Sheets;

use App\Models\Successor;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeeSuccessorNominationsSheet implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(private int $employeeId) {}

    public function title(): string
    {
        return 'Successor Nominations';
    }

    public function headings(): array
    {
        return ['Critical Role', 'Target Job Title', 'Target Job Grade', 'Readiness'];
    }

    public function array(): array
    {
        return Successor::query()
            ->where('employee_id', $this->employeeId)
            ->with('criticalRole')
            ->get()
            ->map(fn ($s) => [
                $s->criticalRole?->job_title ?? '—',
                $s->target_job_title ?? '—',
                $s->target_job_grade ?? '—',
                $s->readiness_label,
            ])
            ->toArray();
    }

    public function columnWidths(): array
    {
        return [
            'A' => 26,
            'B' => 26,
            'C' => 18,
            'D' => 20,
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
