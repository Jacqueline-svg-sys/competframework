<?php

namespace App\Exports\Sheets;

use App\Models\SuccessorCompetencyScore;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeeInterventionsSheet implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(private int $employeeId) {}

    public function title(): string
    {
        return 'Succession Pipeline';
    }

    public function headings(): array
    {
        return ['Target Role', 'Competency', 'Intervention', 'Target Date'];
    }

    public function array(): array
    {
        return SuccessorCompetencyScore::query()
            ->whereNotNull('intervention')
            ->where('intervention', '!=', '')
            ->whereHas('successor', fn ($q) => $q->where('employee_id', $this->employeeId))
            ->with(['competency', 'successor.criticalRole'])
            ->latest()
            ->get()
            ->map(fn ($i) => [
                $i->successor->target_job_title ?? $i->successor->criticalRole?->job_title ?? '—',
                $i->competency?->sub_competency ?? '—',
                $i->intervention,
                $i->target_date_label ?? '—',
            ])
            ->toArray();
    }

    public function columnWidths(): array
    {
        return [
            'A' => 26,
            'B' => 26,
            'C' => 50,
            'D' => 16,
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
