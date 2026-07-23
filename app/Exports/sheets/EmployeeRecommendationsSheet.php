<?php

namespace App\Exports\Sheets;

use App\Models\CompetencyAssessment;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeeRecommendationsSheet implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(private int $employeeId) {}

    public function title(): string
    {
        return 'Competency Recommendations';
    }

    public function headings(): array
    {
        return ['Competency', 'Recommended Activity', 'Target Date', 'Assessed'];
    }

    public function array(): array
    {
        return CompetencyAssessment::query()
            ->where('assessor_type', 'manager')
            ->whereNotNull('recommended_activity')
            ->where('recommended_activity', '!=', '')
            ->where('employee_id', $this->employeeId)
            ->with('competency')
            ->latest()
            ->get()
            ->map(fn ($r) => [
                $r->competency?->sub_competency ?? '—',
                $r->recommended_activity,
                $r->target_date_label ?? '—',
                $r->assessed_at?->format('M j, Y') ?? '—',
            ])
            ->toArray();
    }

    public function columnWidths(): array
    {
        return [
            'A' => 26,
            'B' => 50,
            'C' => 16,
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
