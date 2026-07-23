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
 * End-Year Review scores (self, supervisor, and the committee's per-row
 * calibration score — falling back to the supervisor's score for any row
 * left as "No change") for every Core Value, Target, and L&D objective,
 * across every cycle the employee has a plan in. Self/Supervisor/
 * Calibration comments are optional (off by default) since they roughly
 * double the sheet's width.
 */
class PerformanceEndYearSheet implements FromArray, WithHeadings, WithTitle, WithStyles, WithColumnWidths
{
    public function __construct(
        private Employee $employee,
        private ?int $cycleId = null,
        private bool $showComments = false
    ) {}

    public function title(): string
    {
        return 'End-Year Review';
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

        if ($this->showComments) {
            $headings[] = 'Calibration Comment';
        }

        $headings[] = 'Final Calibration Score';
        $headings[] = 'Approved By';
        $headings[] = 'Approved On';

        return $headings;
    }

    public function array(): array
    {
        $plans = PerformancePlan::where('employee_id', $this->employee->id)
            ->when($this->cycleId, fn ($q) => $q->where('performance_cycle_id', $this->cycleId))
            ->with(['cycle', 'coreValues', 'targets', 'ldObjectives', 'endYearCalibratedBy'])
            ->get()
            ->sortByDesc(fn (PerformancePlan $plan) => $plan->cycle?->created_at);

        $rows = [];

        foreach ($plans as $plan) {
            if (is_null($plan->end_year_self_submitted_at) && is_null($plan->end_year_supervisor_submitted_at)) {
                continue;
            }

            $cycleName = $plan->cycle->name ?? 'Cycle deleted';
            $finalScore = $plan->isEndYearCalibrated() ? $plan->endYearCalibrationFinalScore() : null;
            $finalLabel = $finalScore !== null
                ? number_format($finalScore, 1) . '% (' . $this->ratingFor($plan->cycle, $finalScore) . ')'
                : 'Not calibrated';
            $approvedBy = $plan->end_year_calibrated_by_name ?? $plan->endYearCalibratedBy?->name ?? '—';
            $approvedOn = $plan->end_year_calibrated_at?->format('d M Y') ?? '—';

            foreach ($plan->coreValues as $cv) {
                $rows[] = $this->row(
                    $cycleName, 'Core Value', $cv->core_value, $cv->weight,
                    PerformancePlanCoreValue::frequencyLabel($cv->end_year_self_score) ?? '—', $cv->end_year_self_comment,
                    PerformancePlanCoreValue::frequencyLabel($cv->end_year_supervisor_score) ?? '—', $cv->end_year_supervisor_comment,
                    PerformancePlanCoreValue::frequencyLabel($cv->end_year_calibration_score ?? $cv->end_year_supervisor_score) ?? '—', $cv->end_year_calibration_comment,
                    $finalLabel, $approvedBy, $approvedOn
                );
            }

            foreach ($plan->targets as $target) {
                $rows[] = $this->row(
                    $cycleName, 'Individual Target', $target->key_performance_area, $target->weight,
                    $target->end_year_self_score !== null ? $target->end_year_self_score . '%' : '—', $target->end_year_self_comment,
                    $target->end_year_supervisor_score !== null ? $target->end_year_supervisor_score . '%' : '—', $target->end_year_supervisor_comment,
                    ($target->end_year_calibration_score ?? $target->end_year_supervisor_score) !== null
                        ? ($target->end_year_calibration_score ?? $target->end_year_supervisor_score) . '%' : '—', $target->end_year_calibration_comment,
                    $finalLabel, $approvedBy, $approvedOn
                );
            }

            foreach ($plan->ldObjectives as $ld) {
                $rows[] = $this->row(
                    $cycleName, 'Learning & Development', $ld->learning_need, $ld->weight,
                    $ld->end_year_self_score !== null ? $ld->end_year_self_score . '%' : '—', $ld->end_year_self_comment,
                    $ld->end_year_supervisor_score !== null ? $ld->end_year_supervisor_score . '%' : '—', $ld->end_year_supervisor_comment,
                    ($ld->end_year_calibration_score ?? $ld->end_year_supervisor_score) !== null
                        ? ($ld->end_year_calibration_score ?? $ld->end_year_supervisor_score) . '%' : '—', $ld->end_year_calibration_comment,
                    $finalLabel, $approvedBy, $approvedOn
                );
            }

            $selfOverall = $plan->endYearSelfOverallScore();
            $supervisorOverall = $plan->endYearSupervisorOverallScore();
            $committeeOverall = $plan->endYearCommitteeCalibrationScore();

            $rows[] = $this->row(
                $cycleName, 'TOTAL', 'End-Year Overall', '',
                $selfOverall !== null ? number_format($selfOverall, 1) . '% (' . $this->ratingFor($plan->cycle, $selfOverall) . ')' : '—', null,
                $supervisorOverall !== null ? number_format($supervisorOverall, 1) . '% (' . $this->ratingFor($plan->cycle, $supervisorOverall) . ')' : '—', null,
                $committeeOverall !== null ? number_format($committeeOverall, 1) . '% (' . $this->ratingFor($plan->cycle, $committeeOverall) . ')' : '—', null,
                $finalLabel, $approvedBy, $approvedOn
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
        string $calibrationScore, ?string $calibrationComment,
        string $finalLabel, string $approvedBy, string $approvedOn
    ): array {
        $row = [$cycleName, $section, $title, $weight, $selfScore];

        if ($this->showComments) {
            $row[] = $selfComment ?: '—';
        }

        $row[] = $supervisorScore;

        if ($this->showComments) {
            $row[] = $supervisorComment ?: '—';
        }

        $row[] = $calibrationScore;

        if ($this->showComments) {
            $row[] = $calibrationComment ?: '—';
        }

        $row[] = $finalLabel;
        $row[] = $approvedBy;
        $row[] = $approvedOn;

        return $row;
    }

    public function columnWidths(): array
    {
        if (! $this->showComments) {
            return [
                'A' => 20, 'B' => 18, 'C' => 28, 'D' => 10,
                'E' => 12, 'F' => 14, 'G' => 14,
                'H' => 18, 'I' => 20, 'J' => 14,
            ];
        }

        return [
            'A' => 20, 'B' => 18, 'C' => 28, 'D' => 10,
            'E' => 12, 'F' => 36, 'G' => 14, 'H' => 36, 'I' => 14, 'J' => 36,
            'K' => 18, 'L' => 20, 'M' => 14,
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
