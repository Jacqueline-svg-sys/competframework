<?php

namespace App\Exports\Sheets;

use App\Models\Employee;
use App\Models\PerformancePlan;
use App\Models\PerformancePlanCoreValue;
use App\Models\PerformanceRatingBand;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Mid-Year Review scores (self, supervisor, and — where the cycle has been
 * calibrated — the committee's calibrated overall score) for every Core
 * Value, Target, and L&D objective, across every cycle the employee has a
 * plan in. Self/Supervisor comments are optional (off by default) since
 * they roughly double the sheet's width.
 */
class PerformanceMidYearSheet implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(
        private Employee $employee,
        private ?int $cycleId = null,
        private bool $showComments = false
    ) {}

    public function title(): string
    {
        return 'Mid-Year Review';
    }

    public function headings(): array
    {
        $headings = ['Cycle', 'Section', 'Title', 'Weight %', 'Self Score'];

        if ($this->showComments) {
            $headings[] = 'Self Comment';
        }

        $headings[] = 'Supervisor Score';

        if ($this->showComments) {
            $headings[] = 'Supervisor Comment';
        }

        $headings[] = 'Calibration Score';

        return $headings;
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
            if (is_null($plan->mid_year_self_submitted_at) && is_null($plan->mid_year_supervisor_submitted_at)) {
                continue;
            }

            $cycleName = $plan->cycle->name ?? 'Cycle deleted';
            $calibratedScore = $plan->isCalibrated() ? $plan->calibrationFinalScore() : null;
            $calibratedLabel = $calibratedScore !== null
                ? number_format($calibratedScore, 1) . '% (' . $this->ratingFor($plan->cycle, $calibratedScore) . ')'
                : 'Not calibrated';

            foreach ($plan->coreValues as $cv) {
                $rows[] = $this->row(
                    $cycleName, 'Core Value', $cv->core_value, $cv->weight,
                    PerformancePlanCoreValue::frequencyLabel($cv->mid_year_self_score) ?? '—', $cv->mid_year_self_comment,
                    PerformancePlanCoreValue::frequencyLabel($cv->mid_year_supervisor_score) ?? '—', $cv->mid_year_supervisor_comment,
                    $calibratedLabel
                );
            }

            foreach ($plan->targets as $target) {
                $rows[] = $this->row(
                    $cycleName, 'Individual Target', $target->key_performance_area, $target->weight,
                    $target->mid_year_self_score !== null ? $target->mid_year_self_score . '%' : '—', $target->mid_year_self_comment,
                    $target->mid_year_supervisor_score !== null ? $target->mid_year_supervisor_score . '%' : '—', $target->mid_year_supervisor_comment,
                    $calibratedLabel
                );
            }

            foreach ($plan->ldObjectives as $ld) {
                $rows[] = $this->row(
                    $cycleName, 'Learning & Development', $ld->learning_need, $ld->weight,
                    $ld->mid_year_self_score !== null ? $ld->mid_year_self_score . '%' : '—', $ld->mid_year_self_comment,
                    $ld->mid_year_supervisor_score !== null ? $ld->mid_year_supervisor_score . '%' : '—', $ld->mid_year_supervisor_comment,
                    $calibratedLabel
                );
            }

            $selfOverall = $plan->midYearSelfOverallScore();
            $supervisorOverall = $plan->midYearSupervisorOverallScore();

            $rows[] = $this->row(
                $cycleName, 'TOTAL', 'Mid-Year Overall', '',
                $selfOverall !== null ? number_format($selfOverall, 1) . '% (' . $this->ratingFor($plan->cycle, $selfOverall) . ')' : '—', null,
                $supervisorOverall !== null ? number_format($supervisorOverall, 1) . '% (' . $this->ratingFor($plan->cycle, $supervisorOverall) . ')' : '—', null,
                $calibratedLabel
            );
        }

        return $rows;
    }

    private function ratingFor(?\App\Models\PerformanceCycle $cycle, float $score): string
    {
        if (! $cycle) {
            return '—';
        }

        $band = PerformanceRatingBand::bandFor($cycle, $score);

        return $band?->ratingLabel() ?? '—';
    }

    private function row(
        string $cycleName, string $section, string $title, int|string $weight,
        string $selfScore, ?string $selfComment,
        string $supervisorScore, ?string $supervisorComment,
        string $calibratedLabel
    ): array {
        $row = [$cycleName, $section, $title, $weight, $selfScore];

        if ($this->showComments) {
            $row[] = $selfComment ?: '—';
        }

        $row[] = $supervisorScore;

        if ($this->showComments) {
            $row[] = $supervisorComment ?: '—';
        }

        $row[] = $calibratedLabel;

        return $row;
    }

    public function columnWidths(): array
    {
        if (! $this->showComments) {
            return ['A' => 20, 'B' => 18, 'C' => 28, 'D' => 10, 'E' => 14, 'F' => 14, 'G' => 20];
        }

        return [
            'A' => 20,
            'B' => 18,
            'C' => 28,
            'D' => 10,
            'E' => 14,
            'F' => 40,
            'G' => 14,
            'H' => 40,
            'I' => 20,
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
