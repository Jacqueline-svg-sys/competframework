<?php

namespace App\Exports\Sheets;

use App\Models\Employee;
use App\Models\PerformancePlan;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Every Core Value, Individual Target, and L&D objective the employee has
 * ever set, across every cycle they have a plan in — the Target Setting
 * ("Performance Contract") record, not the assessment scores.
 */
class PerformanceTargetSettingSheet implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(private Employee $employee, private ?int $cycleId = null) {}

    public function title(): string
    {
        return 'Target Setting';
    }

    public function headings(): array
    {
        return ['Cycle', 'Contract Status', 'Section', 'Key Performance Area', 'Objective / Activity', 'Weight %', 'Due Date'];
    }

    public function array(): array
    {
        $plans = PerformancePlan::where('employee_id', $this->employee->id)
            ->when($this->cycleId, fn ($q) => $q->where('performance_cycle_id', $this->cycleId))
            ->with(['cycle', 'coreValues', 'targets', 'ldObjectives'])
            ->get()
            ->sortByDesc(fn (PerformancePlan $plan) => $plan->cycle?->created_at);

        $rows = [];

        foreach ($plans as $plan) {
            $cycleName = $plan->cycle->name ?? 'Cycle deleted';
            $status = PerformancePlan::STATUSES[$plan->status] ?? $plan->status;

            foreach ($plan->coreValues as $cv) {
                $rows[] = [$cycleName, $status, 'Core Value', $cv->core_value, $cv->target, $cv->weight, '—'];
            }

            foreach ($plan->targets as $target) {
                $rows[] = [
                    $cycleName, $status, 'Individual Target', $target->key_performance_area, $target->objective,
                    $target->weight, $target->due_date?->format('d M Y') ?? '—',
                ];
            }

            foreach ($plan->ldObjectives as $ld) {
                $rows[] = [$cycleName, $status, 'Learning & Development', $ld->learning_need, $ld->development_activity, $ld->weight, '—'];
            }
        }

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20,
            'B' => 16,
            'C' => 18,
            'D' => 28,
            'E' => 45,
            'F' => 10,
            'G' => 14,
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
